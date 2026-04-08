document.addEventListener('DOMContentLoaded', function () {

    const pillsRol = document.querySelectorAll('.pill-rol');
    const inputRol = document.getElementById('input-rol');

    if (pillsRol.length && inputRol) {
        pillsRol.forEach(function (pill) {
            pill.addEventListener('click', function () {
                pillsRol.forEach(function (p) { p.classList.remove('activo'); });
                pill.classList.add('activo');
                inputRol.value = pill.dataset.valor;
            });
        });
    }

    const pillsTipo = document.querySelectorAll('.pill-tipo');
    const inputTipo = document.getElementById('input-tipo');

    if (pillsTipo.length && inputTipo) {
        pillsTipo.forEach(function (pill) {
            pill.addEventListener('click', function () {
                pillsTipo.forEach(function (p) { p.classList.remove('activo'); });
                pill.classList.add('activo');
                inputTipo.value = pill.dataset.valor;
            });
        });
    }

    const textarea = document.getElementById('comentario');
    const contador = document.getElementById('contador-comentario');

    if (textarea && contador) {
        function actualizarContador() {
            var len = textarea.value.length;
            contador.textContent = len + ' / 1000 caracteres';
            if (len >= 950) {
                contador.style.color = '#c0392b';
            } else {
                contador.style.color = '';
            }
        }
        textarea.addEventListener('input', actualizarContador);
        actualizarContador();
    }

    const formPqrs = document.getElementById('form-pqrs');
    const btnSubmit = document.getElementById('btn-submit-pqrs');

    if (formPqrs && btnSubmit) {
        formPqrs.addEventListener('submit', function (e) {
            var nombres = document.getElementById('nombres');
            var apellidos = document.getElementById('apellidos');
            var correo = document.getElementById('correo');
            var comentarioVal = textarea ? textarea.value.trim() : '';
            var rolVal = inputRol ? inputRol.value : '';
            var tipoVal = inputTipo ? inputTipo.value : '';

            var errores = [];

            if (nombres && nombres.value.trim() === '') {
                errores.push('El campo nombres es obligatorio.');
            }
            if (apellidos && apellidos.value.trim() === '') {
                errores.push('El campo apellidos es obligatorio.');
            }
            if (correo) {
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (correo.value.trim() === '') {
                    errores.push('El correo es obligatorio.');
                } else if (!emailRegex.test(correo.value.trim())) {
                    errores.push('Ingresa un correo electrónico válido.');
                }
            }
            if (!rolVal) {
                errores.push('Debes seleccionar un rol.');
            }
            if (!tipoVal) {
                errores.push('Debes seleccionar un tipo de PQRS.');
            }
            if (comentarioVal.length < 10) {
                errores.push('El comentario debe tener al menos 10 caracteres.');
            }

            if (errores.length > 0) {
                e.preventDefault();
                var contenedor = document.getElementById('errores-js');
                if (contenedor) {
                    var lista = errores.map(function (err) { return '<li>' + err + '</li>'; }).join('');
                    contenedor.innerHTML = '<ul class="mb-0">' + lista + '</ul>';
                    contenedor.style.display = 'block';
                }
                return;
            }

            btnSubmit.disabled = true;
            btnSubmit.textContent = 'Enviando...';
        });
    }

    var erroresJs = document.getElementById('errores-js');
    if (erroresJs) {
        erroresJs.style.display = 'none';
    }
});