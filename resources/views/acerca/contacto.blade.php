@extends('layouts.app')

@section('title', 'Contacto - INGÉNESIS')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>📧 Contacto</h1>
    </div>
</div>

<section class="container">
    <div class="content-section">
        <h2>¿Tienes alguna pregunta?</h2>
        <p>
            Estamos aquí para ayudarte. Contáctanos por cualquiera de los siguientes medios:
        </p>
        
        <div style="background: #f8f9fa; padding: 30px; border-radius: 8px; margin: 20px 0;">
            <h3>Información de Contacto</h3>
            <p><strong>📧 Email:</strong> revista.ingenesis@oaxaca.tecnm.mx</p>
            <p><strong>📞 Teléfono:</strong> (951) 501 50 16 ext. 112</p>
            <p><strong>📍 Dirección:</strong></p>
            <p>División de Estudios de Posgrado e Investigación<br>
            Instituto Tecnológico de Oaxaca<br>
            Av. Ing. Víctor Bravo Ahuja No. 125<br>
            Col. Santa María Oaxaca, CP. 68030<br>
            Oaxaca de Juárez, Oaxaca, México</p>
        </div>
        
        <div class="content-section" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white;">
            <h2 style="color: white; border-bottom-color: white;">Horario de Atención</h2>
            <p>Lunes a Viernes: 9:00 AM - 5:00 PM</p>
        </div>
    </div>
</section>
@endsection
