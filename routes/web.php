<?php

use App\Mail\MensajePruebas;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', function () {
    $correoDestino = 'silvaed72@gmail.com'; // Cambia por el correo que recibirá la prueba

    $plantillaHtml = '    <p>Estimado/a <strong>:usuario</strong>,</p>

    <p>Le informamos que su operación se ha procesado correctamente bajo los parámetros de seguridad establecidos.</p>

    <hr style="border: 0; border-top: 1px solid #ccc; margin: 20px 0;" />

    <div style="background-color: #f3f4f6; padding: 15px; border-radius: 5px;">
        <p style="margin: 5px 0;"><strong>Monto debitado:</strong> bs. :monto</p>
        <p style="margin: 5px 0;"><strong>Referencia:</strong> :referencia</p>
    </div>

    <hr style="border: 0; border-top: 1px solid #ccc; margin: 20px 0;" />

    <p style="text-align: center; font-size: 12px; color: #666;">
        Recuerde que su límite diario para este tipo de operaciones es de bs. :max_diario.
    </p>';

    $reemplazos = [
        ':usuario'    => 'Alejandro Pérez',
        ':monto'      => '2,500.00',
        ':referencia' => 'TRX-987654321',
        ':max_diario' => '10,000.00'
    ];

// 3. Reemplazas las variables (¡Laravel lo hace sin dañar el HTML!)
    $htmlFinal = Str::replace(
        array_keys($reemplazos),
        array_values($reemplazos),
        $plantillaHtml
    );

    // Enviamos el mailable
    Mail::to($correoDestino)->send(new  MensajePruebas($htmlFinal));

    return "Correo enviado con éxito a {$correoDestino}";
});
