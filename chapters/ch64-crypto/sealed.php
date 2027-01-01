<?php

declare(strict_types=1);

// Made once, on the computer of the HR department. The secret part stays there.
$pair = sodium_crypto_box_keypair();
$public = sodium_crypto_box_publickey($pair);

// On the web server, which knows only $public
$sealed = sodium_crypto_box_seal('I would like to apply. My salary wish is ...', $public);
echo strlen($sealed), " bytes stored\n";

// In the HR department
echo sodium_crypto_box_seal_open($sealed, $pair), "\n";

// Signing: the secret key signs, and everybody can check with the public one
$sign = sodium_crypto_sign_keypair();
$release = 'shop-2.4.0.zip with the fingerprint 9f2c...';
$signature = sodium_crypto_sign_detached($release, sodium_crypto_sign_secretkey($sign));
var_dump(sodium_crypto_sign_verify_detached($signature, $release, sodium_crypto_sign_publickey($sign)));
var_dump(sodium_crypto_sign_verify_detached($signature, $release . '!', sodium_crypto_sign_publickey($sign)));
