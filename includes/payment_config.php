<?php
// includes/payment_config.php

// Taux fixe de conversion XOF (FCFA) -> USD pour la soutenance/présentation.
// Exemple : 600 XOF = 1 USD. Adapte selon ton choix.
return [
    'xof_to_usd' => 600, // 600 XOF = 1 USD
    'currency_display' => 'XOF', // devise d'affichage
    'currency_charge' => 'USD',  // devise utilisée pour Stripe/PayPal
    // Stripe (test)
    'stripe' => [
        'secret_key' => 'sk_test_XXXXXXXXXXXXXXXXXXXXXXXX',
        'publishable_key' => 'pk_test_XXXXXXXXXXXXXXXXXXXXXXXX',
    ],
    // PayPal (sandbox)
    'paypal' => [
        'client_id' => 'YOUR_PAYPAL_SANDBOX_CLIENT_ID',
        'secret' => 'YOUR_PAYPAL_SANDBOX_SECRET',
    ],
];
