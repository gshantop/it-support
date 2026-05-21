<?php
    require_once '../vendor/autoload.php';

    $stripeSecret = "YOUR_STRIPE_SECRET_KEY";

    \Stripe\Stripe::setApiKey($stripe_secret_key);
?>