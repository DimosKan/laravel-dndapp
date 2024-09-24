<?php

namespace App\Helpers;

class Helper
{

    public static function cipher($value)
    {
        $key = config('services.ssl.password');
        $iv = config('services.ssl.iv'); 
        $cipher = 'AES-128-CBC';

        $encryptedValue = openssl_encrypt($value, $cipher, $key, 0, $iv);
    
        $urlSafeEncryptedValue = str_replace(
            ['+', '/', '='],
            ['-', '_', ''], 
            base64_encode($encryptedValue)
        );
    
        return $urlSafeEncryptedValue;
    }
    
    public static function decipher($value, $return_value = false)
    {
        $key = config('services.ssl.password');
        $iv = config('services.ssl.iv');
        $cipher = 'AES-128-CBC';
    
        $regularBase64Value = str_replace(
            ['-', '_'], 
            ['+', '/'], 
            $value
        );
    
        $paddedValue = str_pad($regularBase64Value, strlen($regularBase64Value) % 4, '=', STR_PAD_RIGHT);
    
        $result = openssl_decrypt(base64_decode($paddedValue), $cipher, $key, 0, $iv);
    
        if ($result === false && $return_value) {
            return $value;
        }
    
        return $result;
    }
    
    
}