<?php

namespace App\Core;

class Encryption
{
    private static $keyPath = __DIR__ . '/../../storage/secret.key';
    private static $cipher = 'AES-256-CBC';

    private static function getKey()
    {
        if (!file_exists(self::$keyPath)) {
            self::generateKey();
        }
        return file_get_contents(self::$keyPath);
    }

    public static function generateKey()
    {
        $key = random_bytes(32);
        $dir = dirname(self::$keyPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0700, true);
        }
        file_put_contents(self::$keyPath, $key);
        chmod(self::$keyPath, 0600);
        return true;
    }

    public static function encrypt($data)
    {
        if (empty($data)) {
            return '';
        }

        $key = self::getKey();
        $iv = random_bytes(openssl_cipher_iv_length(self::$cipher));
        $encrypted = openssl_encrypt($data, self::$cipher, $key, 0, $iv);
        
        // Combine IV and encrypted data, then base64 encode
        return base64_encode($iv . $encrypted);
    }

    public static function decrypt($data)
    {
        if (empty($data)) {
            return '';
        }

        $key = self::getKey();
        $data = base64_decode($data);
        
        $ivLength = openssl_cipher_iv_length(self::$cipher);
        $iv = substr($data, 0, $ivLength);
        $encrypted = substr($data, $ivLength);
        
        return openssl_decrypt($encrypted, self::$cipher, $key, 0, $iv);
    }
}

