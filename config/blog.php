<?php

return [

    /*
    |--------------------------------------------------------------------------
    | The edition of the Cipi Blog
    |--------------------------------------------------------------------------
    |
    | The same blog exists on eight stacks. These lines say which one this is:
    | the footer of every page and the Runtime card of the admin show them.
    |
    */

    'stack' => [
        'name' => 'Laravel PHP',
        'tagline' => 'This edition is Laravel on PHP-FPM, deployed by Cipi with zero-downtime releases: a new release is built next to the live one and switched in one step.',
        'repository' => 'https://github.com/cipi-sh/laravel-php',
        'benchmark' => false,
    ],

];
