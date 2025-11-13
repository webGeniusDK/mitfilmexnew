<?php


namespace MoOauthClient\LicenseLibrary\Classes;

if (defined("\x41\x42\123\x50\x41\124\x48")) {
    goto OmC;
}
exit;
OmC:
class Mo_AESEncryption
{
    public static function encrypt_data($iB, $Rf)
    {
        $Rf = openssl_digest($Rf, "\163\150\x61\62\65\x36");
        $njU = "\141\x65\x73\x2d\61\62\70\55\145\x63\142";
        $fHl = openssl_encrypt($iB, $njU, $Rf, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING);
        return base64_encode($fHl);
    }
    public static function decrypt_data($iB, $Rf)
    {
        $C03 = base64_decode($iB);
        $Rf = openssl_digest($Rf, "\163\x68\x61\x32\65\x36");
        $njU = "\x41\105\123\x2d\x31\x32\x38\55\x45\x43\102";
        $UAq = openssl_cipher_iv_length($njU);
        $JN = substr($C03, 0, $UAq);
        $iB = substr($C03, $UAq);
        $ug1 = openssl_decrypt($iB, $njU, $Rf, OPENSSL_RAW_DATA || OPENSSL_ZERO_PADDING, $JN);
        return $ug1;
    }
}
