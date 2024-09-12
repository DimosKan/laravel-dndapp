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
    
        return $encryptedValue;
    }
    
    public static function decipher($value, $return_value = false)
    {
        $key = config('services.ssl.password');
        $iv = config('services.ssl.iv');
        $cipher = 'AES-128-CBC';
    
        $result = openssl_decrypt($value, $cipher, $key, 0, $iv);
        info('result: ' . $result);
        if ($result === false && $return_value) {
            return $value;
        }
    

        return $result;
    }
    
}