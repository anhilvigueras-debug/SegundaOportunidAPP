<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Publicacion;
use App\Models\Aportacion;
use App\Services\RegistrarVenta;
use App\Http\Requests\StorePublicacionRequest;
use App\Http\Requests\UpdatePublicacionRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PublicacionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', only: [
                'create', 'store', 'edit', 'update', 'destroy',
                'finalizar', 'compra', 'procesarCompra', 'donacion', 'procesarDonacion'
            ]),
        ];
    }

    public function index(Request $request)
    {
        $query = Publicacion::with('user')
            ->where('disponible', true)
            ->latest();

        if ($request->filled('buscar')) {
            $termino = $request->buscar;
            $query->where(function ($q) use ($termino) {
                $q->where('titulo', 'ilike', "%{$termino}%")
                  ->orWhere('descripcion', 'ilike', "%{$termino}%");
            });
        }

        if ($request->filled('tipo') && in_array($request->tipo, ['Venta', 'Donacion'])) {
            $query->where('tipo', $request->tipo);
        }

        $publicaciones = $query->get();

        return view('publicaciones.index', compact('publicaciones'));
    }

    public function create()
    {
        return view('publicaciones.create');
    }

    public function store(StorePublicacionRequest $request)
    {
        $datos = $request->validated();

        $datos['precio'] = $datos['tipo'] === 'Donacion' ? 0 : ($datos['precio'] ?? 0);
        $datos['foto'] = $this->guardarFoto($request->file('foto'));
        $datos['user_id'] = Auth::id();
        $datos['disponible'] = true;

        Publicacion::create($datos);

        return redirect()->route('publicaciones.index')
            ->with('success', 'Publicación creada correctamente.');
    }

    public function show($id)
    {
        $publicacion = Publicacion::with('user')->findOrFail($id);

        return view('publicaciones.show', compact('publicacion'));
    }

    public function edit($id)
    {
        $publicacion = Publicacion::findOrFail($id);

        if ($publicacion->user_id !== Auth::id()) {
            abort(403);
        }

        return view('publicaciones.edit', compact('publicacion'));
    }

    // Pantalla de pago previo para VENTA
    public function compra(Publicacion $publicacion)
    {
        abort_if($publicacion->user_id === Auth::id(), 403);
        abort_unless($publicacion->disponible && $publicacion->tipo === 'Venta'
            && $publicacion->precio > 0 && ! $publicacion->venta()->exists(), 404);

        $puntos = (int) config('transacciones.comision_puntos_base', 500);
        abort_if($puntos < 0 || $puntos > 10000, 500);
        [$pesos, $centavos] = explode('.', number_format((float) $publicacion->precio, 2, '.', ''));
        $total = ((int) $pesos * 100) + (int) $centavos;
        $comision = intdiv(($total * $puntos) + 5000, 10000);

        return view('publicaciones.compra', compact('publicacion', 'total', 'comision', 'puntos'));
    }

    // Procesa el pago de VENTA -> Registra comisión -> Registra venta -> Marca como vendida
    public function procesarCompra(Request $request, Publicacion $publicacion, RegistrarVenta $registrarVenta)
    {
        abort_if($publicacion->user_id === Auth::id(), 403);
        abort_unless($publicacion->disponible && $publicacion->tipo === 'Venta'
            && $publicacion->precio > 0 && ! $publicacion->venta()->exists(), 404);

        $request->validate([
            'titular' => 'required|string|max:120',
            'numero_tarjeta' => 'required|digits_between:13,19',
            'expiracion' => ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
            'cvv' => 'required|digits_between:3,4',
        ], [
            'numero_tarjeta.digits_between' => 'El número de tarjeta debe tener entre 13 y 19 dígitos.',
            'expiracion.regex' => 'El formato de expiración debe ser MM/AA.',
            'cvv.digits_between' => 'El código CVV debe tener 3 o 4 dígitos.',
        ]);

        $usuario = Auth::user();

        $venta = DB::transaction(function () use ($publicacion, $usuario, $registrarVenta) {
            // 1. Registrar la venta y calcular su comisión
            $venta = $registrarVenta->guardar([
                'publicacion_id' => $publicacion->id,
                'comprador' => $usuario->name,
            ]);

            // 2. Registrar automáticamente la comisión recibida en Aportaciones
            $referencia = 'COM-VENTA-' . str_pad((string) $venta->id, 4, '0', STR_PAD_LEFT);
            $textoComprobante = "COMPROBANTE DE COMISIÓN POR VENTA\nReferencia: {$referencia}\nArtículo: {$publicacion->titulo}\nComprador: {$usuario->name}\nMonto Venta: \${$venta->monto} MXN\nComisión Plataforma: \${$venta->comision} MXN\nFecha: " . now()->format('d/m/Y H:i');

            Aportacion::create([
                'nombre' => $usuario->name,
                'correo' => $usuario->email,
                'monto' => $venta->comision,
                'referencia' => $referencia,
                'comprobante_nombre' => strtolower($referencia) . '.txt',
                'comprobante_tipo' => 'text/plain',
                'comprobante_contenido' => base64_encode($textoComprobante),
            ]);

            // 3. Una vez pagado y registrada la comisión, marcar el producto como vendido
            $publicacion->update(['disponible' => false]);

            return $venta;
        });

        return redirect()->route('ventas.show', $venta)
            ->with('success', '¡Pago procesado con éxito! Se recibió la comisión correspondiente y el artículo quedó vendido.');
    }

    // Pantalla de pago de comisión previo para DONACIÓN
    public function donacion(Publicacion $publicacion)
    {
        abort_if($publicacion->user_id === Auth::id(), 403);
        abort_unless($publicacion->disponible && $publicacion->tipo === 'Donacion', 404);

        $comisionDonacion = 25.00; // Cuota de gestión/comisión por donación

        return view('publicaciones.donacion', compact('publicacion', 'comisionDonacion'));
    }

    // Procesa el pago de comisión de DONACIÓN -> Registra comisión -> Marca artículo como entregado
    public function procesarDonacion(Request $request, Publicacion $publicacion)
    {
        abort_if($publicacion->user_id === Auth::id(), 403);
        abort_unless($publicacion->disponible && $publicacion->tipo === 'Donacion', 404);

        $request->validate([
            'titular' => 'required|string|max:120',
            'numero_tarjeta' => 'required|digits_between:13,19',
            'expiracion' => ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
            'cvv' => 'required|digits_between:3,4',
        ], [
            'numero_tarjeta.digits_between' => 'El número de tarjeta debe tener entre 13 y 19 dígitos.',
            'expiracion.regex' => 'El formato de expiración debe ser MM/AA.',
            'cvv.digits_between' => 'El código CVV debe tener 3 o 4 dígitos.',
        ]);

        $usuario = Auth::user();
        $comisionDonacion = '25.00';

        $aportacion = DB::transaction(function () use ($publicacion, $usuario, $comisionDonacion) {
            $referencia = 'COM-DON-' . str_pad((string) $publicacion->id, 4, '0', STR_PAD_LEFT) . '-' . random_int(10, 99);
            $textoComprobante = "COMPROBANTE DE COMISIÓN POR DONACIÓN\nReferencia: {$referencia}\nArtículo Donado: {$publicacion->titulo}\nBeneficiario: {$usuario->name}\nComisión Plataforma: \${$comisionDonacion} MXN\nFecha: " . now()->format('d/m/Y H:i');

            $aportacion = Aportacion::create([
                'nombre' => $usuario->name,
                'correo' => $usuario->email,
                'monto' => $comisionDonacion,
                'referencia' => $referencia,
                'comprobante_nombre' => strtolower($referencia) . '.txt',
                'comprobante_tipo' => 'text/plain',
                'comprobante_contenido' => base64_encode($textoComprobante),
            ]);

            $publicacion->update(['disponible' => false]);

            return $aportacion;
        });

        return redirect()->route('aportaciones.show', $aportacion)
            ->with('success', '¡Pago de comisión recibido! La donación ha sido asignada y registrada correctamente.');
    }

    public function update(UpdatePublicacionRequest $request, $id)
    {
        $publicacion = Publicacion::findOrFail($id);

        if ($publicacion->user_id !== Auth::id()) {
            abort(403);
        }

        $datos = $request->validated();

        $datos['precio'] = $datos['tipo'] === 'Donacion' ? 0 : ($datos['precio'] ?? 0);

        if ($request->hasFile('foto')) {
            $this->borrarFoto($publicacion->foto);
            $datos['foto'] = $this->guardarFoto($request->file('foto'));
        } else {
            unset($datos['foto']);
        }

        $publicacion->update($datos);

        return redirect()->route('publicaciones.index')
            ->with('success', 'Publicación actualizada correctamente.');
    }

    public function finalizar(Publicacion $publicacion)
    {
        if ($publicacion->user_id !== Auth::id()) {
            abort(403);
        }

        $publicacion->update(['disponible' => false]);

        return back()->with('success', 'Publicación marcada como finalizada.');
    }

    public function destroy($id)
    {
        $publicacion = Publicacion::findOrFail($id);

        if ($publicacion->user_id !== Auth::id()) {
            abort(403);
        }

        if ($publicacion->venta()->exists()) {
            return back()->with('error', 'No se puede eliminar una publicación con una venta registrada.');
        }

        $this->borrarFoto($publicacion->foto);
        $publicacion->delete();

        return redirect()->route('publicaciones.index')
            ->with('success', 'Publicación eliminada correctamente.');
    }

    private function guardarFoto(UploadedFile $archivo): string
    {
        $nombre = time() . '_' . uniqid() . '.' . $archivo->getClientOriginalExtension();
        $archivo->move(public_path('img/publicaciones'), $nombre);

        return 'img/publicaciones/' . $nombre;
    }

    private function borrarFoto(?string $ruta): void
    {
        if ($ruta && file_exists(public_path($ruta))) {
            unlink(public_path($ruta));
        }
    }
}