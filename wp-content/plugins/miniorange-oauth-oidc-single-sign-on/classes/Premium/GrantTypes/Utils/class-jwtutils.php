<?php


namespace MoOauthClient\GrantTypes;

use MoOauthClient\GrantTypes\JWSVerify;
use MoOauthClient\GrantTypes\Crypt_RSA;
use MoOauthClient\GrantTypes\Math_BigInteger;
class JWTUtils
{
    const HEADER = "\x48\x45\x41\x44\x45\122";
    const PAYLOAD = "\x50\x41\131\x4c\117\101\104";
    const SIGN = "\123\111\x47\116";
    private $jwt;
    private $decoded_jwt;
    public function __construct($Jj)
    {
        $Jj = \explode("\56", $Jj);
        if (!(3 > count($Jj))) {
            goto TRC;
        }
        return new \WP_Error("\x69\x6e\166\141\x6c\x69\x64\x5f\152\x77\164", __("\112\x57\x54\40\x52\x65\x63\x65\x69\x76\145\144\40\151\163\x20\156\x6f\x74\40\x61\x20\166\x61\154\151\144\40\x4a\127\124"));
        TRC:
        $this->jwt = $Jj;
        $u2 = $this->get_jwt_claim('', self::HEADER);
        $eh = $this->get_jwt_claim('', self::PAYLOAD);
        $this->decoded_jwt = array("\x68\x65\141\x64\145\162" => $u2, "\160\141\171\154\157\141\144" => $eh);
    }
    private function get_jwt_claim($ex = '', $hQ = '')
    {
        global $Qc;
        $v3 = '';
        switch ($hQ) {
            case self::HEADER:
                $v3 = $this->jwt[0];
                goto c6c;
            case self::PAYLOAD:
                $v3 = $this->jwt[1];
                goto c6c;
            case self::SIGN:
                return $this->jwt[2];
            default:
                $Qc->handle_error("\x43\141\x6e\156\x6f\x74\x20\106\x69\156\144\x20" . $hQ . "\x20\151\x6e\x20\x74\x68\x65\40\112\x57\x54");
                $cJ = "\x43\x61\156\x6e\x6f\164\x20\106\151\156\x64\x20" . $hQ . "\x20\x69\x6e\40\x74\x68\145\x20\112\127\x54";
                wp_die(wp_kses($cJ, \mo_oauth_get_valid_html()));
        }
        Vdm:
        c6c:
        $v3 = json_decode($Qc->base64url_decode($v3), true);
        if (!(!$v3 || empty($v3))) {
            goto AV9;
        }
        return null;
        AV9:
        return empty($ex) ? $v3 : (isset($v3[$ex]) ? $v3[$ex] : null);
    }
    public function check_algo($Bj = '')
    {
        global $Qc;
        $Ce = $this->get_jwt_claim("\x61\154\147", self::HEADER);
        $Ce = explode("\x53", $Ce);
        if (isset($Ce[0])) {
            goto OOU;
        }
        $cJ = "\x49\x6e\166\x61\x6c\x69\x64\40\122\x65\x73\160\157\156\x73\145\x20\122\x65\143\145\151\166\145\x64\x20\146\162\157\x6d\40\x4f\x41\x75\x74\150\x2f\117\x70\x65\x6e\111\x44\x20\120\x72\x6f\x76\151\x64\x65\x72\x2e";
        $Qc->handle_error($cJ);
        wp_die(wp_kses($cJ, \mo_oauth_get_valid_html()));
        OOU:
        switch ($Ce[0]) {
            case "\x48":
                return "\110\123\101" === $Bj;
            case "\122":
                return "\122\x53\101" === $Bj;
            default:
                return false;
        }
        t6H:
        NeC:
    }
    public function verify($CU = '')
    {
        global $Qc;
        if (!empty($CU)) {
            goto S60;
        }
        return false;
        S60:
        $Wq = $this->get_jwt_claim("\x65\x78\160", self::PAYLOAD);
        if (!(is_null($Wq) || time() > $Wq)) {
            goto mk7;
        }
        $K1 = "\112\127\124\x20\150\x61\163\40\x62\145\145\x6e\x20\x65\x78\160\x69\x72\x65\144\56\40\120\154\145\141\x73\145\40\164\162\x79\x20\x4c\x6f\147\x67\x69\x6e\147\x20\151\156\40\x61\x67\141\x69\156\56";
        $Qc->handle_error($K1);
        wp_die(wp_kses($K1, \mo_oauth_get_valid_html()));
        mk7:
        $uv = $this->get_jwt_claim("\156\142\x66", self::PAYLOAD);
        if (!(!is_null($uv) || time() < $uv)) {
            goto zeQ;
        }
        $ay = "\111\164\x20\151\163\40\x74\157\157\x20\145\x61\x72\x6c\x79\40\x74\x6f\x20\165\x73\145\40\164\150\151\x73\40\x4a\x57\124\x2e\x20\120\x6c\145\x61\163\145\40\164\x72\171\x20\114\157\147\147\x69\156\x67\40\151\156\40\x61\147\x61\x69\156\56";
        $Qc->handle_error($ay);
        wp_die(wp_kses($ay, \mo_oauth_get_valid_html()));
        zeQ:
        $kO = new JWSVerify($this->get_jwt_claim("\141\154\147", self::HEADER));
        $sN = $this->get_header() . "\x2e" . $this->get_payload();
        $Qh = function_exists("\x6d\142\x5f\143\157\156\166\145\162\164\x5f\145\156\143\157\x64\x69\x6e\147") ? mb_convert_encoding($sN, "\111\123\x4f\x2d\70\x38\x35\71\x2d\61", "\125\124\106\x2d\70") : utf8_decode($sN);
        return $kO->verify($Qh, $CU, base64_decode(strtr($this->get_jwt_claim(false, self::SIGN), "\55\x5f", "\53\57")));
    }
    public function verify_from_jwks($hD = '', $Ce = "\122\x53\62\x35\x36")
    {
        global $Qc;
        $mo = wp_remote_get($hD);
        if (!is_wp_error($mo)) {
            goto Otw;
        }
        return false;
        Otw:
        $mo = json_decode($mo["\x62\157\144\x79"], true);
        $BD = false;
        if (!(json_last_error() !== JSON_ERROR_NONE)) {
            goto W8C;
        }
        return $BD;
        W8C:
        if (isset($mo["\x6b\x65\x79\x73"])) {
            goto nUP;
        }
        return $BD;
        nUP:
        foreach ($mo["\153\x65\171\x73"] as $Rf => $Vs) {
            if (!(!isset($Vs["\153\x74\x79"]) || "\x52\123\101" !== $Vs["\x6b\x74\171"] || !isset($Vs["\145"]) || !isset($Vs["\x6e"]))) {
                goto KQP;
            }
            goto IiU;
            KQP:
            $BD = $BD || $this->verify($this->jwks_to_pem(["\156" => new Math_BigInteger($Qc->base64url_decode($Vs["\x6e"]), 256), "\x65" => new Math_BigInteger($Qc->base64url_decode($Vs["\145"]), 256)]));
            if (!(true === $BD)) {
                goto zga;
            }
            goto wDF;
            zga:
            IiU:
        }
        wDF:
        return $BD;
    }
    private function jwks_to_pem($AV = array())
    {
        $Sa = new Crypt_RSA();
        $Sa->loadKey($AV);
        return $Sa->getPublicKey();
    }
    public function get_decoded_header()
    {
        return $this->decoded_jwt["\150\x65\141\144\145\162"];
    }
    public function get_decoded_payload()
    {
        if (!isset($this->decoded_jwt["\160\x61\171\154\157\141\x64"])) {
            goto to3;
        }
        return $this->decoded_jwt["\160\141\171\x6c\x6f\x61\x64"];
        to3:
    }
    public function get_header()
    {
        return $this->jwt[0];
    }
    public function get_payload()
    {
        return $this->jwt[1];
    }
}
