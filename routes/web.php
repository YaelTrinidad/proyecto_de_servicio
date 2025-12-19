<?php

use Illuminate\Support\Facades\Route;

// Página Principal
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// Publicaciones
Route::get('/publicaciones', function () {
    return view('publicaciones');
})->name('publicaciones');

// Comité Editorial
Route::get('/comite-editorial', function () {
    return view('comite-editorial');
})->name('comite-editorial');

// Políticas
Route::get('/politicas', function () {
    return view('politicas');
})->name('politicas');

// Rutas del menú "Publicar"
Route::prefix('publicar')->group(function () {
    Route::get('/normas-editoriales', function () {
        return view('publicar.normas-editoriales');
    })->name('normas-editoriales');
    
    Route::get('/tipos-contribuciones', function () {
        return view('publicar.tipos-contribuciones');
    })->name('tipos-contribuciones');
    
    Route::get('/preparacion-manuscritos', function () {
        return view('publicar.preparacion-manuscritos');
    })->name('preparacion-manuscritos');
    
    Route::get('/carta-originalidad', function () {
        return view('publicar.carta-originalidad');
    })->name('carta-originalidad');
    
    Route::get('/lista-comprobacion', function () {
        return view('publicar.lista-comprobacion');
    })->name('lista-comprobacion');
    
    Route::get('/generador-citas', function () {
        return view('publicar.generador-citas');
    })->name('generador-citas');
});

// Rutas del menú "Acerca de INGÉNESIS"
Route::prefix('acerca')->group(function () {
    Route::get('/sobre-revista', function () {
        return view('acerca.sobre-revista');
    })->name('sobre-revista');
    
    Route::get('/descripcion', function () {
        return view('acerca.descripcion');
    })->name('descripcion');
    
    Route::get('/convocatorias', function () {
        return view('acerca.convocatorias');
    })->name('convocatorias');
    
    Route::get('/indexaciones', function () {
        return view('acerca.indexaciones');
    })->name('indexaciones');
    
    Route::get('/contacto', function () {
        return view('acerca.contacto');
    })->name('contacto');
    
    Route::get('/protocolo-oai', function () {
        return view('acerca.protocolo-oai');
    })->name('protocolo-oai');
    
    Route::get('/frecuencia', function () {
        return view('acerca.frecuencia');
    })->name('frecuencia');
    
    Route::get('/enfoque-alcance', function () {
        return view('acerca.enfoque-alcance');
    })->name('enfoque-alcance');
    
    Route::get('/derechos-autor', function () {
        return view('acerca.derechos-autor');
    })->name('derechos-autor');
    
    Route::get('/declaracion-privacidad', function () {
        return view('acerca.declaracion-privacidad');
    })->name('declaracion-privacidad');
    
    Route::get('/proceso-evaluacion', function () {
        return view('acerca.proceso-evaluacion');
    })->name('proceso-evaluacion');
});
