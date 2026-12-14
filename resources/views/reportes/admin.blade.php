@extends('layouts.app')

@section('titulo', 'SegundaOportunidAPP - Panel de Reportes')

@section('contenido')
    <div class="container my-4">
        <div class="p-4 bg-white border-0 rounded-4 shadow-sm mb-4">
            <h1 class="titulo-principal mb-1">Panel de administración de reportes</h1>
            <p class="texto-normal text-muted mb-0">Sección solo para administradores. Revisa y gestiona las publicaciones reportadas.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded-3 shadow-sm mb-4">
                {{ session('success') }}
            </div>
        @endif

        <section aria-label="Listado de reportes pendientes" class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h2 class="subtitulo mb-3">Reportes pendientes ({{ $reportes->count() }})</h2>

            @if($reportes->isEmpty())
                <div class="alert alert-info mb-0">
                    No hay reportes pendientes por revisar en este momento.
                </div>
            @else
                <div class="table-responsive rounded-3 border overflow-hidden">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="encabezado py-3">Fecha</th>
                                <th scope="col" class="encabezado py-3">Publicación</th>
                                <th scope="col" class="encabezado py-3">Reportado por</th>
                                <th scope="col" class="encabezado py-3">Motivo</th>
                                <th scope="col" class="encabezado py-3">Descripción</th>
                                <th scope="col" class="encabezado py-3 text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="texto-normal">
                            @foreach($reportes as $reporte)
                                <tr>
                                    <td class="text-nowrap">{{ $reporte->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="fw-semibold">
                                        @if($reporte->publicacion)
                                            {{ $reporte->publicacion->titulo }}
                                        @else
                                            <span class="text-muted fst-italic">Publicación eliminada</span>
                                        @endif
                                    </td>
                                    <td>{{ $reporte->user->name ?? 'Usuario #' . $reporte->user_id }}</td>
                                    <td>
                                        <span class="badge bg-warning text-dark">{{ $reporte->motivo }}</span>
                                    </td>
                                    <td>{{ $reporte->descripcion ?: 'Sin descripción adicional' }}</td>
                                    <td class="text-end text-nowrap">
                                        <div class="d-inline-flex gap-2">
                                            <form method="POST" action="{{ route('reportes.resolver', $reporte->id) }}" onsubmit="return confirm('¿Dar de baja esta publicación y marcar el reporte como revisado?')">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">Dar de baja</button>
                                            </form>
                                            <form method="POST" action="{{ route('reportes.descartar', $reporte->id) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-secondary btn-sm">Descartar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection