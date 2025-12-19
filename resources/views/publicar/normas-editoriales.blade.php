@extends('layouts.app')

@section('title', 'Normas Editoriales - INGÉNESIS')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>📋 Normas Editoriales</h1>
        <p style="font-size: 1.2em; margin-top: 10px;">Lineamientos para la preparación de manuscritos</p>
    </div>
</div>

<section class="container">
    <div class="content-section">
        <h2>Normas Generales</h2>
        <p>
            Los manuscritos enviados a INGÉNESIS deben ser inéditos y no estar en proceso de evaluación 
            en ninguna otra revista. Todos los trabajos serán sometidos a revisión por pares bajo el 
            sistema de doble ciego.
        </p>
        
        <h3>Estructura del Manuscrito</h3>
        <ul>
            <li><strong>Título:</strong> Claro, conciso y descriptivo (máximo 15 palabras)</li>
            <li><strong>Autores:</strong> Nombre completo, afiliación institucional y correo electrónico</li>
            <li><strong>Resumen:</strong> Máximo 250 palabras en español e inglés (abstract)</li>
            <li><strong>Palabras clave:</strong> 3 a 5 términos en español e inglés (keywords)</li>
            <li><strong>Introducción:</strong> Contexto, problemática y objetivos</li>
            <li><strong>Metodología:</strong> Descripción detallada del método utilizado</li>
            <li><strong>Resultados:</strong> Presentación clara de los hallazgos</li>
            <li><strong>Discusión:</strong> Interpretación y comparación con otros estudios</li>
            <li><strong>Conclusiones:</strong> Principales aportaciones y líneas futuras</li>
            <li><strong>Referencias:</strong> Siguiendo el formato especificado</li>
        </ul>
    </div>
    
    <div class="content-section" style="background: #f8f9fa;">
        <h2>Formato del Documento</h2>
        <ul>
            <li>Tamaño de página: Carta (21.59 × 27.94 cm)</li>
            <li>Márgenes: 2.5 cm en todos los lados</li>
            <li>Fuente: Times New Roman, 12 puntos</li>
            <li>Interlineado: 1.5</li>
            <li>Alineación: Justificada</li>
            <li>Numeración de páginas: Inferior derecha</li>
        </ul>
    </div>
    
    <div class="content-section">
        <h2>Extensión del Manuscrito</h2>
        <ul>
            <li><strong>Artículos de investigación:</strong> 15-25 páginas</li>
            <li><strong>Artículos de revisión:</strong> 20-30 páginas</li>
            <li><strong>Notas técnicas:</strong> 8-12 páginas</li>
        </ul>
    </div>
    
    <div class="cta-section" style="margin: 60px 0; border-radius: 12px;">
        <h2>¿Listo para enviar tu manuscrito?</h2>
        <p style="font-size: 1.2em; margin-bottom: 30px;">
            Revisa la lista de comprobación antes de enviar
        </p>
        <a href="{{ route('lista-comprobacion') }}" class="btn-primary">Ver Lista de Comprobación</a>
    </div>
</section>
@endsection
