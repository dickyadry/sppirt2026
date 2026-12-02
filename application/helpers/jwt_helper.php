<?php
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Validation\Constraint\IssuedBy;
use Lcobucci\JWT\Validation\Constraint\PermittedFor;
use Lcobucci\JWT\Validation\Constraint\LooseValidAt;
use Lcobucci\Clock\SystemClock;

if (!function_exists('validate_jwt')) {
    function validate_jwt($token)
    {
        $secret = "sdjfosdn"; // harus sama persis dengan yang di Node.js
        $config = Configuration::forSymmetricSigner(new Sha256(), InMemory::plainText($secret));

        try {
            $parsedToken = $config->parser()->parse($token);
            assert($parsedToken instanceof \Lcobucci\JWT\UnencryptedToken);

            // Tambahkan constraint yang sesuai dengan Node.js claim
            $constraints = [
                new IssuedBy('AzzssDev'),
                new PermittedFor('humanss'),
                new LooseValidAt(SystemClock::fromUTC()),
            ];

            $config->validator()->assert($parsedToken, ...$constraints);

            // return payload (claims)
            return $parsedToken->claims()->all();
        } catch (\Exception $e) {
            return ['error' => 'Invalid or expired token', 'message' => $e->getMessage()];
        }
    }
}