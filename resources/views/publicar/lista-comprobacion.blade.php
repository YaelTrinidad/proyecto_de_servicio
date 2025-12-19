@extends('layouts.app')

@section('title', 'Lista de Comprobación - INGÉNESIS')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>✓ Lista de Comprobación</h1>
    </div>
</div>

<section class="container">
    <div class="content-section">
        <h2>Antes de Enviar su Manuscrito</h2>
        <p>Verifique que su manuscrito cumpla con todos los siguientes requisitos:</p>
        
        <div style="background: #f8f9fa; padding: 30px; border-radius: 8px; margin: 20px 0;">
            <h3>✓ Checklist Completo</h3>
            <ul style="list-style: none; padding: 0;">
                <li>☐ El manuscrito es original e inédito</li>
                <li>☐ Todos los autores han aprobado el manuscrito</li>
                <li>☐ El formato cumple con las normas editoriales</li>
                <li>☐ Las referencias están completas y correctas</li>
                <li>☐ Se incluye carta de originalidad firmada</li>
                <li>☐ Se declara cualquier conflicto de intereses</li>
            </ul>
        </div>
    </div>
</section>
@endsection
