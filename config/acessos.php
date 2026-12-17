<?php

return [
    'dois_factores_activo' => (bool) env('ACESSOS_2FA_ACTIVO', true),

    // Canal preferencial do segundo factor: "email" (fase actual) ou "sms".
    'dois_factores_canal' => env('ACESSOS_2FA_CANAL', 'email'),

    'dois_factores_validade' => (int) env('ACESSOS_2FA_VALIDADE', 5),
];
