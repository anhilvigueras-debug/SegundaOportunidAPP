@extends('layouts.app')

@section('titulo', 'SegundaOportunidAPP - Inicio')

@section('contenido')
    <!-- Hero Principal Motivacional -->
    <section class="container mb-5">
        <div class="p-4 p-md-5 bg-white border-0 rounded-4 shadow-sm">
            <div class="row align-items-center gy-4">
                <div class="col-lg-8 text-center text-lg-start">
                    <span class="badge rounded-pill px-3 py-2 mb-3 text-white" style="background-color: var(--color-menu);">
                        🌱 Economía Circular y Apoyo Comunitario
                    </span>
                    <h1 class="titulo-principal mb-3">Dale una segunda vida a lo que ya no usas y ayuda a tu comunidad</h1>
                    <p class="texto-normal text-muted mb-4">
                        En <strong>SegundaOportunidAPP</strong> conectamos personas que desean donar o vender artículos en buen estado con quienes más los necesitan. Fácil, seguro y cerca de ti.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-2">
                        <a href="{{ route('publicaciones.index') }}" class="btn btn-primary btn-lg rounded-pill px-4 texto-secundario fw-bold">
                            Explorar Catálogo
                        </a>
                        @auth
                            <a href="{{ route('publicaciones.create') }}" class="btn btn-outline-secondary btn-lg rounded-pill px-4 texto-secundario fw-bold">
                                + Publicar o Donar ahora
                            </a>
                        @else
                            <a href="{{ route('registro') }}" class="btn btn-outline-secondary btn-lg rounded-pill px-4 texto-secundario fw-bold">
                                Únete Gratis
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="p-4 rounded-4 text-center" style="background-color: #f8f9fa;">
                        <p class="fw-bold text-uppercase small text-muted mb-3">Impacto de nuestra comunidad</p>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="p-3 bg-white rounded-3 shadow-sm">
                                    <h3 class="fw-bold mb-0 text-primary">+120</h3>
                                    <small class="text-muted">Objetos reutilizados</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-white rounded-3 shadow-sm">
                                    <h3 class="fw-bold mb-0 text-success">100%</h3>
                                    <small class="text-muted">Apoyo local</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Motivacional: Beneficios y Cómo Funciona -->
    <section class="container mb-5" aria-label="¿Por qué participar?">
        <div class="text-center mb-4">
            <h2 class="subtitulo mb-1">¿Por qué usar SegundaOportunidAPP?</h2>
            <p class="texto-secundario text-muted">Cada artículo compartido genera un cambio real en tu entorno</p>
        </div>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center bg-white">
                    <div class="fs-1 mb-2">🤝</div>
                    <h3 class="encabezado mb-2">Ayuda Directa</h3>
                    <p class="texto-secundario text-muted mb-0">
                        Dona libros, ropa, muebles o herramientas a familias y estudiantes de tu ciudad sin intermediarios.
                    </p>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center bg-white">
                    <div class="fs-1 mb-2">💰</div>
                    <h3 class="encabezado mb-2">Ahorra y Emprende</h3>
                    <p class="texto-secundario text-muted mb-0">
                        Encuentra artículos en excelente estado a precios accesibles o vende lo que ya no utilizas en casa.
                    </p>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center bg-white">
                    <div class="fs-1 mb-2">🌍</div>
                    <h3 class="encabezado mb-2">Cuida el Planeta</h3>
                    <p class="texto-secundario text-muted mb-0">
                        Prolongar la vida útil de los objetos reduce residuos y fomenta un consumo responsable y sostenible.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Carrusel de Artículos Destacados -->
    <section class="container mb-5" aria-label="Artículos destacados">
        <h2 class="subtitulo mb-3">Artículos destacados</h2>
        <div class="card border-0 shadow-sm overflow-hidden rounded-4">
            <div id="carouselDestacados" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselDestacados" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselDestacados" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#carouselDestacados" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="{{ asset('img/bici1.jpg') }}" class="d-block w-100" style="height: 380px; object-fit: cover;" alt="Bicicleta usada">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded-3">
                            <h3 class="encabezado text-white mb-1">Bicicleta de montaña</h3>
                            <p class="texto-secundario text-white mb-0">En buen estado, lista para una segunda vida.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('img/libros1.jpg') }}" class="d-block w-100" style="height: 380px; object-fit: cover;" alt="Colección de libros">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded-3">
                            <h3 class="encabezado text-white mb-1">Colección de libros</h3>
                            <p class="texto-secundario text-white mb-0">Donación disponible para quien la necesite.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('img/silla1.png') }}" class="d-block w-100" style="height: 380px; object-fit: cover;" alt="Silla de oficina">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded-3">
                            <h3 class="encabezado text-white mb-1">Silla de oficina</h3>
                            <p class="texto-secundario text-white mb-0">Cómoda y en excelente estado.</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselDestacados" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselDestacados" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Banner Final de Llamado a la Acción -->
    <section class="container mb-4">
        <div class="p-4 p-md-5 rounded-4 text-white text-center shadow-sm" style="background-color: var(--color-menu);">
            <h2 class="subtitulo text-white mb-2">¿Tienes algo en casa que ya no utilizas?</h2>
            <p class="texto-normal text-white-50 mb-4">
                Publícalo en menos de un minuto. Para alguien más puede ser justo lo que estaba buscando.
            </p>
            <a href="{{ route('publicaciones.create') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold texto-secundario">
                Publicar un artículo ahora
            </a>
        </div>
    </section>
@endsection