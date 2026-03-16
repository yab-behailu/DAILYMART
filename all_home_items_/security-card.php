<?php

define ('HMAC_SHA256', 'sha256');
define ('SECRET_KEY', 'e9d170e5e22c4082b64af0c0dc88ff4c67f5819f55c14c61a5a47cfc1153087f27571adf32ff4003ae0342c5bb978264c02ccfae68474ca5a77d4758c0352ef777e3234f3a6e42b087c216e0df86e864318839ae2ce54febb1a74e54e4f3fc39dbee1b357f014971abb6f41cdd8df24fc72d84f8f62641b78d03c3e473053de8');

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
