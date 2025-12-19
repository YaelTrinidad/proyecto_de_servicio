@extends('layouts.app')

@section('title', 'TÍTULO DE LA PÁGINA - INGÉNESIS')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>🔖 TÍTULO DE LA PÁGINA</h1>
        <p style="font-size: 1.2em; margin-top: 10px;">Subtítulo o descripción corta</p>
    </div>
</div>

<section class="container">
    <!-- Sección Principal -->
    <div class="content-section">
        <h2>Título de Sección</h2>
        <p>
            Aquí va el contenido principal de tu página. Puedes agregar párrafos,
            listas, tablas, y cualquier otro elemento HTML que necesites.
        </p>
        
        <h3>Subsección</h3>
        <p>Contenido de la subsección...</p>
        
        <ul>
            <li>Elemento de lista 1</li>
            <li>Elemento de lista 2</li>
            <li>Elemento de lista 3</li>
        </ul>
    </div>
    
    <!-- Sección Secundaria con Fondo Gris -->
    <div class="content-section" style="background: #f8f9fa;">
        <h2>Otra Sección</h2>
        <p>
            Esta sección tiene fondo gris para diferenciarla visualmente.
        </p>
    </div>
    
    <!-- Sección con Gradiente -->
    <div class="content-section" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white;">
        <h2 style="color: white; border-bottom-color: white;">Sección Destacada</h2>
        <p>
            Esta sección tiene un fondo degradado azul y texto blanco.
        </p>
    </div>
    
    <!-- Call to Action (Opcional) -->
    <div class="cta-section" style="margin: 60px 0; border-radius: 12px;">
        <h2>Llamada a la Acción</h2>
        <p style="font-size: 1.2em; margin-bottom: 30px;">
            Texto motivacional o call to action
        </p>
        <a href="{{ route('contacto') }}" class="btn-primary">Botón de Acción</a>
    </div>
</section>
@endsection
