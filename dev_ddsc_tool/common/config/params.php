<?php
return [

    /**
     * Define these values in params-local.php
     */

    'hashing_key' => '',
    'encryption_key' => '',

    'adminEmail' => '',
    'supportEmail' => '',

    
    'languages' => [
        'de' => 'de',
        'en' => 'en'
      ],
   

    /**
     * These settings can be kept default
     */

    'user.passwordResetTokenExpire' => 3600,

    // Provider info (eg. used in pdf)
    'provider' => [
        'company' => 'Deutsche Datenschutz Consult',
        'street' => 'Stresemannstraße',
        'houseNumber' => '29',
        'zip' => '22769',
        'city' => 'Hamburg',
        'country' => 'Deutschland'
    ],

    // Footer navigation
    'footerNavigation' => [
        'Impressum' => 'https://deutsche-datenschutz-consult.de/impressum.html',
        'Datenschutzerklärung' => 'https://deutsche-datenschutz-consult.de/datenschutzerklaerung.html',
        'AGB' => 'https://deutsche-datenschutz-consult.de/downloads/agb.pdf'
    ]
];
