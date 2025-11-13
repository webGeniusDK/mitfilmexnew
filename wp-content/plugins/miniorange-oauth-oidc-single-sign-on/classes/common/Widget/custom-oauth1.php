<?php


namespace MoOauthClient;

use MoOauthClient\MO_Oauth_Debug;
class MO_Custom_OAuth1
{
    public static function mo_oauth1_auth_request($ua)
    {
        global $Qc;
        $Eu = $Qc->get_app_by_name($ua)->get_app_config();
        $Sy = $Eu["\143\x6c\151\x65\x6e\x74\137\151\x64"];
        $P6 = $Eu["\x63\154\x69\x65\156\164\137\163\x65\143\162\x65\x74"];
        $RQ = $Eu["\x61\x75\164\x68\157\162\151\x7a\x65\x75\162\154"];
        $wv = $Eu["\x72\x65\x71\165\x65\x73\x74\x75\162\x6c"];
        $D0 = $Eu["\141\143\x63\145\163\163\x74\x6f\153\x65\156\165\162\154"];
        $Km = $Eu["\x72\x65\163\157\x75\162\x63\145\157\x77\x6e\x65\x72\144\145\x74\x61\x69\x6c\163\165\162\x6c"];
        $It = new MO_Custom_OAuth1_Flow($Sy, $P6, $wv, $D0, $Km);
        $ph = $It->mo_oauth1_get_request_token();
        if (!(strpos($RQ, "\77") == false)) {
            goto w8;
        }
        $RQ .= "\x3f";
        w8:
        $gg = $RQ . "\x6f\141\x75\x74\150\137\164\157\x6b\x65\x6e\x3d" . $ph;
        if (!($ph == '' || $ph == NULL)) {
            goto g4;
        }
        MO_Oauth_Debug::mo_oauth_log("\x45\x72\162\157\x72\x20\151\156\40\x52\x65\x71\x75\x65\163\x74\40\x54\x6f\x6b\145\156\x20\105\x6e\x64\x70\x6f\151\156\x74");
        $Qc->handle_error("\105\x72\x72\x6f\x72\x20\151\156\40\x52\x65\x71\x75\145\163\164\x20\124\157\x6b\145\156\x20\105\x6e\x64\x70\x6f\151\x6e\164\72\40\x49\x6e\166\141\154\151\144\40\x74\x6f\x6b\x65\156\x20\162\x65\143\x65\x69\x76\145\144\x2e\40\x43\x6f\x6e\164\141\143\164\x20\164\x6f\x20\171\x6f\x75\162\x20\141\x64\x6d\x69\x6d\151\x73\x74\162\x61\x74\157\162\40\x66\x6f\x72\x20\155\x6f\162\x65\40\x69\x6e\146\x6f\x72\155\141\164\151\x6f\x6e\56");
        wp_die("\x45\x72\162\x6f\x72\x20\151\x6e\x20\x52\x65\x71\x75\145\x73\164\x20\124\x6f\x6b\x65\156\40\105\156\x64\x70\x6f\151\x6e\x74\x3a\40\111\156\x76\x61\154\151\144\x20\x74\x6f\153\x65\156\40\162\x65\143\x65\151\166\x65\x64\x2e\40\103\157\156\164\x61\143\164\40\x74\157\40\171\157\x75\162\40\141\144\x6d\x69\x6d\151\163\x74\162\141\x74\x6f\x72\x20\x66\157\162\40\155\157\x72\x65\x20\x69\x6e\146\x6f\162\x6d\141\x74\151\x6f\156\x2e");
        g4:
        MO_Oauth_Debug::mo_oauth_log("\122\145\161\x75\145\163\164\x20\124\157\x6b\145\x6e\40\x72\145\x63\145\x69\166\x65\144\56");
        MO_Oauth_Debug::mo_oauth_log("\122\145\x71\x75\145\x73\x74\40\x54\x6f\153\x65\x6e\x20\x3d\x3e\40");
        MO_Oauth_Debug::mo_oauth_log($ph);
        header("\x4c\x6f\x63\x61\164\x69\157\156\72" . $gg);
        exit;
    }
    static function mo_oidc1_get_access_token($ua)
    {
        $bu = explode("\46", isset($_SERVER["\122\x45\121\125\105\123\x54\x5f\x55\x52\111"]) ? sanitize_text_field(wp_unslash($_SERVER["\x52\x45\121\125\x45\123\124\x5f\x55\122\111"])) : '');
        $Vw = explode("\x3d", $bu[1]);
        $SE = explode("\x3d", $bu[0]);
        $qM = get_option("\155\157\x5f\x6f\x61\165\164\x68\137\141\x70\160\163\x5f\x6c\151\x73\164");
        $mu = $ua;
        $Xp = null;
        foreach ($qM as $Rf => $ec) {
            if (!($ua == $Rf)) {
                goto CB;
            }
            $Xp = $ec;
            goto F2;
            CB:
            Wy:
        }
        F2:
        global $Qc;
        $Eu = $Qc->get_app_by_name($ua)->get_app_config();
        $Sy = $Eu["\x63\x6c\x69\x65\156\164\x5f\151\144"];
        $P6 = $Eu["\143\x6c\x69\145\x6e\x74\x5f\x73\x65\x63\162\145\164"];
        $RQ = $Eu["\x61\x75\164\x68\157\162\x69\x7a\145\x75\x72\154"];
        $wv = $Eu["\x72\145\161\x75\145\x73\164\165\x72\154"];
        $D0 = $Eu["\x61\x63\x63\145\x73\x73\x74\x6f\x6b\x65\x6e\x75\x72\x6c"];
        $Km = $Eu["\162\x65\163\x6f\165\x72\x63\x65\157\167\x6e\145\x72\144\145\164\x61\151\x6c\163\165\x72\154"];
        $vw = new MO_Custom_OAuth1_Flow($Sy, $P6, $wv, $D0, $Km);
        $IU = $vw->mo_oauth1_get_access_token($Vw[1], $SE[1]);
        $d6 = explode("\x26", $IU);
        $oM = '';
        $Ld = '';
        foreach ($d6 as $Rf) {
            $JM = explode("\75", $Rf);
            if ($JM[0] == "\x6f\x61\x75\164\150\137\164\157\153\x65\x6e") {
                goto zX;
            }
            if (!($JM[0] == "\x6f\141\x75\164\x68\x5f\x74\x6f\153\x65\x6e\137\163\x65\143\x72\145\164")) {
                goto EZ;
            }
            $Ld = $JM[1];
            EZ:
            goto qg;
            zX:
            $oM = $JM[1];
            qg:
            V3:
        }
        sQ:
        MO_Oauth_Debug::mo_oauth_log("\x41\x63\143\x65\x73\x73\x20\x54\157\x6b\145\156\40\162\145\143\145\151\166\145\x64\56");
        MO_Oauth_Debug::mo_oauth_log("\x41\x63\x63\145\x73\x73\x20\124\157\153\x65\x6e\40\75\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log($oM);
        $LV = new MO_Custom_OAuth1_Flow($Sy, $P6, $wv, $D0, $Km);
        $n4 = isset($mk[1]) ? $mk[1] : '';
        $H8 = isset($Fz[1]) ? $Fz[1] : '';
        $KX = isset($lp[1]) ? $lp[1] : '';
        $AW = $LV->mo_oauth1_get_profile_signature($oM, $Ld);
        if (isset($AW)) {
            goto br;
        }
        $Qc->handle_error("\x49\156\x76\x61\154\x69\x64\40\103\157\x6e\x66\x69\147\x75\x72\141\164\151\x6f\156\x73\x2e\x20\120\x6c\x65\x61\x73\145\40\143\x6f\156\164\x61\143\164\40\164\x6f\x20\164\x68\145\40\141\144\155\x69\x6d\151\163\x74\x72\x61\164\x6f\x72\x20\x66\157\162\x20\155\157\162\x65\x20\x69\156\x66\157\x72\155\141\164\151\157\156");
        wp_die("\111\156\x76\x61\154\x69\x64\x20\x43\x6f\156\146\151\147\x75\x72\x61\x74\151\x6f\156\163\56\x20\120\154\145\x61\163\145\40\143\157\x6e\164\141\143\164\x20\x74\x6f\x20\164\150\x65\40\141\x64\x6d\151\155\151\x73\x74\x72\141\164\157\162\x20\x66\157\x72\40\x6d\157\162\145\x20\151\x6e\x66\x6f\x72\x6d\141\x74\151\x6f\156");
        br:
        return $AW;
    }
}
class MO_Custom_OAuth1_Flow
{
    var $key = '';
    var $secret = '';
    var $request_token_url = '';
    var $access_token_url = '';
    var $userinfo_url = '';
    function __construct($c9, $P6, $wv, $D0, $Km)
    {
        $this->key = $c9;
        $this->secret = $P6;
        $this->request_token_url = $wv;
        $this->access_token_url = $D0;
        $this->userinfo_url = $Km;
    }
    function mo_oauth1_get_request_token()
    {
        $j0 = array("\157\x61\165\164\x68\x5f\x76\145\x72\x73\151\157\156" => "\61\x2e\x30", "\x6f\x61\x75\164\150\x5f\x6e\157\x6e\x63\145" => time(), "\x6f\141\165\x74\x68\137\164\151\x6d\x65\163\164\141\155\160" => time(), "\x6f\141\165\164\x68\137\143\157\x6e\163\165\155\145\162\x5f\153\145\x79" => $this->key, "\x6f\x61\x75\164\150\x5f\163\151\x67\156\x61\x74\165\162\x65\137\x6d\x65\x74\x68\x6f\x64" => "\x48\x4d\x41\x43\55\123\110\101\61");
        if (!(strpos($this->request_token_url, "\77") != false)) {
            goto sG;
        }
        $ZZ = explode("\77", $this->request_token_url);
        $this->request_token_url = $ZZ[0];
        $JG = explode("\46", $ZZ[1]);
        foreach ($JG as $EG) {
            $tZ = explode("\x3d", $EG);
            $j0[$tZ[0]] = $tZ[1];
            cl:
        }
        xZ:
        sG:
        $F6 = array_keys($j0);
        $NC = array_values($j0);
        $j0 = $this->mo_oauth1_url_encode_rfc3986(array_combine($F6, $NC));
        uksort($j0, "\163\x74\162\x63\155\160");
        foreach ($j0 as $vg => $iE) {
            $o5[] = $this->mo_oauth1_url_encode_rfc3986($vg) . "\75" . $this->mo_oauth1_url_encode_rfc3986($iE);
            oc:
        }
        kH:
        $FB = implode("\46", $o5);
        $Ql = $FB;
        $Ql = str_replace("\x3d", "\45\x33\104", $Ql);
        $Ql = str_replace("\x26", "\x25\x32\x36", $Ql);
        $Ql = "\107\105\x54\x26" . $this->mo_oauth1_url_encode_rfc3986($this->request_token_url) . "\x26" . $Ql;
        $CU = $this->mo_oauth1_url_encode_rfc3986($this->secret) . "\x26";
        $j0["\x6f\x61\165\164\x68\137\x73\x69\x67\156\x61\x74\x75\162\x65"] = $this->mo_oauth1_url_encode_rfc3986(base64_encode(hash_hmac("\163\150\x61\61", $Ql, $CU, TRUE)));
        uksort($j0, "\x73\164\162\143\155\160");
        foreach ($j0 as $vg => $iE) {
            $rf[] = $vg . "\75" . $iE;
            lt:
        }
        Ah:
        $JA = implode("\46", $rf);
        $QU = $this->request_token_url . "\x3f" . $JA;
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\161\x75\x65\163\x74\x20\x54\x6f\153\x65\x6e\x20\125\122\x4c\x20\x3d\x3e\40" . $QU);
        $om = $this->mo_oauth1_https($QU);
        MO_Oauth_Debug::mo_oauth_log("\122\x65\x71\x75\145\163\x74\x20\124\157\x6b\145\156\40\x45\156\x64\x70\x6f\x69\156\x74\x20\x52\145\x73\x70\157\x6e\x73\x65\x20\75\76\x20");
        MO_Oauth_Debug::mo_oauth_log($om);
        $QB = explode("\x26", $om);
        $yP = '';
        foreach ($QB as $Rf) {
            $JM = explode("\75", $Rf);
            if ($JM[0] == "\x6f\x61\165\164\x68\137\x74\x6f\153\145\156") {
                goto NL;
            }
            if (!($JM[0] == "\x6f\141\x75\x74\x68\137\x74\x6f\153\145\x6e\137\163\145\x63\x72\145\164")) {
                goto RH;
            }
            setcookie("\155\x6f\x5f\164\x73", $JM[1], time() + 30);
            RH:
            goto gn;
            NL:
            $yP = $JM[1];
            gn:
            Jr:
        }
        WI:
        return $yP;
    }
    function mo_oauth1_get_access_token($Vw, $SE)
    {
        $j0 = array("\157\x61\165\164\x68\137\166\x65\162\x73\x69\157\156" => "\x31\x2e\x30", "\157\141\165\164\x68\x5f\156\157\x6e\x63\145" => time(), "\157\141\165\164\x68\x5f\x74\151\x6d\145\x73\x74\x61\155\160" => time(), "\157\x61\165\164\150\137\143\157\x6e\x73\x75\x6d\145\x72\x5f\x6b\x65\171" => $this->key, "\157\x61\165\x74\150\137\164\x6f\153\x65\x6e" => $SE, "\157\x61\x75\164\150\137\163\x69\x67\156\x61\x74\x75\x72\x65\x5f\x6d\x65\164\x68\x6f\144" => "\110\x4d\x41\x43\x2d\x53\x48\x41\61", "\157\x61\x75\x74\150\137\x76\145\162\x69\146\151\145\162" => $Vw);
        $F6 = $this->mo_oauth1_url_encode_rfc3986(array_keys($j0));
        $NC = $this->mo_oauth1_url_encode_rfc3986(array_values($j0));
        $j0 = array_combine($F6, $NC);
        uksort($j0, "\x73\x74\162\143\x6d\160");
        foreach ($j0 as $vg => $iE) {
            $o5[] = $this->mo_oauth1_url_encode_rfc3986($vg) . "\x3d" . $this->mo_oauth1_url_encode_rfc3986($iE);
            U5:
        }
        VR:
        $FB = implode("\46", $o5);
        $Ql = $FB;
        $Ql = str_replace("\x3d", "\x25\63\x44", $Ql);
        $Ql = str_replace("\46", "\x25\62\66", $Ql);
        $Ql = "\x47\x45\x54\x26" . $this->mo_oauth1_url_encode_rfc3986($this->access_token_url) . "\46" . $Ql;
        $f5 = isset($_COOKIE["\155\157\x5f\x74\x73"]) ? $_COOKIE["\x6d\157\137\164\x73"] : '';
        $CU = $this->mo_oauth1_url_encode_rfc3986($this->secret) . "\x26" . $f5;
        $j0["\157\x61\165\164\x68\x5f\x73\x69\x67\156\x61\x74\x75\x72\x65"] = $this->mo_oauth1_url_encode_rfc3986(base64_encode(hash_hmac("\163\150\x61\61", $Ql, $CU, TRUE)));
        uksort($j0, "\163\x74\162\x63\x6d\x70");
        foreach ($j0 as $vg => $iE) {
            $rf[] = $vg . "\75" . $iE;
            BX:
        }
        TF:
        $JA = implode("\x26", $rf);
        $QU = $this->access_token_url . "\x3f" . $JA;
        MO_Oauth_Debug::mo_oauth_log("\x41\143\x63\x65\163\163\40\x54\157\153\x65\156\x20\105\156\144\x70\157\151\x6e\164\x20\125\x52\114\40\75\76\x20" . $QU);
        $om = $this->mo_oauth1_https($QU);
        MO_Oauth_Debug::mo_oauth_log("\x41\143\143\145\163\163\40\x54\x6f\x6b\145\156\40\x45\156\144\x70\157\151\156\164\40\122\x65\x73\160\157\x6e\163\145\40\x3d\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log($om);
        return $om;
    }
    function mo_oauth1_get_profile_signature($IU, $Fz, $lp = '')
    {
        $j0 = array("\x6f\141\165\x74\x68\x5f\x76\145\162\163\x69\x6f\x6e" => "\x31\56\60", "\157\x61\x75\164\150\137\x6e\157\156\x63\x65" => time(), "\157\x61\165\164\x68\137\164\x69\x6d\145\163\x74\x61\155\x70" => time(), "\x6f\x61\x75\x74\x68\x5f\x63\157\156\x73\x75\x6d\x65\x72\x5f\153\145\x79" => $this->key, "\x6f\141\165\164\x68\137\164\157\x6b\x65\x6e" => $IU, "\x6f\141\165\x74\150\x5f\163\151\147\x6e\x61\x74\x75\162\145\x5f\155\145\x74\x68\x6f\144" => "\x48\115\x41\x43\55\123\110\101\x31");
        if (!(strpos($this->userinfo_url, "\77") != false)) {
            goto tz;
        }
        $ZZ = explode("\77", $this->userinfo_url);
        $this->userinfo_url = $ZZ[0];
        $JG = explode("\46", $ZZ[1]);
        foreach ($JG as $EG) {
            $tZ = explode("\x3d", $EG);
            $j0[$tZ[0]] = $tZ[1];
            bt:
        }
        jz:
        tz:
        $F6 = $this->mo_oauth1_url_encode_rfc3986(array_keys($j0));
        $NC = $this->mo_oauth1_url_encode_rfc3986(array_values($j0));
        $j0 = array_combine($F6, $NC);
        uksort($j0, "\163\x74\162\x63\x6d\x70");
        foreach ($j0 as $vg => $iE) {
            $o5[] = $this->mo_oauth1_url_encode_rfc3986($vg) . "\x3d" . $this->mo_oauth1_url_encode_rfc3986($iE);
            w9:
        }
        V1:
        $FB = implode("\x26", $o5);
        $Ql = "\107\105\x54\x26" . $this->mo_oauth1_url_encode_rfc3986($this->userinfo_url) . "\46" . $this->mo_oauth1_url_encode_rfc3986($FB);
        $CU = $this->mo_oauth1_url_encode_rfc3986($this->secret) . "\46" . $this->mo_oauth1_url_encode_rfc3986($Fz);
        $j0["\x6f\141\165\x74\x68\137\163\x69\147\x6e\x61\x74\x75\162\145"] = $this->mo_oauth1_url_encode_rfc3986(base64_encode(hash_hmac("\163\x68\141\61", $Ql, $CU, TRUE)));
        uksort($j0, "\163\164\162\x63\155\160");
        foreach ($j0 as $vg => $iE) {
            $rf[] = $vg . "\75" . $iE;
            Pz:
        }
        Bf:
        $JA = implode("\46", $rf);
        $QU = $this->userinfo_url . "\77" . $JA;
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\x73\157\x75\x72\143\x65\40\105\156\144\160\x6f\151\x6e\x74\40\125\x52\x4c\x20\75\76\x20" . $QU);
        $Kl = array();
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\x73\x6f\x75\x72\x63\x65\x20\105\156\x64\x70\x6f\151\156\164\40\x69\156\146\157\x20\x3d\76\x20");
        MO_Oauth_Debug::mo_oauth_log($j0);
        $dC = wp_remote_get($QU, $Kl);
        MO_Oauth_Debug::mo_oauth_log("\x52\145\163\x6f\x75\x72\x63\145\40\105\156\x64\x70\x6f\x69\x6e\x74\40\122\145\x73\x70\157\x6e\x73\145\40\x3d\76\40");
        MO_Oauth_Debug::mo_oauth_log($dC);
        $AW = json_decode($dC["\x62\x6f\x64\x79"], true);
        return $AW;
    }
    function mo_oauth1_https($QU, $Hu = null)
    {
        if (!isset($Hu)) {
            goto M8;
        }
        $Kl = array("\x6d\145\164\x68\x6f\144" => "\120\x4f\x53\124", "\142\157\x64\x79" => $Hu, "\x74\151\155\145\x6f\165\x74" => "\61\65", "\x72\x65\x64\151\x72\145\x63\164\151\x6f\x6e" => "\65", "\150\164\164\160\x76\145\162\163\x69\157\156" => "\x31\x2e\60", "\142\154\x6f\143\x6b\151\156\x67" => true);
        MO_Oauth_Debug::mo_oauth_log("\117\x61\165\164\150\61\40\120\117\123\x54\40\105\156\x64\x70\x6f\151\156\x74\x20\x41\x72\x67\165\x6d\145\x6e\164\x73\x20\x3d\76\40");
        MO_Oauth_Debug::mo_oauth_log($dC);
        $wU = wp_remote_post($QU, $Kl);
        return $wU["\x62\x6f\x64\171"];
        M8:
        $Kl = array();
        $dC = wp_remote_get($QU, $Kl);
        if (!is_wp_error($dC)) {
            goto cy;
        }
        $Qc->handle_error($dC);
        wp_die($dC);
        cy:
        $om = $dC["\x62\157\x64\x79"];
        return $om;
    }
    function mo_oauth1_url_encode_rfc3986($ly)
    {
        if (is_array($ly)) {
            goto FJ;
        }
        if (is_scalar($ly)) {
            goto fW;
        }
        return '';
        goto Uq;
        fW:
        return str_replace("\53", "\40", str_replace("\x25\x37\x45", "\176", rawurlencode($ly)));
        Uq:
        goto CA;
        FJ:
        return array_map(array("\x4d\157\117\141\x75\164\x68\x43\154\x69\x65\x6e\x74\134\x4d\117\x5f\103\165\x73\164\157\x6d\137\x4f\101\165\164\150\61\x5f\106\x6c\x6f\167", "\155\x6f\x5f\x6f\x61\x75\164\x68\x31\137\x75\x72\x6c\x5f\145\156\143\157\144\x65\x5f\162\x66\143\63\71\x38\66"), $ly);
        CA:
    }
}
