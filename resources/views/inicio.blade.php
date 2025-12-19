@extends('layouts.app')

@section('title', 'Inicio - INGÉNESIS Revista Científica')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <img src="{{ asset('images/logo-posgrado.png') }}" alt="División de Posgrado e Investigación" style="max-width: 300px; margin-bottom: 30px;">
            
            <h1>INGÉNESIS</h1>
            <p>Revista Científica Multidisciplinaria del Instituto Tecnológico de Oaxaca</p>
            
            <div class="hero-illustration">
                <img src="{{ asset('images/ilustracion-ciencia.jpg') }}" alt="Investigación Científica" style="width: 100%; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
            </div>
            
            <p style="font-size: 1.1em; margin-top: 30px;">
                Estimados (as) lectores, me complace darles la bienvenida a INGÉNESIS, revista 
                científica multidisciplinaria del Instituto Tecnológico de Oaxaca.
            </p>
        </div>
    </div>
</section>

<!-- Información de la Revista -->
<section class="container">
    <div class="info-cards">
        <div class="info-card">
            <h3>📚 Acerca de INGÉNESIS</h3>
            <p>
                INGÉNESIS es una revista arbitrada que publica artículos de investigación 
                originales en las áreas de Ciencias Sociales, Ciencias Químicas y Ciencias de 
                la Ingeniería. La revista INGÉNESIS se publica periódicamente de manera semestral.
            </p>
        </div>
        
        <div class="info-card">
            <h3>🎯 Comité Editorial</h3>
            <p>
                El comité editorial de la revista INGÉNESIS está integrado por investigadores de 
                reconocido prestigio en sus respectivas áreas. Los artículos son sometidos a un 
                proceso de revisión por pares doble ciego para garantizar su calidad.
            </p>
        </div>
        
        <div class="info-card">
            <h3>🌟 Objetivo</h3>
            <p>
                La revista INGÉNESIS es una importante plataforma para la difusión del 
                conocimiento científico y la investigación académica. Su objetivo es contribuir al 
                desarrollo del conocimiento y la cultura en México.
            </p>
        </div>
    </div>
</section>

<!-- Última Edición -->
<section class="container">
    <div class="content-section">
        <h2 style="text-align: center; margin-bottom: 40px;">📖 Última Edición</h2>
        
        <div style="display: flex; gap: 40px; align-items: center; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 300px;">
                <img src="{{ asset('images/citea-2025.jpg') }}" alt="INGÉNESIS #2" style="width: 100%; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
            </div>
            
            <div style="flex: 2; min-width: 300px;">
                <h3 style="color: #C85A1F; font-size: 2em;">INGÉNESIS #2</h3>
                <p style="color: #666; margin-bottom: 20px;">4 de noviembre, 2025</p>
                
                <p style="line-height: 1.8; margin-bottom: 20px;">
                    En las ediciones que conforman la revista INGÉNESIS, les presentamos una selección 
                    de artículos de alta calidad que abordan temas relevantes para la sociedad mexicana. 
                    Los artículos cubren una amplia gama de disciplinas, desde las ciencias naturales 
                    hasta las ciencias sociales.
                </p>
                
                <p style="font-style: italic; color: #666; margin-bottom: 20px;">
                    Les invito a leer y compartir los artículos de esta edición. Estamos seguros de 
                    que encontrarán información valiosa y estimulante.
                </p>
                
                <p style="font-weight: 600;">
                    Dra. Alma Dolores Pérez Santiago<br>
                    <span style="color: #666; font-weight: normal;">Editora en Jefe</span>
                </p>
                
                <a href="{{ route('publicaciones') }}" class="btn-primary" style="margin-top: 20px;">
                    Ver Publicaciones
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
    <div class="container">
        <h2>¿Tienes una investigación para publicar?</h2>
        <p style="font-size: 1.2em; margin-bottom: 30px;">
            Conoce nuestras políticas editoriales y proceso de envío
        </p>
        <a href="{{ route('politicas') }}" class="btn-primary">Consultar Políticas</a>
    </div>
</section>

<!-- Información del Instituto -->
<section class="container">
    <div class="content-section" style="text-align: center;">
        <img src="{{ asset('images/edificio-posgrado.jpg') }}" alt="División de Posgrado" style="width: 100%; max-width: 700px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
        
        <h2>División de Estudios de Posgrado e Investigación</h2>
        <p style="max-width: 800px; margin: 20px auto; line-height: 1.8;">
            El Instituto Tecnológico de Oaxaca es una institución de educación superior 
            comprometida con la generación y difusión del conocimiento científico y tecnológico, 
            contribuyendo al desarrollo regional y nacional.
        </p>
    </div>
</section>

<!-- Redes Sociales TecNM -->
<section class="container" style="margin-bottom: 60px;">
    <div class="content-section" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; text-align: center;">
        <img src="{{ asset('images/reunion-tecnm.jpg') }}" alt="TecNM" style="width: 100%; max-width: 600px; border-radius: 12px; margin-bottom: 20px;">
        
        <h3 style="color: white; margin-bottom: 15px;">Síguenos en Redes Sociales</h3>
        <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
            <span>📘 TecNMOaxaca</span>
            <span>🐦 @TecNM_MX</span>
            <span>📺 TecNM Oaxaca</span>
        </div>
    </div>
</section>
@endsection
