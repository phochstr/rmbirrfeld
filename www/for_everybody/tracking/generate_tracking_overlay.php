<?php


$clientId = '3458_U7TNZGihcv4RchoGLSDfbIHIL73q4UQEcjHKHI93';
$clientSecret = 'k7w1iMP3pA46JbLVZbtli5NBVag9.VL.4t8x1aBSPxFBw.vBsDjH8earwZZMFPbL';
$nonce = rtrim(base64_encode(openssl_random_pseudo_bytes(rand(12,30))), '=');
$date = gmdate('Y-m-d\TH:i:s\Z');
$signature = base64_encode(hash_hmac('sha256', $nonce . $date . $clientId , $clientSecret, true));
$authheader = 'Authorization: http://api.soaringspot.com/v1/hmac/v1 ClientID="' . $clientId . '", Signature="' . $signature . '", Nonce="' . $nonce . '", Created="' . $date . '"';

print_r($authheader);


?>
