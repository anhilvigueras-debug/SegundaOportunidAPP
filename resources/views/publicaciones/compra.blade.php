@extends('layouts.app')

@section('titulo', 'Resumen de compra - SegundaOportunidAPP')

@section('contenido')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h1 class="h3">Resumen de compra</h1>
                    <p class="text-muted">Revisa los detalles de tu compra dentro de SegundaOportunidAPP.</p>
                    <div class="alert alert-info" role="status">
                        Esta pantalla es una vista previa. Los pagos aún no están habilitados y no se realizará ningún cobro ni se reservará el artículo.
                    </div>
                    <h2 class="h5">{{ $publicacion->titulo }}</h2>
                    <p class="text-muted">Vendido por {{ $publicacion->user->name ?? 'Usuario de SegundaOportunidAPP' }}</p>
                    <dl class="row mb-0">
                        <dt class="col-8">Precio total</dt>
                        <dd class="col-4 text-end">${{ number_format($total / 100, 2) }} MXN</dd>
                        <dt class="col-8">Comisión incluida ({{ $puntos / 100 }} %)</dt>
                        <dd class="col-4 text-end">${{ number_format($comision / 100, 2) }} MXN</dd>
                        <dt class="col-8">Monto para el vendedor</dt>
                        <dd class="col-4 text-end">${{ number_format(($total - $comision) / 100, 2) }} MXN</dd>
                    </dl>
                    <hr>
                    <p class="small text-muted">Cuando se habilite el pago, podrás completar la compra en la plataforma. La comisión se descontará del precio, no se agregará al total.</p>
                    <button type="button" class="btn btn-primary rounded-pill" disabled>Pago no disponible todavía</button>
                    <a class="btn btn-outline-secondary rounded-pill" href="{{ route('publicaciones.show', $publicacion) }}">Volver a la publicación</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
