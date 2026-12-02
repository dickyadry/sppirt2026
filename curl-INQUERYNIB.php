<?php
// The data
$kode_unit = '016';
$username = 'sppirt';
$password = 'tikbp0m2021';
$date = date('Ymd');

$postData = '{"INQUERYNIB":{"nib":"9120000252863"}}';
//Prod
$url = 'https://gatewayoss.pom.go.id/gateway-bpom/services/inqueryNIB';
//Dev
//$url = 'https://gatewayoss.pom.go.id/dev-bpom/services/inqueryNIB';
//Lokal
//$url = 'http://localhost/gateway-oss/services/inqueryNIB';
$ch = curl_init($url);
$header = array(
        'Content-Type: application/json',
		'Unit:'.$kode_unit,
		'Token:'.sha1($username.$password.$date)
    );
curl_setopt_array($ch, array(
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_RETURNTRANSFER => TRUE,
	CURLOPT_FOLLOWLOCATION => TRUE,
	CURLOPT_POST=> 1,
	CURLOPT_BUFFERSIZE => 10,
	CURLOPT_SSL_VERIFYPEER => 0,
    CURLOPT_HTTPHEADER => $header,
    CURLOPT_POSTFIELDS => $postData
));

// Send the request
$response = curl_exec($ch);

// Check for errors
if($response === FALSE){
    die(curl_error($ch));
}
curl_close ( $ch );

// Print the date from the response
echo '<pre>';
print_r($url);
echo '</pre>';
echo '<pre>';
print_r($header);
echo '</pre>';
$decode = json_decode($response);
echo '<pre>';
echo $decode->respon->keterangan;
echo '</pre>';
echo '<pre>';
print_r($response);
echo '</pre>';
?>

