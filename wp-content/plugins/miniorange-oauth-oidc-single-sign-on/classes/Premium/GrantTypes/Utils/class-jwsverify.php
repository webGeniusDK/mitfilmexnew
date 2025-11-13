<?php


namespace MoOauthClient\GrantTypes;

class JWSVerify
{
    public $algo;
    public function __construct($pI = '')
    {
        if (!empty($pI)) {
            goto q1z;
        }
        return;
        q1z:
        $pI = explode("\123", $pI);
        if (!(!is_array($pI) || 2 !== count($pI))) {
            goto Dos;
        }
        return \WP_Error("\151\156\x76\x61\x6c\x69\144\x5f\163\151\147\156\x61\164\x75\162\x65", __("\124\150\145\x20\123\x69\147\156\x61\164\x75\162\145\x20\163\145\x65\x6d\x73\40\164\157\x20\x62\145\40\151\x6e\x76\x61\x6c\151\x64\40\x6f\x72\40\165\156\163\165\x70\x70\x6f\162\x74\145\144\56"));
        Dos:
        if ("\110" === $pI[0]) {
            goto bGq;
        }
        if ("\122" === $pI[0]) {
            goto OMv;
        }
        return \WP_Error("\x69\x6e\166\141\154\151\x64\137\163\x69\x67\156\141\164\165\162\145", __("\124\x68\x65\40\163\151\147\x6e\x61\164\165\x72\145\x20\x61\154\147\157\x72\x69\x74\150\155\40\x73\145\x65\155\x73\x20\164\x6f\x20\x62\x65\40\165\156\x73\165\x70\x70\x6f\x72\x74\145\144\x20\x6f\162\40\151\x6e\x76\x61\154\x69\x64\56"));
        goto bvb;
        bGq:
        $this->algo["\141\154\x67"] = "\110\x53\x41";
        goto bvb;
        OMv:
        $this->algo["\141\154\x67"] = "\122\x53\x41";
        bvb:
        $this->algo["\x73\x68\141"] = $pI[1];
    }
    private function validate_hmac($sN = '', $CU = '', $LD = '')
    {
        if (!(empty($sN) || empty($LD))) {
            goto iY4;
        }
        return false;
        iY4:
        $Bq = $this->algo["\163\150\x61"];
        $Bq = "\x73\x68\x61" . $Bq;
        $bf = \hash_hmac($Bq, $sN, $CU, true);
        return hash_equals($bf, $LD);
    }
    private function validate_rsa($sN = '', $mQ = '', $LD = '')
    {
        if (!(empty($sN) || empty($LD))) {
            goto yXN;
        }
        return false;
        yXN:
        $Bq = $this->algo["\x73\x68\x61"];
        $z4 = '';
        $Q8 = explode("\x2d\55\x2d\x2d\x2d", $mQ);
        if (preg_match("\x2f\134\162\x5c\x6e\x7c\134\x72\174\134\x6e\x2f", $Q8[2])) {
            goto G_i;
        }
        $uH = "\55\55\55\x2d\x2d" . $Q8[1] . "\55\55\55\x2d\55\xa";
        $Hf = 0;
        fl3:
        if (!($cm = substr($Q8[2], $Hf, 64))) {
            goto eM9;
        }
        $uH .= $cm . "\xa";
        $Hf += 64;
        goto fl3;
        eM9:
        $uH .= "\x2d\x2d\x2d\55\55" . $Q8[3] . "\x2d\55\55\55\55\xa";
        $z4 = $uH;
        goto W3I;
        G_i:
        $z4 = $mQ;
        W3I:
        $BD = false;
        switch ($Bq) {
            case "\x32\x35\x36":
                $BD = openssl_verify($sN, $LD, $z4, OPENSSL_ALGO_SHA256);
                goto yID;
            case "\x33\70\64":
                $BD = openssl_verify($sN, $LD, $z4, OPENSSL_ALGO_SHA384);
                goto yID;
            case "\x35\x31\x32":
                $BD = openssl_verify($sN, $LD, $z4, OPENSSL_ALGO_SHA512);
                goto yID;
            default:
                $BD = false;
                goto yID;
        }
        YcV:
        yID:
        return $BD;
    }
    public function verify($sN = '', $CU = '', $LD = '')
    {
        if (!(empty($sN) || empty($LD))) {
            goto Aaz;
        }
        return false;
        Aaz:
        $pI = $this->algo["\x61\154\x67"];
        switch ($pI) {
            case "\110\x53\x41":
                return $this->validate_hmac($sN, $CU, $LD);
            case "\122\x53\x41":
                return @$this->validate_rsa($sN, $CU, $LD);
            default:
                return false;
        }
        X10:
        ozj:
    }
}
