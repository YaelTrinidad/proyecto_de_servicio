@extends('layouts.app')

@section('title', 'Proceso de Evaluación - INGÉNESIS')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>⚖️ Proceso de Evaluación de Pares</h1>
    </div>
</div>

<section class="container">
    <div class="content-section">
        <h2>Sistema de Revisión por Pares</h2>
        <p>
            INGÉNESIS utiliza un sistema de revisión por pares doble ciego, donde ni los autores 
            conocen la identidad de los revisores, ni los revisores conocen la identidad de los autores.
        </p>
        
        <h3>Etapas del Proceso</h3>
        
        <div style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #C85A1F;">
            <h4 style="color: #C85A1F;">1. Recepción del Manuscrito</h4>
            <p>El editor verifica que el manuscrito cumple con los requisitos básicos de formato y originalidad.</p>
        </div>
        
        <div style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #C85A1F;">
            <h4 style="color: #C85A1F;">2. Revisión por Pares</h4>
            <p>El manuscrito es enviado a dos revisores expertos en el área para su evaluación.</p>
        </div>
        
        <div style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #C85A1F;">
            <h4 style="color: #C85A1F;">3. Decisión Editorial</h4>
            <p>El editor toma la decisión final basándose en los dictámenes de los revisores.</p>
        </div>
        
        <div style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #C85A1F;">
            <h4 style="color: #C85A1F;">4. Publicación</h4>
            <p>Los manuscritos aceptados son preparados para su publicación.</p>
        </div>
    </div>
    
    <div class="content-section" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white;">
        <h2 style="color: white; border-bottom-color: white;">Tiempo de Evaluación</h2>
        <p>El proceso de evaluación toma aproximadamente 3-6 meses desde la recepción del manuscrito.</p>
    </div>
</section>
@endsection
