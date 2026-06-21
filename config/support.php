<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Support WhatsApp Number
    |--------------------------------------------------------------------------
    |
    | International format without + or spaces (e.g. 966501234567).
    | Used for the registration pending page contact button.
    |
    */

    'whatsapp' => preg_replace('/\D+/', '', env('SUPPORT_WHATSAPP', '966500000000')),

    'whatsapp_display' => env('SUPPORT_WHATSAPP_DISPLAY', env('SUPPORT_WHATSAPP', '+966 50 000 0000')),

];
