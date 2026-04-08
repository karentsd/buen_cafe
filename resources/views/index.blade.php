@extends('template')

@section('content')

<section class="hero-section">
    <div class="container">
        <h1>El Buen Café</h1>
        <p>Donde cada taza cuenta una historia, y tú eres el protagonista.<br>Café de especialidad con alma colombiana.</p>
        <a href="{{ route('productos') }}" class="btn-cafe">Ver Catálogo</a>
    </div>
</section>

<section style="background-color: var(--color-fondo);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="seccion-titulo">¿Por qué elegirnos?</h2>
            <p class="seccion-subtitulo">Tres razones que nos hacen únicos en cada sorbo.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card text-center p-4 h-100">
                    <span class="icono-card">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="#C68642" viewBox="0 0 16 16">
                            <path d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zm0 13A6 6 0 1 1 8 2a6 6 0 0 1 0 12z"/>
                            <path d="M8 4a.5.5 0 0 1 .5.5v3h2a.5.5 0 0 1 0 1H8a.5.5 0 0 1-.5-.5v-3.5A.5.5 0 0 1 8 4z"/>
                        </svg>
                    </span>
                    <h5 class="card-title">Frescura Garantizada</h5>
                    <p class="card-text text-muted">Tostamos nuestro café cada semana para asegurar el máximo aroma y sabor en tu taza.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center p-4 h-100">
                    <span class="icono-card">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="#C68642" viewBox="0 0 16 16">
                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                        </svg>
                    </span>
                    <h5 class="card-title">Calidad de Origen</h5>
                    <p class="card-text text-muted">Seleccionamos granos de las mejores fincas cafeteras del Huila, Nariño y el Eje Cafetero.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center p-4 h-100">
                    <span class="icono-card">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="#C68642" viewBox="0 0 16 16">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                            <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
                            <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
                        </svg>
                    </span>
                    <h5 class="card-title">Atención Especial</h5>
                    <p class="card-text text-muted">Cada cliente merece un trato único. Nuestro equipo está entrenado para hacerte sentir en casa.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="background-color: #fff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="seccion-titulo">Productos Destacados</h2>
            <p class="seccion-subtitulo">Una selección de nuestras estrellas del menú.</p>
        </div>
        @php
        $productos = [
            ['img' => 'espresso.png', 'nombre' => 'Espresso Clásico', 'ingredientes' => ['Café 100% arábica', 'Agua filtrada'], 'precio' => '$4.500', 'categoria' => 'caliente'],
            ['img' => 'latte.png', 'nombre' => 'Latte de Caramelo', 'ingredientes' => ['Espresso doble', 'Leche vaporizada', 'Caramelo artesanal'], 'precio' => '$7.800', 'categoria' => 'caliente'],
            ['img' => 'mocha.png', 'nombre' => 'Mocha Artesanal', 'ingredientes' => ['Espresso', 'Cacao 70%', 'Crema de leche'], 'precio' => '$9.200', 'categoria' => 'caliente'],
            ['img' => 'cold.png', 'nombre' => 'Cold Brew Especial', 'ingredientes' => ['Café Huila infusionado 18h', 'Hielo filtrado'], 'precio' => '$8.500', 'categoria' => 'frio'],
            ];
        @endphp
        <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-4" id="grilla-productos">
                @foreach($productos as $item)
                <div class="col producto-card" data-categoria="{{ $item['categoria'] }}">
                    
                    <div class="card h-100 shadow-sm border-0 coffee-card">
                        
                        <div class="coffee-card-img-box">
                            <img src="{{ asset('imgs/' . $item['img']) }}" alt="{{ $item['nombre'] }}" class="coffee-card-img">
                        </div>
                        <div class="card-body d-flex flex-column p-3">
                            <h6 class="card-title fw-bold text-dark mb-2 coffee-title">{{ $item['nombre'] }}</h6>
                            <ul class="list-unstyled mb-3 flex-grow-1 coffee-ingredients">
                                @foreach($item['ingredientes'] as $ing)
                                <li><i class="bi bi-dot"></i> {{ $ing }}</li>
                                @endforeach
                            </ul>
                            <div class="coffee-card-footer">
                                <span class="precio-destacado">{{ $item['precio'] }}</span>
                                <a href="{{ route('soporte') }}" class="btn-cafe-outline-sm">Pedir</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
    </div>
</section>

<section style="background-color: var(--color-fondo);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="seccion-titulo">Lo que dicen nuestros clientes</h2>
            <p class="seccion-subtitulo">Opiniones reales de quienes ya vivieron la experiencia.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="testimonio-estrellas">★★★★★</div>
                    <p class="card-text mb-3">"El mejor espresso que he tomado en mi vida. Se nota que usan granos de calidad y que aman lo que hacen."</p>
                    <strong style="color: var(--color-primario);">Valentina Ruiz</strong>
                    <small class="text-muted">Cliente frecuente</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="testimonio-estrellas">★★★★★</div>
                    <p class="card-text mb-3">"El cold brew es increíble. Nunca pensé que el café frío pudiera ser tan redondo y suave. Ya soy fan."</p>
                    <strong style="color: var(--color-primario);">Andrés Muñoz</strong>
                    <small class="text-muted">Estudiante universitario</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="testimonio-estrellas">★★★★☆</div>
                    <p class="card-text mb-3">"Ambiente acogedor y servicio excelente. El latte de caramelo es mi ritual matutino desde que los descubrí."</p>
                    <strong style="color: var(--color-primario);">Camila Torres</strong>
                    <small class="text-muted">Profesional creativa</small>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection