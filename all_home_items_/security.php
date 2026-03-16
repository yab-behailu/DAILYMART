<?php

define ('HMAC_SHA256', 'sha256');
define ('SECRET_KEY', '005fa43639ed4b868c9ca5638c392605842a77264a3740c5bc815e6c3abf35387d1650b3362e46929cbb14b645bc2d02b9cc25b057e74658891671ae9f502d37e96f077fe68b4b98b6f13f77c3885669e1078b62392d4be189551b7a2512a97a916620acb02c4a448acd8074038e54d3b2da782fd90b4e9b927ca9c5412a1475');

// define ('SECRET_KEY', '9d60c08c967f4ec6831f424cce24e4f528780d3461894b9a9a3b1fe7e85bbdc4f0e4debc0f4f4f75a8c9b1959a0eb513ea8dc566edd14279bcfa9e0243bcaa7f961cf2220495442db786516d4591fbb5c798351b7b514f848d503307274c9827d260b2f0ec004c64936f87b309da683adfb175b262104a10a4f88dcfbc82cebc');
// define ('SECRET_KEY', 'c2341a90dab34eedb643c90e45c3a71350fb07980d2a48a09d40a9c14020c9373c0d81f198db45bc850a8f09dd128f58556103b4ae3e4cae919d54906b4c6b46468c0d41ce8f4c8a83f33196c8fbc031a08d52afbf524f1689e786a2207741716910c22bc1564e05809dc24d37f08ec65e3c2430401d42579f162ee8318ccd3a');

function sign ($params) {
  return signData(buildDataToSign($params), SECRET_KEY);
}

function signData($data, $secretKey) {
    return base64_encode(hash_hmac('sha256', $data, $secretKey, true));
}

function buildDataToSign($params) {
        $signedFieldNames = explode(",",$params["signed_field_names"]);
        foreach ($signedFieldNames as $field) {
           $dataToSign[] = $field . "=" . $params[$field];
        }
        return commaSeparate($dataToSign);
}

function commaSeparate ($dataToSign) {
    return implode(",",$dataToSign);
}

?>
