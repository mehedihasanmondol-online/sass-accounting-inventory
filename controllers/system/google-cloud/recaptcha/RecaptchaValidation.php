<?php
/**
 * Created by PhpStorm.
 * User: mhnoy
 * Date: 4/30/2023
 * Time: 7:15 AM
 */

class RecaptchaValidation
{
    function check_validity(){
        $response = $_POST['g-recaptcha-response'] ?? '';
        if (!$response){
            throw new Exception("Recaptcha required");
        }

        $recaptcha_secret = '6LdM08slAAAAALHm2XtyGdd20bQ8pk4t9l3cqkQs';

        $remoteip = $_SERVER['REMOTE_ADDR'];

        $api_url = 'https://www.google.com/recaptcha/api/siteverify';
        $api_params = [
            'secret' => $recaptcha_secret,
            'response' => $response,
            'remoteip' => $remoteip
        ];

        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($api_params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response);

        return $result->success;

    }
}