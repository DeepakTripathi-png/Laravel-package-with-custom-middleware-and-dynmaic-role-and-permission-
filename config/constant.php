<?php 

return [
    'project' => [
        'name' => 'SERO FOOD INDUSTRIES',
        'phone' => '1234567890',
        'email' => 'support@meigma.ai',
        'site' => 'www.meigma.ai',
        'user' => [
            'admin' => 'Admin',
            'user' => 'User',
        ]
    ],

    'otp_expires_in' => 5,
    'forgot_password_cookie_expires_in' => 10,
    'login_cookie_expires_in' => 120,

    'send_otp' => [ 'register', 'forgot_password'],
];