<?php

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/test-email', function () {

    die;
    exit;
    return;

    $to = "francisco.virbes@gmail.com";

    if (empty($to)) {
        return response('Añade ?email=tu@email.com a la URL o configura mail.from.address en .env', 400);
    }

    try {
        Mail::raw(
            'Este es un correo de prueba desde ' . config('app.name') . ' (' . now()->toDateTimeString() . '). Si lo recibes, el envío de correos está funcionando.',
            function ($message) use ($to) {
                $message->to($to)
                    ->subject('Test de correo - ' . config('app.name'));
            }
        );
        return response("Correo de prueba enviado a: {$to}");
    } catch (\Throwable $e) {
        return response('Error al enviar: ' . $e->getMessage(), 500);
    }
});
