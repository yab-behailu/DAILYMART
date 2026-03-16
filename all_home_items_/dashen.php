<?php
//Payment
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://uat.api.myamole.com:10082/amole/pay',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => 'BODY_CardNumber=0911993445&BODY_ExpirationDate=&BODY_PIN=9999&BODY_PaymentAction=01&BODY_AmountX=12345&BODY_AmoleMerchantID=DAILYMART&BODY_OrderDescription=&BODY_SourceTransID=1234564&BODY_VendorAccount=&BODY_AdditionalInfo1=&BODY_AdditionalInfo2=&BODY_AdditionalInfo3=&BODY_AdditionalInfo4=&BODY_AdditionalInfo5=',
  CURLOPT_HTTPHEADER => array(
    'HDR_Signature: Mh-invFr6G9zZsI0Vr4URTxlvLdoG7EqfmRX8ArWH1XV1wW5MG7dLa71ltG63mRkpMT0bQB47nJeNu1O-njnIF1hyH7f',
    'HDR_IPAddress: 192.156.96.42',
    'HDR_UserName: dailytest',
    'HDR_Password: test',
    'Content-Type: application/x-www-form-urlencoded'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;

//OTP
<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://uat.api.myamole.com:10082/amole/pay',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => 'BODY_CardNumber=0911993445&BODY_ExpirationDate=&BODY_PIN=&BODY_PaymentAction=09&BODY_AmountX=&BODY_AmoleMerchantID=DAILYMART&BODY_OrderDescription=&BODY_SourceTransID=1234562&BODY_VendorAccount=&BODY_AdditionalInfo1=&BODY_AdditionalInfo2=&BODY_AdditionalInfo3=&BODY_AdditionalInfo4=&BODY_AdditionalInfo5=',
  CURLOPT_HTTPHEADER => array(
    'HDR_Signature: Mh-invFr6G9zZsI0Vr4URTxlvLdoG7EqfmRX8ArWH1XV1wW5MG7dLa71ltG63mRkpMT0bQB47nJeNu1O-njnIF1hyH7f',
    'HDR_IPAddress: 192.156.96.42',
    'HDR_UserName: dailytest',
    'HDR_Password: test',
    'Content-Type: application/x-www-form-urlencoded'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;
