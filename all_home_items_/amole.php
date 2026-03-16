<?php

class Log
{
    public static function debug($str)
    {
        print "DEBUG: " . $str . "\n";
    }

    public static function info($str)
    {
        print "INFO: " . $str . "\n";
    }

    public static function error($str)
    {
        print "ERROR: " . $str . "\n";
    }
}

function Curl($url, $post_data, &$http_status, &$header = null)
{
    $ch = curl_init();
    // user credencial
    //curl_setopt($ch, CURLOPT_USERPWD, "44133736:R4P3JCYDOW");
    //curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_URL, $url);

    // post_data
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);

    if (!is_null($header)) {
        curl_setopt($ch, CURLOPT_HEADER, true);
    }

    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'HDR_Signature: rc6T6HRdzNpBOPa0V7L-qMyCvLViHDLH_sY6SR74CYLP7LTz9eqUq6JK4iGxxCuAa4X1aNOlYjCC9xfRV-TmQqn7EvarM',
            'HDR_IPAddress: 192.156.96.45',
            'HDR_UserName: dailymart',
            'HDR_Password: n5d5kNPb',
            'Content-Type: application/x-www-form-urlencoded'
        )
    );

    curl_setopt($ch, CURLOPT_VERBOSE, true);

    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);

    $body = null;
    // error
    if (!$response) {
        $body = curl_error($ch);
        // HostNotFound, No route to Host, etc  Network related error
        $http_status = -1;
    } else {
        //parsing http status code
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (!is_null($header)) {
            $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);

            $header = substr($response, 0, $header_size);
            $body = substr($response, $header_size);
        } else {
            $body = $response;
        }
    }

    curl_close($ch);

    return $body;
}
