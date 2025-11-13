<?php


namespace MoOauthClient;

use MoOauthClient\OauthHandlerInterface;
class MO_Oauth_Debug
{
    public static function mo_oauth_log($si)
    {
        global $Qc;
        $Bs = plugin_dir_path(__FILE__) . $Qc->mo_oauth_client_get_option("\155\157\137\157\141\x75\x74\150\137\144\x65\x62\165\147") . "\x2e\154\x6f\147";
        $Ro = time();
        $OI = "\x5b" . date("\x59\55\155\55\x64\x20\x48\72\151\72\163", $Ro) . "\40\x55\124\x43\x5d\40\x3a\x20" . print_r($si, true) . PHP_EOL;
        if (!$Qc->mo_oauth_client_get_option("\x6d\x6f\137\x64\x65\142\165\x67\x5f\145\156\x61\x62\x6c\145")) {
            goto zt;
        }
        if ($Qc->mo_oauth_client_get_option("\155\157\x5f\x64\x65\142\165\147\137\x63\150\x65\x63\153")) {
            goto J1;
        }
        error_log($OI, 3, $Bs);
        goto qV;
        J1:
        $si = "\124\150\x69\x73\x20\x69\x73\40\155\151\156\x69\117\162\141\156\x67\145\40\x4f\101\165\164\150\40\x70\154\165\147\151\156\x20\104\145\x62\165\147\40\114\157\147\x20\x66\151\x6c\x65" . PHP_EOL;
        error_log($si, 3, $Bs);
        qV:
        zt:
    }
}
class OauthHandler implements OauthHandlerInterface
{
    public function get_token($Bc, $Kl, $th = true, $ui = false)
    {
        MO_Oauth_Debug::mo_oauth_log("\x54\157\x6b\x65\x6e\x20\162\145\161\x75\x65\x73\164\x20\x63\x6f\156\x74\x65\x6e\x74\x20\75\x3e\40");
        global $Qc;
        $cJ = new \WP_Error();
        $aB = isset($Kl["\x69\163\137\167\x70\x5f\x6c\157\147\x69\156"]) ? $Kl["\151\x73\x5f\167\x70\x5f\154\x6f\147\x69\x6e"] : false;
        unset($Kl["\151\x73\x5f\x77\160\x5f\154\x6f\147\151\x6e"]);
        foreach ($Kl as $Rf => $Vs) {
            if (is_array($Vs) && isset($Vs[0])) {
                goto zL;
            }
            $Kl[$Rf] = html_entity_decode($Vs);
            goto gp;
            zL:
            $Kl[$Rf] = html_entity_decode((string) $Vs[0]);
            gp:
            Wq:
        }
        gE:
        $P6 = '';
        if (!isset($Kl["\143\154\151\x65\x6e\x74\137\163\145\143\162\145\164"])) {
            goto p8;
        }
        $P6 = $Kl["\x63\154\151\145\156\164\137\163\145\143\162\145\164"];
        p8:
        $yc = array("\101\x63\x63\145\x70\x74" => "\141\x70\160\x6c\x69\x63\141\x74\x69\x6f\156\x2f\x6a\163\x6f\x6e", "\143\x68\141\x72\x73\x65\164" => "\125\124\x46\x20\55\x20\x38", "\103\x6f\x6e\164\145\x6e\164\x2d\124\x79\160\x65" => "\141\x70\x70\154\151\x63\x61\164\151\x6f\x6e\57\x78\x2d\167\167\x77\x2d\x66\157\162\155\x2d\x75\162\154\x65\x6e\143\x6f\144\145\x64", "\101\x75\x74\150\x6f\x72\x69\x7a\141\164\x69\x6f\x6e" => "\x42\141\163\151\x63\x20" . base64_encode($Kl["\x63\x6c\x69\145\156\164\137\151\144"] . "\x3a" . $P6));
        $yc = apply_filters("\155\157\x5f\x6f\141\165\x74\150\137\x63\157\165\x73\164\x6f\155\x5f\145\170\x74\x65\x6e\144\137\164\157\x6b\145\x6e\x65\x6e\x64\x70\157\151\156\164\137\160\141\162\x61\x6d\x73", $yc);
        if (!(isset($Kl["\143\157\144\145\137\x76\145\162\151\x66\151\145\162"]) && !isset($Kl["\143\x6c\x69\145\x6e\x74\137\163\x65\x63\x72\145\164"]))) {
            goto BC;
        }
        unset($yc["\x41\165\x74\150\x6f\162\151\172\x61\164\x69\x6f\156"]);
        BC:
        if (1 == $th && 0 == $ui) {
            goto IG;
        }
        if (0 == $th && 1 == $ui) {
            goto u_;
        }
        goto Cv;
        IG:
        unset($Kl["\x63\154\x69\x65\156\164\137\x69\x64"]);
        if (!isset($Kl["\143\x6c\151\145\x6e\164\x5f\163\145\143\162\145\x74"])) {
            goto uz;
        }
        unset($Kl["\143\x6c\151\145\x6e\164\x5f\x73\x65\x63\x72\145\x74"]);
        uz:
        goto Cv;
        u_:
        if (!isset($yc["\x41\165\164\150\157\162\x69\x7a\141\x74\x69\x6f\x6e"])) {
            goto XZ;
        }
        unset($yc["\101\x75\x74\x68\x6f\x72\151\172\141\164\151\x6f\156"]);
        XZ:
        Cv:
        if (!has_filter("\155\157\137\x6f\x61\165\x74\x68\x5f\165\x70\x64\141\x74\145\137\x74\x6f\153\145\156\x5f\x65\156\144\x70\x6f\151\x6e\x74\x5f\x62\157\144\171\x5f\160\141\x72\141\155\x65\164\145\162\163")) {
            goto Wd;
        }
        $Kl = apply_filters("\155\157\x5f\x6f\141\x75\164\150\x5f\x75\160\x64\x61\164\145\137\164\x6f\153\x65\156\137\145\x6e\x64\160\x6f\151\156\x74\137\142\x6f\144\x79\x5f\x70\x61\162\x61\155\x65\x74\145\x72\x73", $Kl);
        Wd:
        MO_Oauth_Debug::mo_oauth_log("\124\157\153\145\x6e\x20\x65\156\144\160\157\x69\156\x74\x20\x55\122\x4c\x20\x3d\76\40" . $Bc);
        $Kl = apply_filters("\x6d\x6f\x5f\x6f\x61\x75\164\x68\137\x70\157\x6c\x61\x72\x5f\142\157\x64\171\x5f\x61\x72\x67\165\155\x65\156\164\x73", $Kl);
        MO_Oauth_Debug::mo_oauth_log("\142\157\144\x79\x20\x3d\x3e");
        MO_Oauth_Debug::mo_oauth_log($Kl);
        MO_Oauth_Debug::mo_oauth_log("\150\x65\x61\x64\145\162\x73\x20\x3d\76");
        MO_Oauth_Debug::mo_oauth_log($yc);
        $om = wp_remote_post($Bc, array("\155\145\x74\x68\157\x64" => "\120\x4f\x53\124", "\164\151\155\145\157\165\x74" => 45, "\162\145\144\x69\x72\145\x63\x74\x69\157\156" => 5, "\150\x74\164\160\x76\145\162\x73\151\x6f\x6e" => "\x31\56\60", "\142\x6c\157\x63\153\x69\x6e\147" => true, "\150\x65\141\144\x65\x72\x73" => $yc, "\x62\x6f\144\171" => $Kl, "\143\157\157\153\151\145\163" => array(), "\163\163\x6c\166\145\162\x69\x66\171" => false));
        if (!is_wp_error($om)) {
            goto Qv;
        }
        $Qc->handle_error($om->get_error_message());
        MO_Oauth_Debug::mo_oauth_log("\x45\162\162\x6f\x72\x20\146\x72\x6f\x6d\40\124\157\x6b\x65\x6e\40\x45\156\144\160\x6f\x69\x6e\x74\x3a\x20" . $om->get_error_message());
        wp_die(wp_kses($om->get_error_message(), \mo_oauth_get_valid_html()));
        exit;
        Qv:
        $om = $om["\x62\x6f\144\x79"];
        if (is_array(json_decode($om, true))) {
            goto da;
        }
        $Qc->handle_error("\x49\156\x76\141\154\151\x64\40\x72\x65\163\160\157\156\163\x65\40\162\145\143\145\151\166\145\144\40\x3a\40" . $om);
        echo "\74\x73\164\x72\157\156\147\x3e\x52\x65\x73\160\157\156\163\145\40\72\40\x3c\x2f\x73\x74\162\157\156\147\x3e\x3c\x62\162\x3e";
        print_r($om);
        echo "\74\x62\x72\x3e\74\x62\162\x3e";
        MO_Oauth_Debug::mo_oauth_log("\105\x72\162\157\x72\40\146\162\157\x6d\40\124\157\153\145\156\40\105\x6e\x64\160\157\151\x6e\x74\x3d\x3e\x20\x49\156\166\141\154\151\x64\x20\122\x65\x73\x70\x6f\x6e\x73\x65\40\x72\145\x63\145\151\166\x65\x64\x2e" . $om);
        exit("\111\156\x76\x61\x6c\x69\x64\x20\x72\145\x73\x70\157\156\x73\x65\x20\x72\145\x63\x65\151\x76\145\x64\56");
        da:
        $HM = json_decode($om, true);
        if (isset($HM["\145\x72\162\x6f\162\x5f\144\x65\x73\143\x72\x69\160\x74\151\157\156"])) {
            goto t2;
        }
        if (isset($HM["\145\162\162\157\x72"])) {
            goto Y2;
        }
        goto Zs;
        t2:
        do_action("\155\157\x5f\162\145\x64\151\162\145\x63\x74\x5f\x74\157\x5f\x63\165\x73\x74\x6f\x6d\137\x65\x72\x72\x6f\162\x5f\160\141\x67\x65");
        if (!($Kl["\x67\162\141\x6e\164\137\x74\x79\x70\x65"] == "\160\x61\163\163\167\157\162\x64" && $aB)) {
            goto iY;
        }
        $cJ->add("\x6d\157\x5f\x6f\141\165\x74\150\137\x69\x64\x70\137\145\162\162\157\x72", __("\x3c\x73\x74\162\157\x6e\147\x3e\x45\122\122\117\122\x3c\x2f\163\164\x72\157\156\x67\x3e\x3a\40" . $HM["\145\x72\162\157\x72\x5f\x64\145\x73\x63\162\151\x70\164\151\157\x6e"]));
        MO_Oauth_Debug::mo_oauth_log("\105\162\162\157\x72\40\x66\x72\157\155\40\x49\104\x50\40\x3d\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log($cJ);
        return $cJ;
        iY:
        $Qc->handle_error($HM["\x65\162\x72\157\x72\137\x64\x65\x73\143\162\151\160\x74\151\x6f\x6e"]);
        $this->handle_error(json_encode($HM["\145\162\x72\x6f\x72\137\144\x65\163\x63\x72\x69\x70\x74\151\x6f\x6e"]), $Kl);
        return;
        goto Zs;
        Y2:
        do_action("\x6d\x6f\137\162\x65\x64\x69\162\145\143\x74\x5f\x74\x6f\137\143\x75\x73\x74\157\155\x5f\x65\162\x72\x6f\x72\x5f\160\x61\x67\x65");
        if (!($Kl["\147\x72\141\x6e\x74\x5f\164\171\160\x65"] == "\x70\141\x73\x73\167\157\162\x64" && $aB)) {
            goto Mw;
        }
        $cJ->add("\155\x6f\137\157\x61\165\x74\150\x5f\151\x64\160\x5f\x65\162\162\x6f\162", __("\74\163\x74\162\x6f\x6e\x67\76\x45\122\122\117\x52\x3c\x2f\163\x74\x72\x6f\156\147\x3e\72\40" . $HM["\x65\x72\162\157\x72"]));
        return $cJ;
        Mw:
        $Qc->handle_error($HM["\145\x72\x72\x6f\x72"]);
        $this->handle_error(json_encode($HM["\x65\x72\x72\157\x72"]), $Kl);
        return;
        Zs:
        return $om;
    }
    public function get_atoken($Bc, $Kl, $YR, $th = true, $ui = false)
    {
        global $Qc;
        foreach ($Kl as $Rf => $Vs) {
            if (is_array($Vs) && isset($Vs[0])) {
                goto cm;
            }
            $Kl[$Rf] = html_entity_decode($Vs);
            goto EU;
            cm:
            $Kl[$Rf] = html_entity_decode((string) $Vs[0]);
            EU:
            xS:
        }
        RY:
        $P6 = '';
        if (!isset($Kl["\143\x6c\151\x65\x6e\164\x5f\163\145\x63\x72\145\x74"])) {
            goto Bx;
        }
        $P6 = $Kl["\143\154\x69\145\156\x74\137\x73\145\x63\162\x65\164"];
        Bx:
        $Sy = $Kl["\143\154\151\x65\156\x74\137\151\144"];
        $yc = array("\x41\x63\x63\x65\160\x74" => "\x61\160\x70\154\x69\143\x61\164\x69\157\x6e\x2f\x6a\163\157\156", "\143\150\x61\x72\163\145\x74" => "\x55\124\106\x20\55\x20\x38", "\x43\x6f\x6e\x74\x65\156\164\x2d\x54\x79\160\145" => "\x61\x70\x70\154\x69\143\x61\x74\x69\157\x6e\57\x78\55\x77\x77\167\55\146\157\x72\x6d\x2d\165\162\154\x65\x6e\x63\157\x64\x65\x64", "\101\165\x74\150\x6f\x72\151\x7a\141\x74\x69\157\x6e" => "\102\x61\163\x69\143\40" . base64_encode($Sy . "\72" . $P6));
        $yc = apply_filters("\x6d\x6f\137\157\141\165\164\150\137\143\157\165\163\x74\x6f\x6d\137\145\x78\164\x65\x6e\x64\x5f\x74\157\153\x65\x6e\145\x6e\144\x70\x6f\x69\x6e\164\137\160\141\162\x61\155\163", $yc);
        if (!isset($Kl["\x63\157\144\x65\137\x76\x65\162\151\x66\151\145\162"])) {
            goto hZ;
        }
        unset($yc["\101\165\x74\x68\x6f\162\151\172\x61\x74\151\x6f\x6e"]);
        hZ:
        if (1 === $th && 0 === $ui) {
            goto WT;
        }
        if (0 === $th && 1 === $ui) {
            goto aj;
        }
        goto lH;
        WT:
        unset($Kl["\x63\x6c\x69\x65\x6e\164\137\151\144"]);
        if (!isset($Kl["\x63\154\151\145\156\164\x5f\x73\145\143\162\145\x74"])) {
            goto OA;
        }
        unset($Kl["\x63\x6c\x69\145\x6e\164\x5f\163\145\x63\x72\145\x74"]);
        OA:
        goto lH;
        aj:
        if (!isset($yc["\101\165\164\x68\157\x72\x69\x7a\141\164\x69\157\156"])) {
            goto vi;
        }
        unset($yc["\x41\x75\x74\150\x6f\162\151\x7a\x61\x74\151\x6f\156"]);
        vi:
        lH:
        if (!has_filter("\155\x6f\x5f\x6f\141\x75\x74\x68\137\x75\x70\x64\x61\x74\x65\137\x74\157\153\145\156\x5f\x65\156\144\160\x6f\x69\x6e\x74\x5f\142\157\144\171\137\160\x61\162\x61\155\x65\x74\x65\162\x73")) {
            goto Dr;
        }
        $Kl = apply_filters("\x6d\157\137\157\x61\165\164\150\137\165\160\144\141\164\145\x5f\x74\x6f\x6b\x65\156\137\x65\x6e\x64\160\157\151\156\x74\x5f\142\x6f\144\171\x5f\160\x61\x72\x61\x6d\145\164\145\x72\163", $Kl);
        Dr:
        MO_Oauth_Debug::mo_oauth_log("\142\x6f\144\x79\40\75\x3e");
        MO_Oauth_Debug::mo_oauth_log($Kl);
        MO_Oauth_Debug::mo_oauth_log("\x68\x65\x61\x64\x65\162\x73\40\75\76");
        MO_Oauth_Debug::mo_oauth_log($yc);
        $aS = curl_init($Bc);
        curl_setopt($aS, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($aS, CURLOPT_ENCODING, '');
        curl_setopt($aS, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($aS, CURLOPT_AUTOREFERER, true);
        curl_setopt($aS, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($aS, CURLOPT_MAXREDIRS, 10);
        curl_setopt($aS, CURLOPT_POST, true);
        curl_setopt($aS, CURLOPT_HTTPHEADER, array("\101\x75\164\150\157\162\x69\x7a\x61\164\x69\x6f\x6e\72\40\x42\141\x73\x69\x63\40" . base64_encode($Sy . "\x3a" . $P6), "\x41\x63\x63\x65\x70\x74\x3a\x20\141\160\x70\154\x69\143\141\164\x69\x6f\156\x2f\152\163\157\156"));
        curl_setopt($aS, CURLOPT_POSTFIELDS, "\162\x65\x64\151\162\145\x63\x74\x5f\x75\x72\x69\75" . $Kl["\162\145\x64\151\162\x65\143\x74\x5f\165\x72\x69"] . "\x26\x67\x72\141\x6e\164\x5f\x74\x79\x70\x65\x3d" . "\x61\x75\x74\150\157\162\151\172\x61\x74\x69\x6f\x6e\x5f\x63\157\144\145" . "\x26\x63\154\x69\145\156\x74\x5f\151\x64\x3d" . $Sy . "\46\143\x6c\x69\x65\156\x74\137\163\x65\x63\162\145\x74\75" . $P6 . "\x26\x63\157\144\x65\x3d" . $YR);
        $HM = curl_exec($aS);
        if (!curl_error($aS)) {
            goto Ks;
        }
        echo "\x3c\x62\76\122\x65\x73\160\157\156\163\145\x20\x3a\x20\74\x2f\x62\x3e\x3c\142\162\x3e";
        print_r($HM);
        echo "\x3c\142\x72\76\74\x62\162\x3e";
        MO_Oauth_Debug::mo_oauth_log(curl_error($aS));
        exit(curl_error($aS));
        Ks:
        if (isset($HM["\x65\x72\162\157\x72\137\x64\145\x73\x63\x72\151\x70\x74\151\157\x6e"])) {
            goto O8;
        }
        if (isset($HM["\x65\162\x72\x6f\162"])) {
            goto r1;
        }
        if (!isset($HM["\x61\x63\143\x65\163\163\137\x74\x6f\153\x65\156"])) {
            goto hi;
        }
        $HS = $HM["\141\143\143\145\x73\x73\x5f\164\157\x6b\x65\x6e"];
        hi:
        goto ln;
        r1:
        $xR = "\x45\x72\162\157\162\x20\146\162\157\155\x20\x54\157\153\145\156\40\x45\156\x64\x70\157\x69\x6e\x74\x3a\x20" . $HM["\145\162\162\x6f\x72"];
        MO_Oauth_Debug::mo_oauth_log($xR);
        do_action("\x6d\157\137\162\x65\144\151\162\x65\x63\164\x5f\x74\x6f\137\x63\165\163\164\x6f\x6d\137\x65\x72\162\157\x72\x5f\x70\141\x67\x65");
        exit($HM["\145\x72\x72\157\x72\x5f\144\x65\163\x63\x72\151\x70\164\151\157\x6e"]);
        ln:
        goto H5;
        O8:
        $xR = "\105\162\162\x6f\162\x20\146\x72\x6f\155\x20\x54\x6f\153\145\156\40\105\156\144\160\157\x69\x6e\164\72\40" . $HM["\x65\x72\x72\x6f\x72\x5f\144\x65\x73\143\162\151\160\x74\151\x6f\x6e"];
        MO_Oauth_Debug::mo_oauth_log($xR);
        do_action("\x6d\x6f\x5f\162\x65\144\x69\162\x65\143\x74\137\164\x6f\137\143\x75\163\x74\x6f\x6d\x5f\x65\162\x72\x6f\x72\x5f\x70\141\147\x65");
        exit($HM["\145\x72\x72\x6f\x72\137\144\x65\x73\x63\x72\151\160\x74\151\x6f\x6e"]);
        H5:
        return $HM;
    }
    public function get_access_token($Bc, $Kl, $th, $ui)
    {
        global $Qc;
        $om = $this->get_token($Bc, $Kl, $th, $ui);
        if (!is_wp_error($om)) {
            goto KY;
        }
        return $om;
        KY:
        $HM = json_decode($om, true);
        if (!("\x70\x61\x73\163\167\x6f\x72\144" === $Kl["\x67\x72\x61\x6e\164\137\x74\x79\x70\145"])) {
            goto aA;
        }
        return $HM;
        aA:
        if (isset($HM["\x61\143\143\145\163\163\x5f\x74\x6f\153\145\156"])) {
            goto yE;
        }
        $cJ = "\111\156\166\141\x6c\151\x64\40\162\x65\163\x70\x6f\x6e\x73\145\x20\162\145\x63\145\151\x76\x65\x64\x20\146\x72\x6f\155\40\117\x41\x75\164\150\x20\120\162\157\x76\151\x64\x65\162\x2e\40\103\157\x6e\x74\141\x63\x74\40\x79\157\165\162\x20\141\x64\155\x69\156\151\163\x74\162\x61\164\157\162\40\146\157\x72\x20\155\x6f\x72\x65\40\x64\145\164\x61\x69\x6c\x73\x2e\x3c\142\162\76\74\x62\162\76\74\x73\164\x72\157\156\147\x3e\x52\x65\163\160\x6f\x6e\163\145\40\72\x20\74\x2f\163\x74\162\157\x6e\147\76\74\x62\x72\x3e" . $om;
        $Qc->handle_error($cJ);
        MO_Oauth_Debug::mo_oauth_log("\105\162\x72\x6f\x72\x20\167\x68\x69\154\x65\x20\146\145\x74\143\x68\151\156\x67\40\x74\x6f\x6b\x65\x6e\x3a\x20" . $cJ);
        echo esc_attr($cJ);
        exit;
        goto q5;
        yE:
        return $HM["\x61\x63\x63\x65\x73\163\x5f\x74\157\x6b\x65\156"];
        q5:
    }
    public function get_id_token($Bc, $Kl, $th, $ui)
    {
        global $Qc;
        $om = $this->get_token($Bc, $Kl, $th, $ui);
        $HM = json_decode($om, true);
        if (isset($HM["\x69\144\137\164\x6f\153\145\x6e"])) {
            goto xC;
        }
        $cJ = "\x49\x6e\x76\141\154\151\x64\x20\x72\145\x73\160\x6f\x6e\163\145\x20\162\x65\x63\145\x69\x76\x65\x64\x20\146\x72\x6f\155\x20\x4f\x70\145\156\x49\144\x20\x50\162\157\x76\151\144\x65\162\56\40\x43\x6f\156\x74\141\x63\x74\40\x79\x6f\165\x72\40\x61\144\155\151\x6e\151\163\164\162\x61\164\157\x72\x20\146\157\162\x20\155\157\x72\145\x20\x64\145\x74\141\x69\x6c\163\x2e\x3c\x62\162\76\74\x62\x72\76\x3c\x73\164\x72\x6f\156\x67\76\122\145\163\160\157\x6e\x73\x65\40\x3a\40\x3c\57\163\x74\162\157\156\x67\x3e\x3c\x62\x72\76" . $om;
        $Qc->handle_error($cJ);
        MO_Oauth_Debug::mo_oauth_log("\x45\162\x72\157\162\x20\x77\150\x69\x6c\145\40\146\x65\x74\x63\x68\151\156\147\40\151\144\137\164\157\x6b\x65\x6e\72\x20" . $cJ);
        echo esc_attr($cJ);
        exit;
        goto uH;
        xC:
        return $HM;
        uH:
    }
    public function get_resource_owner_from_id_token($GI)
    {
        global $Qc;
        $pk = explode("\56", $GI);
        if (!isset($pk[1])) {
            goto u0;
        }
        $Vg = $Qc->base64url_decode($pk[1]);
        if (!is_array(json_decode($Vg, true))) {
            goto Rz;
        }
        return json_decode($Vg, true);
        Rz:
        u0:
        $cJ = "\x49\156\166\x61\x6c\151\x64\40\162\145\x73\x70\157\x6e\163\x65\40\x72\145\143\145\x69\x76\145\144\x2e\74\x62\162\76\x3c\163\x74\x72\157\x6e\147\x3e\x69\144\137\164\157\x6b\145\156\x20\72\x20\74\57\163\x74\x72\x6f\x6e\x67\76" . $GI;
        $Qc->handle_error($cJ);
        MO_Oauth_Debug::mo_oauth_log("\x45\162\162\x6f\162\x20\x77\x68\x69\x6c\x65\40\146\145\x74\143\150\x69\x6e\147\x20\x72\145\163\x6f\165\x72\143\145\40\x6f\167\x6e\x65\x72\40\x66\x72\x6f\155\x20\x69\x64\40\x74\157\x6b\x65\156\x3a" . $cJ);
        echo esc_attr($cJ);
        exit;
    }
    public function get_resource_owner($e7, $HS)
    {
        global $Qc;
        $yc = array();
        $yc["\x41\165\x74\x68\x6f\162\151\x7a\141\164\x69\x6f\156"] = "\102\145\x61\x72\x65\162\40" . $HS;
        $yc = apply_filters("\155\x6f\137\145\x78\164\x65\x6e\144\137\x75\x73\145\162\151\x6e\146\x6f\137\160\x61\162\x61\155\x73", $yc, $e7);
        MO_Oauth_Debug::mo_oauth_log("\x52\145\x73\157\x75\x72\x63\x65\40\117\167\156\x65\x72\x20\105\x6e\x64\x70\157\151\x6e\164\40\75\x3e\x20" . $e7);
        MO_Oauth_Debug::mo_oauth_log("\122\145\x73\x6f\x75\x72\143\x65\40\117\x77\x6e\x65\162\x20\x72\x65\x71\x75\x65\163\x74\40\143\157\x6e\x74\x65\x6e\x74\x20\75\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log("\150\x65\x61\144\145\x72\163\x20\75\76");
        MO_Oauth_Debug::mo_oauth_log($yc);
        $e7 = apply_filters("\x6d\157\137\x6f\x61\165\x74\150\x5f\x75\163\x65\162\x69\x6e\146\x6f\137\x69\x6e\164\x65\162\x6e\x61\154", $e7);
        $om = wp_remote_post($e7, array("\155\145\x74\x68\157\x64" => "\x47\x45\124", "\x74\151\x6d\x65\157\x75\x74" => 45, "\x72\x65\144\151\x72\x65\143\164\151\157\x6e" => 5, "\150\x74\x74\160\166\145\x72\x73\x69\157\156" => "\61\56\60", "\x62\x6c\x6f\x63\153\x69\x6e\147" => true, "\x68\x65\x61\144\x65\162\163" => $yc, "\143\157\x6f\153\151\145\163" => array(), "\163\163\x6c\166\x65\x72\151\146\171" => false));
        $ec = $Qc->mo_oauth_client_get_option("\x6d\157\137\157\x61\165\x74\150\x5f\x63\165\162\x72\x65\156\x74\x5f\141\x70\160\154\151\x63\x61\x74\151\157\x6e");
        if (!($ec && is_object($ec))) {
            goto jD;
        }
        $Jl = $ec->get_app_config("\x67\x72\x6f\165\160\x64\145\x74\x61\151\x6c\x73\165\162\x6c");
        if (!(isset($Jl) && !empty($Jl))) {
            goto c4;
        }
        MO_Oauth_Debug::mo_oauth_log("\155\157\x20\x63\150\145\x63\153\x69\x6e\147\40\x47\x72\x6f\165\x70\40\165\x73\145\162\x20\145\156\144\160\157\151\x6e\x74\40\x63\157\x6e\146\x69\147\165\162\x65\144\56");
        if (!($e7 === $Jl && !isset($_COOKIE["\164\145\163\164\137\143\157\157\153\151\x65"]) || strpos($Jl, "\x61\160\151\x2e\143\x6c\145\x76\x65\162\x2e\143\157\155\57\166\63\x2e\x30\57\x75\163\x65\162\163") !== false)) {
            goto BD;
        }
        $HM = json_decode($om["\142\x6f\144\171"], true);
        if (!(is_wp_error($om) || isset($HM["\x65\x72\x72\157\162\x5f\144\x65\163\x63\162\151\160\x74\151\157\156"]) || isset($HM["\145\162\162\157\x72"]) || isset($HM["\155\x65\x73\x73\141\147\145"]))) {
            goto wC;
        }
        $GO = array();
        $GO["\105\x72\162\x6f\162\137\x66\162\157\x6d\137\x74\x68\x65\x5f\147\x72\x6f\x75\x70\137\165\x73\145\x72\x5f\x65\x6e\x64\160\x6f\x69\x6e\164"] = "\131\145\163";
        MO_Oauth_Debug::mo_oauth_log("\x45\x72\162\x6f\162\40\146\x72\x6f\x6d\40\107\162\157\x75\x70\x20\165\x73\x65\162\40\105\x6e\x64\x70\x6f\x69\x6e\x74\x3a\40\165\x73\x65\x72\x20\144\157\145\163\40\x6e\x6f\x74\x20\x68\141\166\x65\40\x72\145\161\165\x69\162\145\x64\x20\151\156\x66\157\x72\x6d\141\x74\x69\x6f\156\56");
        return $GO;
        wC:
        BD:
        c4:
        jD:
        if (!is_wp_error($om)) {
            goto mQ;
        }
        $Qc->handle_error($om->get_error_message());
        MO_Oauth_Debug::mo_oauth_log("\x45\x72\x72\157\x72\x20\146\x72\x6f\155\40\122\x65\163\157\x75\x72\143\145\x20\x45\x6e\144\x70\157\151\156\x74\x3a\x20" . $om->get_error_message());
        wp_die(wp_kses($om->get_error_message(), \mo_oauth_get_valid_html()));
        exit;
        mQ:
        $om = $om["\x62\157\144\x79"];
        if (is_array(json_decode($om, true))) {
            goto rp;
        }
        $Qc->handle_error("\x49\x6e\x76\141\x6c\x69\144\x20\x72\x65\x73\160\x6f\156\x73\145\40\162\x65\x63\x65\x69\166\x65\x64\x20\72\40" . $om);
        echo "\74\x73\164\162\x6f\156\x67\76\122\x65\163\160\157\156\163\145\40\72\x20\x3c\x2f\163\164\162\x6f\156\147\x3e\74\142\162\x3e";
        print_r($om);
        echo "\x3c\x62\x72\x3e\74\x62\162\76";
        MO_Oauth_Debug::mo_oauth_log("\x49\x6e\166\141\x6c\x69\x64\40\162\x65\x73\x70\x6f\x6e\163\145\x20\162\x65\x63\151\145\166\x65\144\x20\167\x68\151\x6c\145\x20\x66\x65\164\143\x68\151\156\x67\40\x72\145\x73\157\165\x72\x63\x65\x20\x6f\x77\x6e\145\162\40\x64\x65\164\141\x69\x6c\x73");
        exit("\x49\156\x76\x61\x6c\151\x64\x20\x72\x65\163\x70\x6f\156\x73\x65\40\162\145\x63\x65\x69\166\145\x64\56");
        rp:
        $HM = json_decode($om, true);
        if (!(strpos($e7, "\x61\160\151\56\143\154\145\166\145\x72\56\143\157\x6d") != false && isset($HM["\154\x69\156\x6b\x73"][1]["\165\162\151"]) && strpos($e7, $HM["\x6c\x69\156\x6b\163"][1]["\165\x72\x69"]) === false)) {
            goto xz;
        }
        $lc = $HM["\x6c\151\156\x6b\163"][1]["\x75\162\x69"];
        $gS = "\150\164\x74\x70\x73\x3a\57\57\141\160\151\x2e\x63\x6c\x65\166\x65\162\x2e\143\x6f\x6d" . $lc;
        $Qc->mo_oauth_client_update_option("\155\x6f\x5f\157\141\165\x74\150\137\x63\154\x69\145\x6e\x74\137\143\x6c\x65\166\145\x72\x5f\x75\163\145\x72\137\141\160\151", $gS);
        $HM = $this->get_resource_owner($gS, $HS);
        xz:
        if (isset($HM["\x65\162\x72\157\x72\x5f\x64\145\x73\x63\x72\151\160\164\x69\157\x6e"])) {
            goto qQ;
        }
        if (isset($HM["\x65\162\x72\x6f\162"])) {
            goto Cw;
        }
        goto ZX;
        qQ:
        $xR = "\x45\162\162\157\162\40\x66\162\x6f\x6d\x20\x52\x65\163\x6f\165\162\143\145\x20\x45\156\x64\160\x6f\x69\156\164\72\40" . $HM["\x65\x72\162\x6f\x72\x5f\144\x65\x73\143\162\151\x70\164\151\157\156"];
        $Qc->handle_error($HM["\145\162\162\157\162\x5f\x64\x65\x73\143\162\x69\160\164\151\157\156"]);
        MO_Oauth_Debug::mo_oauth_log($xR);
        do_action("\x6d\157\x5f\x72\145\144\x69\162\x65\143\164\x5f\x74\157\137\143\165\163\x74\157\155\x5f\x65\x72\162\157\162\x5f\160\x61\147\x65");
        exit(json_encode($HM["\x65\162\162\x6f\x72\137\144\145\x73\143\162\x69\x70\x74\151\157\x6e"]));
        goto ZX;
        Cw:
        $xR = "\x45\162\x72\x6f\162\x20\146\162\157\x6d\40\122\145\x73\157\165\x72\143\145\40\105\156\x64\160\x6f\x69\156\x74\72\x20" . $HM["\145\162\162\x6f\162"];
        $Qc->handle_error($HM["\145\x72\x72\157\x72"]);
        MO_Oauth_Debug::mo_oauth_log($xR);
        do_action("\x6d\157\x5f\162\145\x64\x69\162\145\143\164\137\164\157\x5f\x63\x75\163\x74\157\x6d\x5f\x65\162\162\157\x72\x5f\x70\x61\147\145");
        exit(json_encode($HM["\x65\x72\162\157\x72"]));
        ZX:
        return $HM;
    }
    public function get_response($QU)
    {
        $om = wp_remote_get($QU, array("\x6d\145\164\150\x6f\x64" => "\x47\105\x54", "\x74\151\x6d\x65\157\x75\x74" => 45, "\162\x65\144\x69\x72\145\143\x74\151\157\156" => 5, "\150\164\164\160\x76\145\162\163\151\157\x6e" => 1.0, "\x62\x6c\x6f\x63\153\x69\x6e\147" => true, "\150\x65\141\x64\x65\162\163" => array(), "\143\157\157\153\151\x65\163" => array(), "\163\163\154\x76\x65\162\x69\x66\x79" => false));
        if (!is_wp_error($om)) {
            goto yc;
        }
        MO_Oauth_Debug::mo_oauth_log($om->get_error_message());
        wp_die(wp_kses($om->get_error_message(), \mo_oauth_get_valid_html()));
        exit;
        yc:
        $om = $om["\x62\x6f\144\x79"];
        $HM = json_decode($om, true);
        if (isset($HM["\x65\x72\162\157\162\137\144\x65\163\x63\x72\151\x70\x74\151\x6f\156"])) {
            goto Lr;
        }
        if (isset($HM["\x65\x72\162\x6f\162"])) {
            goto KT;
        }
        goto LY;
        Lr:
        $Qc->handle_error($HM["\x65\x72\x72\157\162\x5f\x64\x65\163\x63\x72\x69\160\x74\151\157\156"]);
        MO_Oauth_Debug::mo_oauth_log($xR);
        do_action("\155\x6f\x5f\162\145\144\x69\x72\145\x63\x74\137\164\x6f\137\143\165\163\x74\x6f\x6d\x5f\x65\x72\162\157\162\x5f\160\141\x67\x65");
        goto LY;
        KT:
        $Qc->handle_error($HM["\145\162\162\x6f\162"]);
        MO_Oauth_Debug::mo_oauth_log($xR);
        do_action("\155\x6f\137\162\x65\144\151\x72\x65\143\164\137\164\x6f\137\x63\x75\x73\x74\x6f\x6d\137\145\x72\x72\x6f\162\137\160\x61\x67\145");
        LY:
        return $HM;
    }
    private function handle_error($cJ, $Kl)
    {
        global $Qc;
        if (!($Kl["\147\x72\x61\x6e\x74\x5f\x74\x79\160\145"] === "\x70\x61\x73\163\x77\x6f\162\x64")) {
            goto W4;
        }
        $Br = $Qc->get_current_url();
        $Br = apply_filters("\155\x6f\x5f\x6f\141\165\x74\150\x5f\x77\x6f\157\x63\157\x6d\155\x65\x72\143\145\137\x63\x68\145\143\x6b\x6f\x75\164\137\143\157\x6d\x70\141\164\151\142\151\x6c\x69\x74\171", $Br);
        if ($Br != '') {
            goto Qj;
        }
        return;
        goto xN;
        Qj:
        $Br = "\x3f\x6f\x70\x74\151\x6f\x6e\x3d\x65\162\162\157\162\155\141\x6e\x61\147\x65\x72\x26\145\x72\x72\157\162\75" . \base64_encode($cJ);
        MO_Oauth_Debug::mo_oauth_log("\105\162\x72\157\162\x3a\40" . $cJ);
        wp_die($cJ);
        exit;
        xN:
        W4:
        MO_Oauth_Debug::mo_oauth_log("\105\x72\x72\157\x72\72\x20" . $cJ);
        exit($cJ);
    }
}
