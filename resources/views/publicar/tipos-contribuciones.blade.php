@extends('layouts.app')

@section('title', 'Tipos de Contribuciones - INGÉNESIS')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>📝 Tipos de Contribuciones</h1>
    </div>
</div>

<section class="container">
    <div class="content-section">
        <h2>1. Artículos de Investigación</h2>
        <p>
            Trabajos originales que presentan resultados de investigación científica o tecnológica.
            Deben incluir introducción, metodología, resultados, discusión y conclusiones.
        </p>
        <p><strong>Extensión:</strong> 15-25 páginas</p>
    </div>
    
    <div class="content-section" style="background: #f8f9fa;">
        <h2>2. Artículos de Revisión</h2>
        <p>
            Análisis crítico y sistemático del estado del arte en un área específica del conocimiento.
        </p>
        <p><strong>Extensión:</strong> 20-30 páginas</p>
    </div>
    
    <div class="content-section">
        <h2>3. Notas Técnicas</h2>
        <p>
            Trabajos breves que describen métodos, técnicas o aplicaciones innovadoras.
        </p>
        <p><strong>Extensión:</strong> 8-12 páginas</p>
    </div>
</section>
@endsection
