@extends('layouts.app')

@section('title', 'Generador de Citas - INGÉNESIS')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>📚 Generador de Citas</h1>
    </div>
</div>

<section class="container">
    <div class="content-section">
        <h2>Herramienta de Citación</h2>
        <p>
            INGÉNESIS utiliza el formato APA 7ª edición para las referencias bibliográficas.
        </p>
        
        <div style="background: #f8f9fa; padding: 30px; border-radius: 8px; margin: 20px 0;">
            <h3>Recursos de Citación</h3>
            <ul>
                <li><a href="https://apastyle.apa.org/" target="_blank" style="color: #C85A1F;">APA Style</a> - Guía oficial</li>
                <li><a href="https://www.mendeley.com/" target="_blank" style="color: #C85A1F;">Mendeley</a> - Gestor de referencias</li>
                <li><a href="https://www.zotero.org/" target="_blank" style="color: #C85A1F;">Zotero</a> - Gestor de referencias</li>
            </ul>
        </div>
    </div>
</section>
@endsection
