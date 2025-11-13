<?php


if (defined("\x41\x42\x53\120\101\124\110")) {
    goto Np5;
}
exit;
Np5:
spl_autoload_register("\155\x6f\x5f\157\x61\165\164\x68\x5f\143\154\151\145\x6e\x74\137\154\151\143\x65\156\163\145\137\x63\154\x61\163\x73\145\163\x5f\141\x75\164\157\x6c\157\x61\x64\145\x72");
function mo_oauth_client_license_classes_autoloader($Cr)
{
    $ew0 = "\x4d\x6f\x4f\x61\x75\x74\150\x43\154\x69\145\x6e\x74\134\x4c\x69\143\145\x6e\163\145\114\x69\x62\x72\141\x72\171";
    if (!(strpos($Cr, $ew0) !== 0)) {
        goto iva;
    }
    return;
    iva:
    $nYl = __DIR__ . DIRECTORY_SEPARATOR . "\x73\162\143";
    $xg1 = strtolower(str_replace("\134", DIRECTORY_SEPARATOR, substr($Cr, strlen($ew0))));
    $b3e = strrchr($xg1, DIRECTORY_SEPARATOR);
    $osM = "\143\x6c\x61\163\x73\55" . str_replace("\x5f", "\x2d", str_replace(DIRECTORY_SEPARATOR, '', $b3e)) . "\x2e\160\150\160";
    $OZe = str_replace($b3e, DIRECTORY_SEPARATOR . $osM, $xg1);
    $cQn = $nYl . $OZe;
    if (!file_exists($cQn)) {
        goto b7p;
    }
    require_once $cQn;
    b7p:
}
