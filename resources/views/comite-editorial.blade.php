@extends('layouts.app')

@section('title', 'Comité Editorial - INGÉNESIS')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>👥 Comité Editorial</h1>
        <p style="font-size: 1.2em; margin-top: 10px;">Investigadores de reconocido prestigio en sus respectivas áreas</p>
    </div>
</div>

<section class="container">
    <!-- Editora en Jefe -->
    <div class="content-section" style="background: linear-gradient(135deg, #C85A1F 0%, #D86825 100%); color: white;">
        <h2 style="color: white; border-bottom-color: white;">👑 EDITORA EN JEFE</h2>
        <div class="committee-member" style="background: white; color: #333;">
            <div class="member-name" style="font-size: 1.5em;">Dra. Alma Dolores Pérez Santiago</div>
            <p style="margin-top: 10px; line-height: 1.8;">
                La Editora en Jefe coordina el funcionamiento de la revista de manera que cumple 
                con la visión, misión y objetivos con los que está comprometida.
            </p>
        </div>
    </div>
    
    <!-- Editores de Área -->
    <div class="content-section">
        <h2>📐 EDITORES DE ÁREA</h2>
        <p class="mb-20" style="color: #666;">
            Estará formado por investigadores destacados nacionales e internacionales en el campo 
            de las ciencias en ingeniería, ciencias químicas y ciencias sociales.
        </p>
        
        <div class="committee-section">
            <div class="committee-member">
                <div class="member-name">Dr. Iván Antonio García Montalvo</div>
                <div class="member-role">Editor de Bioquímica y Ciencias de la Salud</div>
            </div>
            
            <div class="committee-member">
                <div class="member-name">Dr. Aldo Eleazar Pérez Ramos</div>
                <div class="member-role">Editor en Ingeniería y Tecnología Aplicada</div>
            </div>
            
            <div class="committee-member">
                <div class="member-name">Dra. Maricela Castillo Leal</div>
                <div class="member-role">Editora de Ciencias Sociales y Humanas</div>
            </div>
        </div>
    </div>
    
    <!-- Editores Asociados -->
    <div class="content-section" style="background: #f8f9fa;">
        <h2>🔬 EDITORES ASOCIADOS</h2>
        
        <h3 style="color: #C85A1F; margin-top: 30px;">Bioquímica y Ciencias de la Salud</h3>
        <div class="committee-section">
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dr. Carlos Mauricio Lastre Domínguez</div>
            </div>
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dr. Gabriel Alejandro Galaviz Mosqueda</div>
            </div>
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dr. Irwin Allen Díaz Díaz</div>
            </div>
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dra. Norma Leticia Gutiérrez Ortega</div>
            </div>
        </div>
        
        <h3 style="color: #C85A1F; margin-top: 40px;">Ingeniería y Tecnología Aplicada</h3>
        <div class="committee-section">
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dr. José Luis Hernández Pérez</div>
            </div>
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dr. Ricardo Morales González</div>
            </div>
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dr. Fernando Castro Jiménez</div>
            </div>
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dra. Patricia Ramírez Torres</div>
            </div>
        </div>
        
        <h3 style="color: #C85A1F; margin-top: 40px;">Ciencias Sociales y Humanas</h3>
        <div class="committee-section">
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dr. Miguel Ángel Sánchez López</div>
            </div>
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dra. Elena Martínez Cruz</div>
            </div>
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dr. Arturo Gómez Ramírez</div>
            </div>
            <div class="committee-member" style="background: white;">
                <div class="member-name">Dra. Claudia Velasco Hernández</div>
            </div>
        </div>
    </div>
    
    <!-- Evaluadores -->
    <div class="content-section">
        <h2>⚖️ EVALUADORES INTERNOS</h2>
        <p class="mb-20" style="color: #666;">
            Los evaluadores internos son investigadores del Instituto Tecnológico de Oaxaca 
            especializados en las diferentes áreas de conocimiento.
        </p>
        
        <div style="background: #f8f9fa; padding: 30px; border-radius: 8px; border-left: 4px solid #C85A1F;">
            <p style="line-height: 1.8; color: #666;">
                Los evaluadores internos participan en el proceso de revisión por pares, 
                evaluando la calidad, originalidad y pertinencia de los manuscritos sometidos 
                a la revista INGÉNESIS.
            </p>
        </div>
    </div>
    
    <div class="content-section" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white;">
        <h2 style="color: white; border-bottom-color: white;">🌍 EVALUADORES EXTERNOS</h2>
        <p class="mb-20">
            Los evaluadores externos son investigadores de instituciones nacionales e 
            internacionales que colaboran en el proceso de revisión por pares.
        </p>
        
        <div style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 8px; border-left: 4px solid white;">
            <p style="line-height: 1.8;">
                La participación de evaluadores externos garantiza la imparcialidad y calidad 
                en el proceso de revisión, aportando perspectivas diversas y especializadas 
                en las diferentes áreas de conocimiento publicadas en INGÉNESIS.
            </p>
        </div>
    </div>
    
    <!-- Información del Consejo -->
    <div class="content-section">
        <h2>📋 DEL CONSEJO EDITORIAL</h2>
        
        <div style="background: #f8f9fa; padding: 30px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="color: #C85A1F;">Objetivo</h3>
            <p style="line-height: 1.8; color: #666;">
                Vigilar el funcionamiento de la revista de manera que cumpla con la visión, 
                misión y objetivos con los que está comprometida.
            </p>
        </div>
        
        <div style="background: #f8f9fa; padding: 30px; border-radius: 8px;">
            <h3 style="color: #C85A1F; margin-bottom: 15px;">Atribuciones</h3>
            <ul style="margin-left: 20px; line-height: 2;">
                <li>Formular recomendaciones de la política editorial.</li>
                <li>Evaluar anualmente los resultados o avances a solicitud del editor y entregar un informe.</li>
                <li>Colaborar en las labores del editor cuando lo solicite con una primera lectura de 
                    manuscritos correspondientes a su área de conocimiento, juzgar su pertinencia para la 
                    revista y, en su caso, sugerir árbitros.</li>
                <li>Proponer iniciativas que permitan mejorar la calidad de la revista.</li>
                <li>Analizar colaboraciones y convenios con otros organismos de investigación o de servicios.</li>
                <li>Para el cumplimiento de sus funciones, el comité editorial se comunicará por correo 
                    electrónico y, en caso necesario, participará en videoconferencias.</li>
            </ul>
        </div>
    </div>
    
    <!-- Call to Action -->
    <div class="cta-section" style="margin: 60px 0; border-radius: 12px;">
        <h2>¿Interesado en participar como revisor?</h2>
        <p style="font-size: 1.2em; margin-bottom: 30px;">
            Contáctanos para más información sobre cómo formar parte del comité de revisores
        </p>
        <a href="{{ route('contacto') }}" class="btn-primary">Contactar</a>
    </div>
</section>
@endsection
