<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mailer usado no 2FA
    |--------------------------------------------------------------------------
    |
    | Apenas o email do código de confirmação usa este mailer. Os restantes
    | emails da aplicação continuam a usar o mailer por omissão.
    |
    */

    'mailer' => env('BREVO_MAILER', 'brevo'),

    'from' => [
        'address' => env('BREVO_FROM_EMAIL', 'juliopedrosoares05@gmail.com'),
        'name' => env('BREVO_FROM_NAME', 'ITPZ'),
    ],

];
