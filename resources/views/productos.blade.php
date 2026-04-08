@extends('template')

@section('content')

<section class="hero-section" style="padding: 3.5rem 0;">
    <div class="container">
        <h1 style="font-size: 2.4rem;">Nuestro Catálogo</h1>
        <p>Explora toda nuestra selección de bebidas artesanales.</p>
    </div>
</section>

<section>
    <div class="container">

        <ul class="nav tabs-filtro mb-4 border-bottom">
            <li class="nav-item">
                <a class="nav-link active" href="#" data-categoria="todos">Todos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-categoria="caliente">Calientes</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-categoria="frio">Fríos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" data-categoria="especial">Especiales</a>
            </li>
        </ul>

        @php
        $catalogo = [
            ['img' => 'espresso.png', 'nombre' => 'Espresso Clásico', 'ingredientes' => ['Café 100% arábica', 'Agua filtrada'], 'precio' => '$4.500', 'categoria' => 'caliente'],
            ['img' => 'latte.png', 'nombre' => 'Latte de Caramelo', 'ingredientes' => ['Espresso doble', 'Leche vaporizada', 'Caramelo artesanal'], 'precio' => '$7.800', 'categoria' => 'caliente'],
            ['img' => 'mocha.png', 'nombre' => 'Mocha Artesanal', 'ingredientes' => ['Espresso', 'Cacao 70%', 'Crema de leche'], 'precio' => '$9.200', 'categoria' => 'caliente'],
            ['img' => 'cold.png', 'nombre' => 'Cold Brew Especial', 'ingredientes' => ['Café Huila infusionado 18h', 'Hielo filtrado'], 'precio' => '$8.500', 'categoria' => 'frio'],
            ['img' => 'frappe.png', 'nombre' => 'Frappé de Vainilla', 'ingredientes' => ['Café frío', 'Leche', 'Vainilla natural', 'Hielo'], 'precio' => '$9.800', 'categoria' => 'frio'],
            ['img' => 'tonica.png', 'nombre' => 'Tónica de Café', 'ingredientes' => ['Espresso frío', 'Agua tónica', 'Limón', 'Hielo'], 'precio' => '$8.000', 'categoria' => 'frio'],
            ['img' => 'autor.png', 'nombre' => 'Café de Autor', 'ingredientes' => ['Mezcla exclusiva del barista', 'Leche de avena', 'Jengibre'], 'precio' => '$11.500', 'categoria' => 'especial'],
            ['img' => 'matcha.png', 'nombre' => 'Matcha Latte Café', 'ingredientes' => ['Espresso', 'Matcha japonés', 'Leche de almendra'], 'precio' => '$10.900', 'categoria' => 'especial'],
            ['img' => 'honey.png', 'nombre' => 'Honey Flat White', 'ingredientes' => ['Ristretto doble', 'Leche microespumada', 'Miel de abejas'], 'precio' => '$9.500', 'categoria' => 'especial'],
        ];
        @endphp

    <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-4" id="grilla-productos">
        @foreach($catalogo as $item)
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

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelectorAll('.tabs-filtro .nav-link');
    var tarjetas = document.querySelectorAll('.producto-card');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function (e) {
            e.preventDefault();
            tabs.forEach(function (t) { t.classList.remove('active'); });
            tab.classList.add('active');
            var cat = tab.dataset.categoria;
            tarjetas.forEach(function (card) {
                if (cat === 'todos' || card.dataset.categoria === cat) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endpush