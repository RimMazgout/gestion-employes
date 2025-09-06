<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Hash Driver
    |--------------------------------------------------------------------------
    |
    | Ici, vous pouvez spécifier quel driver de hachage utiliser par défaut
    | pour votre application. Laravel prend en charge "bcrypt" et "argon2id".
    |
    */

    'driver' => env('HASH_DRIVER', 'bcrypt'),

    /*
    |--------------------------------------------------------------------------
    | Configuration Bcrypt
    |--------------------------------------------------------------------------
    */

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuration Argon
    |--------------------------------------------------------------------------
    */

    'argon' => [
        'memory'  => env('ARGON_MEMORY', 1024),
        'threads' => env('ARGON_THREADS', 2),
        'time'    => env('ARGON_TIME', 2),
    ],

];
