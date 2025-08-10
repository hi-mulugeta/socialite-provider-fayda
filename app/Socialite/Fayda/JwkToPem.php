<?php

namespace App\Socialite\Fayda;

/**
 * Converts a JSON Web Key (JWK) to a PEM format
 * This is needed if you want to verify Fayda JWTs locally.
 */
class JwkToPem
{
    public static function convert(array $jwk)
    {
        $modulus = self::base64UrlDecode($jwk['n']);
        $exponent = self::base64UrlDecode($jwk['e']);

        $components = [
            'modulus' => pack('Ca*a*', 0x02, self::encodeLength(strlen($modulus)), $modulus),
            'exponent' => pack('Ca*a*', 0x02, self::encodeLength(strlen($exponent)), $exponent),
        ];

        $rsaPublicKey = pack(
            'Ca*a*a*',
            0x30,
            self::encodeLength(strlen($components['modulus'] . $components['exponent'])),
            $components['modulus'],
            $components['exponent']
        );

        return "-----BEGIN PUBLIC KEY-----\n" .
            chunk_split(base64_encode($rsaPublicKey), 64, "\n") .
            "-----END PUBLIC KEY-----\n";
    }

    private static function base64UrlDecode($data)
    {
        return base64_decode(strtr($data, '-_', '+/'));
    }

    private static function encodeLength($length)
    {
        if ($length <= 0x7F) return chr($length);
        $temp = ltrim(pack('N', $length), chr(0));
        return chr(0x80 | strlen($temp)) . $temp;
    }
}
