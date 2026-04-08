@extends('template')

@section('content')

<section class="hero-section" style="padding: 3.5rem 0;">
    <div class="container">
        <h1 style="font-size: 2.4rem;">Soporte / PQRS</h1>
        <p>Tu opinión es el ingrediente más valioso que tenemos.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                @if(session('success'))
                <div class="alerta-exito">
                    ✅ {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div id="errores-js" class="alert alert-danger"></div>

                <div class="card p-4 p-md-5">
                    <h4 class="mb-4" style="color: var(--color-primario); font-family: 'Playfair Display', serif;">Envíanos tu mensaje</h4>

                    <form method="POST" action="{{ route('soporte.store') }}" id="form-pqrs">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="nombres" class="form-label">Nombres</label>
                                <input type="text" class="form-control" id="nombres" name="nombres" value="{{ old('nombres') }}" placeholder="Tu nombre">
                            </div>
                            <div class="col-md-6">
                                <label for="apellidos" class="form-label">Apellidos</label>
                                <input type="text" class="form-control" id="apellidos" name="apellidos" value="{{ old('apellidos') }}" placeholder="Tus apellidos">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="correo" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="correo" name="correo" value="{{ old('correo') }}" placeholder="tucorreo@ejemplo.com">
                        </div>

                        <div class="mb-4">
                            <label class="form-label d-block">Rol</label>
                            <input type="hidden" id="input-rol" name="rol" value="{{ old('rol') }}">
                            <span class="pill-rol {{ old('rol') === 'Cliente' ? 'activo' : '' }}" data-valor="Cliente">👤 Cliente</span>
                            <span class="pill-rol {{ old('rol') === 'Socio' ? 'activo' : '' }}" data-valor="Socio">🤝 Socio</span>
                            <span class="pill-rol {{ old('rol') === 'Empleado' ? 'activo' : '' }}" data-valor="Empleado">💼 Empleado</span>
                        </div>

                        <div class="mb-4">
                            <label class="form-label d-block">Tipo de PQRS</label>
                            <input type="hidden" id="input-tipo" name="tipo_pqrs" value="{{ old('tipo_pqrs') }}">
                            <span class="pill-tipo {{ old('tipo_pqrs') === 'Queja' ? 'activo' : '' }}" data-valor="Queja">😠 Queja</span>
                            <span class="pill-tipo {{ old('tipo_pqrs') === 'Felicitacion' ? 'activo' : '' }}" data-valor="Felicitacion">🎉 Felicitación</span>
                            <span class="pill-tipo {{ old('tipo_pqrs') === 'Recomendacion' ? 'activo' : '' }}" data-valor="Recomendacion">💡 Recomendación</span>
                        </div>

                        <div class="mb-4">
                            <label for="comentario" class="form-label">Comentario</label>
                            <textarea class="form-control" id="comentario" name="comentario" rows="5" maxlength="1000" placeholder="Cuéntanos qué piensas...">{{ old('comentario') }}</textarea>
                            <div class="contador-chars" id="contador-comentario">0 / 1000 caracteres</div>
                        </div>

                        <button type="submit" class="btn-cafe w-100" id="btn-submit-pqrs" style="padding: 0.85rem;">
                            Enviar mensaje
                        </button>

                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var erroresJs = document.getElementById('errores-js');
    if (erroresJs) {
        erroresJs.style.display = 'none';
    }
});
</script>
@endpush