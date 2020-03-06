<?php
//require_once ('inc.php');

$clientID = '1993_GQNxDC0.yFOt8ysg1W.VADo6DVKYLdaQ3hGXLjbX';
$secret = '6h2EYLzSA6JTLlgiU3xC.hNxW6f6x7VVT03IqepXXDuVmY0pIJUHPiVRk4gmiPsU';

$nonce = rtrim(base64_encode(openssl_random_pseudo_bytes(rand(12,30))), '=');
$date = gmdate('Y-m-d\TH:i:s\Z');
$signature = base64_encode(hash_hmac('sha256', $nonce . $date . $clientID , $secret, true));

echo <<<EOT

$clientID<br />
$secret<br />http://api.soaringspot.com/v1/hmac/v1<br />
ClientID: $clientID<br />
Signature: $signature<br />
nonce: $nonce<br />
created: $date";
EOT;

?>
