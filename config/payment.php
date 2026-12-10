<?php
return [
    'gateways' => [
        'stripe' => [
            'enabled' => false,
            'test_mode' => true,
            'public_key' => '',
            'secret_key' => '',
        ],
        'manual_bank' => [
            'enabled' => true,
            'instructions' => 'Transfer funds to our official bank account and upload receipt reference.',
        ],
        'crypto' => [
            'enabled' => true,
            'wallet_address' => '0xNexusGamingPlatformUSDTWalletAddress123456789',
        ]
    ],
    'min_deposit' => 10.00,
    'max_deposit' => 10000.00,
    'min_withdrawal' => 20.00,
    'max_withdrawal' => 5000.00,
];
