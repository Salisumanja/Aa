<?php

$url = "https://vapi.verifyme.ng/v1/verifications/identities/bvn/10000000001";

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$headers = array(
   "Accept: application/json",
   "Content-Type: application/json",
   "Authorization: Bearer <enter bearer>",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

$data = <<<DATA
 {
  
  
  "lastname": "doe"
}
DATA;



curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$resp = curl_exec($curl);
curl_close($curl);

$ta= array($resp);
$ya=implode(" ",$ta);

$arr= json_decode($ya, true);


$a1=$arr['data']['phone'][0];
$a2=$arr['data']['phone'][1];
$a3=$arr['data']['phone'][2];
$a4=$arr['data']['phone'][3];
$a5=$arr['data']['phone'][4];
$a6=$arr['data']['phone'][5];
$a7=$arr['data']['phone'][6];
$a8=$arr['data']['phone'][7];
$a9=$arr['data']['phone'][8];
$a10=$arr['data']['phone'][9];
$a11=$arr['data']['phone'][10];

$phonex=$a1.$a2.$a3.$a4.$a5.$a6.$a7.$a8.$a9.$a10.$a11;

// For Help with customisation and installation, contact 08132722283

?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
	<p>Phone Number is: <?php echo $phonex ?> </p>
</body>
</html>