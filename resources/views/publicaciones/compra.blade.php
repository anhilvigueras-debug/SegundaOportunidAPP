@extends('layouts.app')

@section('titulo', 'Pago de compra - SegundaOportunidAPP')

@section('contenido')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h1 class="h3 mb-1">Confirmar y pagar compra</h1>
                    <p class="text-muted mb-4">El pago se procesa antes de concretar la venta del artículo.</p>

                    <div class="bg-light rounded-3 p-3 mb-4">
                        <h2 class="h5 mb-1">{{ $publicacion->titulo }}</h2>
                        <p class="text-muted small mb-3">Vendido por {{ $publicacion->user->name ?? 'Usuario de SegundaOportunidAPP' }}</p>
                        <dl class="row mb-0">
                            <dt class="col-7">Total a pagar</dt>
                            <dd class="col-5 text-end fw-bold">${{ number_format($total / 100, 2) }} MXN</dd>
                            <dt class="col-7 text-muted">Comisión plataforma ({{ $puntos / 100 }}%)</dt>
                            <dd class="col-5 text-end text-muted">${{ number_format($comision / 100, 2) }} MXN</dd>
                            <dt class="col-7 text-muted">Neto para vendedor</dt>
                            <dd class="col-5 text-end text-muted">${{ number_format(($total - $comision) / 100, 2) }} MXN</dd>
                        </dl>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('publicaciones.procesarCompra', $publicacion) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="titular" class="form-label fw-bold">Nombre del titular de la tarjeta</label>
                            <input type="text" id="titular" name="titular" class="form-control" value="{{ old('titular', auth()->user()->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="numero_tarjeta" class="form-label fw-bold">Número de tarjeta (16 dígitos)</label>
                            <input type="text" id="numero_tarjeta" name="numero_tarjeta" class="form-control" placeholder="4532015112830366" maxlength="19" value="{{ old('numero_tarjeta') }}" required>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label for="expiracion" class="form-label fw-bold">Expiración (MM/AA)</label>
                                <input type="text" id="expiracion" name="expiracion" class="form-control" placeholder="12/28" maxlength="5" value="{{ old('expiracion') }}" required>
                            </div>
                            <div class="col-6">
                                <label for="cvv" class="form-label fw-bold">CVV</label>
                                <input type="password" id="cvv" name="cvv" class="form-control" placeholder="123" maxlength="4" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold">
                                Pagar ${{ number_format($total / 100, 2) }} MXN y concretar compra
                            </button>
                            <a class="btn btn-outline-secondary rounded-pill" href="{{ route('publicaciones.show', $publicacion) }}">
                                Cancelar y volver
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection