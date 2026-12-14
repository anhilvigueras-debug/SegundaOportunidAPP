@extends('layouts.app')

@section('titulo', 'SegundaOportunidAPP - Regalías')

@section('contenido')
    <div class="container my-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        <div class="p-4 bg-white border-0 rounded-4 shadow-sm mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="titulo-principal mb-1">Control de ventas y regalías</h1>
                <p class="texto-normal text-muted mb-0">Sección exclusiva para administradores · Registros en tiempo real desde PostgreSQL.</p>
            </div>
            <a href="{{ route('ventas.create') }}" class="btn btn-success">
                + Registrar nueva venta
            </a>
        </div>

        <section aria-label="Resumen de venta y regalías" class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h2 class="subtitulo mb-3">Resumen de venta y regalías</h2>

            <div class="table-responsive rounded-3 border overflow-hidden">
                <table class="table table-striped table-hover align-middle text-nowrap mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="encabezado py-3">Artículo</th>
                            <th scope="col" class="encabezado py-3">Fecha</th>
                            <th scope="col" class="encabezado py-3">Precio de venta</th>
                            <th scope="col" class="encabezado py-3">Regalía (%)</th>
                            <th scope="col" class="encabezado py-3">Monto de regalía</th>
                            <th scope="col" class="encabezado py-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="texto-normal">
                        @forelse($ventas as $venta)
                            @php
                                // Detecta automáticamente el campo de precio en tu tabla ventas de PostgreSQL
                                $precio = (float) ($venta->monto ?? $venta->precio ?? $venta->total ?? ($venta->publicacion->precio ?? 0));
                                $regalia = $precio * $porcentaje;
                            @endphp
                            <tr>
                                <td class="fw-semibold">
                                    {{ $venta->publicacion->titulo ?? $venta->articulo ?? 'Venta #' . $venta->id }}
                                </td>
                                <td>{{ $venta->created_at ? $venta->created_at->format('d/m/Y') : '—' }}</td>
                                <td>${{ number_format($precio, 2) }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $porcentaje * 100 }} %</span></td>
                                <td class="fw-bold text-success">${{ number_format($regalia, 2) }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-outline-primary btn-sm">Ver</a>
                                        <form method="POST" action="{{ route('ventas.destroy', $venta->id) }}" onsubmit="return confirm('¿Eliminar este registro de venta de la base de datos?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Aún no hay ventas registradas en la base de datos.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="table-dark">
                            <th scope="row" colspan="2" class="py-3">Totales</th>
                            <td class="py-3 fw-bold">${{ number_format($totalVentas, 2) }}</td>
                            <td class="py-3">{{ $porcentaje * 100 }} %</td>
                            <td class="py-3 fw-bold text-warning">${{ number_format($totalRegalias, 2) }}</td>
                            <td class="py-3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <p class="texto-secundario text-muted mt-3 mb-0">
                El monto de regalía equivale al {{ $porcentaje * 100 }} % del precio de cada venta registrada.
            </p>
        </section>
    </div>
@endsection