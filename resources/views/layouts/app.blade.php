<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="INGÉNESIS - Revista Científica Multidisciplinaria del Instituto Tecnológico de Oaxaca">
    <title>@yield('title', 'INGÉNESIS - Revista Científica')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <!-- Header Institucional -->
    <header class="institutional-header">
        <div class="container">
            <div class="logos-banner">
                <img src="{{ asset('images/logos-banner.png') }}" alt="Logos Institucionales" class="logos-full">
            </div>
        </div>
    </header>

    <!-- Navegación Principal -->
    <nav class="main-navigation">
        <div class="container">
            <ul class="nav-menu">
                <li><a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'active' : '' }}">Inicio</a></li>
                <li><a href="{{ route('publicaciones') }}" class="{{ request()->routeIs('publicaciones') ? 'active' : '' }}">Publicaciones</a></li>
                <li><a href="{{ route('comite-editorial') }}" class="{{ request()->routeIs('comite-editorial') ? 'active' : '' }}">Comité Editorial</a></li>
                <li><a href="{{ route('politicas') }}" class="{{ request()->routeIs('politicas') ? 'active' : '' }}">Políticas</a></li>
                
                <!-- Dropdown Publicar -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Publicar <span class="arrow">▼</span></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('normas-editoriales') }}">Normas editoriales</a></li>
                        <li><a href="{{ route('tipos-contribuciones') }}">Tipos de contribuciones</a></li>
                        <li><a href="{{ route('preparacion-manuscritos') }}">Preparación de los manuscritos</a></li>
                        <li><a href="{{ route('carta-originalidad') }}">Carta de originalidad</a></li>
                        <li><a href="{{ route('lista-comprobacion') }}">Lista de comprobación</a></li>
                        <li><a href="{{ route('generador-citas') }}">Generador de citas</a></li>
                    </ul>
                </li>
                
                <!-- Dropdown Acerca de INGÉNESIS -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Acerca de INGÉNESIS <span class="arrow">▼</span></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('sobre-revista') }}">Sobre la revista</a></li>
                        <li><a href="{{ route('descripcion') }}">Descripción</a></li>
                        <li><a href="{{ route('convocatorias') }}">Convocatorias</a></li>
                        <li><a href="{{ route('indexaciones') }}">Indexaciones</a></li>
                        <li><a href="{{ route('contacto') }}">Contacto</a></li>
                        <li><a href="{{ route('protocolo-oai') }}">Protocolo OAI-PMH</a></li>
                        <li><a href="{{ route('frecuencia') }}">Frecuencia de publicación</a></li>
                        <li><a href="{{ route('enfoque-alcance') }}">Enfoque y alcance</a></li>
                        <li><a href="{{ route('derechos-autor') }}">Derechos de autor</a></li>
                        <li><a href="{{ route('declaracion-privacidad') }}">Declaración de privacidad</a></li>
                        <li><a href="{{ route('proceso-evaluacion') }}">Proceso de evaluación</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer Institucional -->
    <footer class="institutional-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-info">
                    <img src="{{ asset('images/edificio-tecnm.jpg') }}" alt="Instituto Tecnológico de Oaxaca" class="footer-image">
                    
                    <div class="contact-info">
                        <h3>Instituto Tecnológico de Oaxaca</h3>
                        <p>Avenida Ing. Víctor Bravo Ahuja No. 125</p>
                        <p>Esquina Calzada Tecnológico, C.P. 68030</p>
                        <p>Tel: (951) 501 50 16</p>
                        <p><a href="mailto:direccion@itoaxaca.edu.mx">direccion@itoaxaca.edu.mx</a></p>
                    </div>
                </div>
                
                <div class="footer-map">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3814.5872837261676!2d-96.72667168509448!3d17.058449488116836!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85c722850a6f5c15%3A0x8e94f5e0f76e7e93!2sInstituto%20Tecnol%C3%B3gico%20de%20Oaxaca!5e0!3m2!1ses!2smx!4v1640000000000!5m2!1ses!2smx" 
                        width="100%" 
                        height="250" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
