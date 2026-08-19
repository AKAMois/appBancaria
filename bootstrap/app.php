<?php

// Importem la classe principal de Laravel que configura tota l'aplicació
use Illuminate\Foundation\Application;
// Classe per configurar com gestiona Laravel els errors i excepcions
use Illuminate\Foundation\Configuration\Exceptions;
// Classe per configurar els middlewares de l'aplicació
use Illuminate\Foundation\Configuration\Middleware;

// Application::configure() crea i configura l'aplicació Laravel
// dirname(__DIR__) és el camí arrel del projecte (la carpeta on està composer.json)
return Application::configure(basePath: dirname(__DIR__))

    // withRouting() indica a Laravel on estan els fitxers de rutes
    ->withRouting(
        web: __DIR__.'/../routes/web.php',      // Rutes web normals (navegador)
        commands: __DIR__.'/../routes/console.php', // Rutes per a comandes Artisan
        health: '/up',                           // Endpoint per comprovar que l'app funciona
    )

    // withMiddleware() permet registrar i configurar els middlewares
    ->withMiddleware(function (Middleware $middleware): void {
        // alias() permet posar un nom curt a un middleware per usar-lo a les rutes
        // Ara podem escriure ->middleware('isAdmin') en lloc del camí complet
        $middleware->alias([
            'isAdmin' => \App\Http\Middleware\IsAdmin::class,
        ]);
    })

    // withExceptions() permet personalitzar com es gestionen els errors
    ->withExceptions(function (Exceptions $exceptions): void {
        // Buit: usem el comportament per defecte de Laravel
    })->create(); // create() construeix i retorna l'objecte Application
