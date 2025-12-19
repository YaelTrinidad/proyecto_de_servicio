@extends('layouts.app')

@section('title', 'Publicaciones - INGÉNESIS')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>📚 Publicaciones</h1>
        <p style="font-size: 1.2em; margin-top: 10px;">Revisa nuestras ediciones y artículos científicos</p>
    </div>
</div>

<!-- Publicaciones Grid -->
<section class="container">
    <!-- Edición Actual -->
    <div class="content-section" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; margin-bottom: 50px;">
        <h2 style="color: white; border-bottom-color: white;">🌟 Edición Actual - INGÉNESIS #2</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px; align-items: center; margin-top: 30px;">
            <div>
                <img src="{{ asset('images/citea-2025.jpg') }}" alt="Portada INGÉNESIS #2" style="width: 100%; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
            </div>
            
            <div>
                <h3 style="color: white; font-size: 1.8em; margin-bottom: 15px;">Volumen 1, Número 2 (2025)</h3>
                <p style="margin-bottom: 15px; line-height: 1.8;">
                    <strong>Fecha de publicación:</strong> 4 de noviembre, 2025
                </p>
                
                <p style="margin-bottom: 20px; line-height: 1.8;">
                    Esta edición presenta una selección de artículos de investigación originales 
                    en las áreas de Ciencias Sociales, Ciencias Químicas y Ciencias de la Ingeniería, 
                    sometidos a revisión por pares doble ciego.
                </p>
                
                <a href="#" class="btn-primary" style="background: white; color: #1e3c72;">
                    📥 Descargar Edición Completa (PDF)
                </a>
            </div>
        </div>
    </div>
    
    <!-- Artículos de la Edición Actual -->
    <div class="content-section">
        <h2>📄 Artículos de esta Edición</h2>
        
        <div class="publications-grid">
            <!-- Artículo 1 -->
            <div class="publication-card">
                <div class="publication-content">
                    <h3 class="publication-title">Análisis de algoritmos de aprendizaje automático aplicados a redes neuronales</h3>
                    <div class="publication-date">
                        <strong>Autores:</strong> Dr. Juan Pérez García, Dra. María López Hernández<br>
                        <strong>Área:</strong> Ingeniería en Sistemas Computacionales<br>
                        <strong>Páginas:</strong> 1-15
                    </div>
                    <p class="publication-excerpt">
                        Este artículo presenta un análisis comparativo de diferentes algoritmos de 
                        aprendizaje automático aplicados a redes neuronales profundas, evaluando su 
                        eficiencia en problemas de clasificación...
                    </p>
                    <a href="#" class="btn-read-more">Leer artículo completo →</a>
                </div>
            </div>
            
            <!-- Artículo 2 -->
            <div class="publication-card">
                <div class="publication-content">
                    <h3 class="publication-title">Impacto de las energías renovables en el desarrollo sustentable de Oaxaca</h3>
                    <div class="publication-date">
                        <strong>Autores:</strong> M.C. Carlos Ruiz Martínez, Dra. Ana Gómez Silva<br>
                        <strong>Área:</strong> Ingeniería en Energías Renovables<br>
                        <strong>Páginas:</strong> 16-28
                    </div>
                    <p class="publication-excerpt">
                        Estudio sobre la implementación de tecnologías de energía renovable en 
                        comunidades rurales de Oaxaca y su impacto en el desarrollo económico 
                        y social de la región...
                    </p>
                    <a href="#" class="btn-read-more">Leer artículo completo →</a>
                </div>
            </div>
            
            <!-- Artículo 3 -->
            <div class="publication-card">
                <div class="publication-content">
                    <h3 class="publication-title">Síntesis y caracterización de nanopartículas de óxido de zinc para aplicaciones biomédicas</h3>
                    <div class="publication-date">
                        <strong>Autores:</strong> Dra. Laura Sánchez Torres, Dr. Roberto Cruz Méndez<br>
                        <strong>Área:</strong> Química y Nanomateriales<br>
                        <strong>Páginas:</strong> 29-42
                    </div>
                    <p class="publication-excerpt">
                        Investigación sobre la síntesis de nanopartículas de óxido de zinc mediante 
                        métodos verdes y su potencial aplicación en el desarrollo de biomateriales 
                        para uso médico...
                    </p>
                    <a href="#" class="btn-read-more">Leer artículo completo →</a>
                </div>
            </div>
            
            <!-- Artículo 4 -->
            <div class="publication-card">
                <div class="publication-content">
                    <h3 class="publication-title">Educación 4.0: Transformación digital en instituciones de educación superior</h3>
                    <div class="publication-date">
                        <strong>Autores:</strong> Dr. Fernando Ramírez León, M.C. Patricia Ortiz Vásquez<br>
                        <strong>Área:</strong> Ciencias Sociales y Educación<br>
                        <strong>Páginas:</strong> 43-56
                    </div>
                    <p class="publication-excerpt">
                        Análisis de la implementación de tecnologías digitales en la educación 
                        superior y su impacto en los procesos de enseñanza-aprendizaje en el 
                        contexto de la Industria 4.0...
                    </p>
                    <a href="#" class="btn-read-more">Leer artículo completo →</a>
                </div>
            </div>
            
            <!-- Artículo 5 -->
            <div class="publication-card">
                <div class="publication-content">
                    <h3 class="publication-title">Optimización de procesos industriales mediante simulación computacional</h3>
                    <div class="publication-date">
                        <strong>Autores:</strong> Dr. Miguel Ángel Torres Díaz, Ing. Sandra Morales Cruz<br>
                        <strong>Área:</strong> Ingeniería Industrial<br>
                        <strong>Páginas:</strong> 57-70
                    </div>
                    <p class="publication-excerpt">
                        Propuesta de metodología para la optimización de líneas de producción 
                        mediante herramientas de simulación computacional, aplicada a la industria 
                        manufacturera...
                    </p>
                    <a href="#" class="btn-read-more">Leer artículo completo →</a>
                </div>
            </div>
            
            <!-- Artículo 6 -->
            <div class="publication-card">
                <div class="publication-content">
                    <h3 class="publication-title">Análisis de la calidad del agua en cuencas hidrográficas de la región Valles Centrales</h3>
                    <div class="publication-date">
                        <strong>Autores:</strong> M.C. Jorge Luis Martínez Robles, Dra. Claudia Velasco Pérez<br>
                        <strong>Área:</strong> Ingeniería Ambiental<br>
                        <strong>Páginas:</strong> 71-85
                    </div>
                    <p class="publication-excerpt">
                        Estudio sobre los parámetros fisicoquímicos y biológicos del agua en 
                        principales cuencas de Oaxaca, evaluando el impacto de actividades 
                        antropogénicas en la calidad del recurso hídrico...
                    </p>
                    <a href="#" class="btn-read-more">Leer artículo completo →</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Ediciones Anteriores -->
    <div class="content-section" style="background: #f8f9fa;">
        <h2>📖 Ediciones Anteriores</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-top: 30px;">
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center;">
                <div style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 20px; border-radius: 8px; margin-bottom: 15px;">
                    <h3 style="color: white; font-size: 2em; margin: 0;">Vol. 1, No. 1</h3>
                    <p style="margin: 10px 0 0 0;">2024</p>
                </div>
                <p style="color: #666; margin-bottom: 20px;">Primera edición de INGÉNESIS</p>
                <a href="#" class="btn-read-more">Ver edición →</a>
            </div>
        </div>
    </div>
    
    <!-- CTA -->
    <div class="cta-section" style="margin: 60px 0; border-radius: 12px;">
        <h2>¿Deseas publicar en INGÉNESIS?</h2>
        <p style="font-size: 1.2em; margin-bottom: 30px;">
            Consulta nuestras políticas editoriales y proceso de revisión
        </p>
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('politicas') }}" class="btn-primary">Ver Políticas</a>
            <a href="{{ route('normas-editoriales') }}" class="btn-primary">Normas Editoriales</a>
        </div>
    </div>
</section>

@push('styles')
<style>
@media (max-width: 768px) {
    .content-section > div[style*="grid-template-columns: 1fr 2fr"] {
        grid-template-columns: 1fr !important;
    }
}
</style>
@endpush
@endsection
