@extends('template')

@section('content')

<section class="hero-section" style="padding: 3.5rem 0;">
    <div class="container">
        <h1 style="font-size: 2.4rem;">Nosotros</h1>
        <p>Conoce la historia y las personas detrás de cada taza.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="seccion-titulo">Nuestra Esencia</h2>
            <p class="seccion-subtitulo">Los pilares que guían cada decisión en El Buen Café.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center">
                    <span class="icono-card">🎯</span>
                    <h5 class="card-title">Misión</h5>
                    <p class="card-text text-muted">Ofrecer café de especialidad con los más altos estándares de calidad, conectando a nuestros clientes con el origen de cada grano y brindando una experiencia memorable en cada visita.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center">
                    <span class="icono-card">🔭</span>
                    <h5 class="card-title">Visión</h5>
                    <p class="card-text text-muted">Ser el referente de cultura cafetera en la región para 2027, reconocidos por nuestra innovación, sostenibilidad y el impacto positivo que generamos en las comunidades productoras.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center">
                    <span class="icono-card">💎</span>
                    <h5 class="card-title">Valores</h5>
                    <p class="card-text text-muted">Honestidad en cada proceso, pasión por el café, respeto por el productor, calidez humana en el servicio y compromiso permanente con la excelencia.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="estadistica-bloque">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <span class="estadistica-numero">5+</span>
                <span class="estadistica-label">Años de experiencia</span>
            </div>
            <div class="col-md-3">
                <span class="estadistica-numero">3.200</span>
                <span class="estadistica-label">Clientes satisfechos</span>
            </div>
            <div class="col-md-3">
                <span class="estadistica-numero">12</span>
                <span class="estadistica-label">Orígenes de café</span>
            </div>
            <div class="col-md-3">
                <span class="estadistica-numero">97%</span>
                <span class="estadistica-label">Satisfacción general</span>
            </div>
        </div>
    </div>
</div>

<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="seccion-titulo">Nuestro Fundador</h2>
            <p class="seccion-subtitulo">La persona que convirtió su pasión en propósito.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="avatar-fundador">KS</div>
                <h4 style="color: var(--color-primario);">KarenT Sañudo</h4>
                <p class="text-muted mb-3" style="font-style: italic;">"El café no es solo una bebida, es un ritual que conecta personas."</p>
                <p class="mb-4">Barista certificado con más de 10 años de experiencia en el sector, KarenT fundó El Buen Café con la convicción de que cada cliente merece una experiencia auténtica. Formado en Colombia y España, ha desarrollado relaciones directas con agricultores de Nariño, Huila y el Eje Cafetero.</p>
            </div>
        </div>
    </div>
</section>

<section style="background-color: #fff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="seccion-titulo">Contáctanos</h2>
            <p class="seccion-subtitulo">Estamos aquí para atenderte.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <div style="font-size: 2rem; margin-bottom: 0.8rem;">✉</div>
                    <h6 class="card-title">Correo</h6>
                    <p class="text-muted" style="font-size: 0.92rem;">hola@elbuencafe.com<br>soporte@elbuencafe.com</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <div style="font-size: 2rem; margin-bottom: 0.8rem;">🕘</div>
                    <h6 class="card-title">Horario</h6>
                    <p class="text-muted" style="font-size: 0.92rem;">Lunes a Sábado<br>7:00 am – 8:00 pm<br>Domingo: 8:00 am – 5:00 pm</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <div style="font-size: 2rem; margin-bottom: 0.8rem;">📍</div>
                    <h6 class="card-title">Ubicación</h6>
                    <p class="text-muted" style="font-size: 0.92rem;">Calle del Café 42<br>Pasto, Nariño<br>Colombia</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection