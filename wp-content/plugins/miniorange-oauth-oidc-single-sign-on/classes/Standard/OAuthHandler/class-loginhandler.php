<?php


namespace MoOauthClient\Standard;

use MoOauthClient\LoginHandler as FreeLoginHandler;
use MoOauthClient\Config;
use MoOauthClient\StorageManager;
use MoOauthClient\MO_Oauth_Debug;
class LoginHandler extends FreeLoginHandler
{
    public $config;
    public function handle_group_test_conf($Lc = array(), $Eu = array(), $HS = '', $t7 = false, $VE = false)
    {
        global $Qc;
        MO_Oauth_Debug::mo_oauth_log("\107\162\x6f\165\x70\40\x75\x73\145\x72\x20\x65\x6e\x64\160\157\x69\x6e\164\x20\x63\157\156\146\x69\147\165\162\145\144\56");
        $Qc->update_test_config_result($Eu["\x75\x6e\151\161\165\x65\x5f\141\160\x70\151\x64"], $Lc);
        $this->render_test_config_output($Lc, false);
        if (!(!isset($Eu["\147\162\x6f\165\160\x64\x65\x74\x61\151\x6c\163\x75\162\x6c"]) || '' === $Eu["\x67\162\x6f\x75\160\144\145\164\x61\x69\x6c\x73\x75\162\x6c"])) {
            goto zE9;
        }
        return;
        zE9:
        $qr = [];
        $Qa = $Eu["\x67\x72\157\165\x70\144\145\x74\141\151\x6c\x73\165\162\154"];
        if (!($VE === true)) {
            goto bA4;
        }
        setcookie("\164\145\x73\x74\137\143\x6f\x6f\153\151\x65", true, time() + 3600, "\x2f");
        bA4:
        if (!(strpos($Qa, "\x61\x70\151\56\143\x6c\x65\x76\145\162\x2e\143\x6f\x6d") != false && isset($Lc["\x64\141\164\141"]["\x69\x64"]))) {
            goto HQz;
        }
        $Qa = str_replace("\x75\163\x65\x72\x69\x64", $Lc["\x64\141\x74\141"]["\151\x64"], $Qa);
        HQz:
        if (!(strpos($Qa, "\145\x6e\x72\157\x6c\x6c\x6d\x65\x6e\164\x73") !== false)) {
            goto C7k;
        }
        if (!has_filter("\155\x6f\x5f\147\x65\164\x5f\x63\x6c\x61\x73\163\154\x69\x6e\x6b\137\x67\x72\x6f\x75\160\x5f\x75\x72\154")) {
            goto kLX;
        }
        MO_Oauth_Debug::mo_oauth_log("\106\157\x75\156\x64\40\143\154\x61\x73\x73\154\x69\156\x6b\40\x41\144\x64\55\x6f\x6e\40" . $Qa);
        $Qa = apply_filters("\x6d\157\137\x67\x65\164\x5f\x63\154\x61\163\x73\154\151\156\153\x5f\x67\x72\157\x75\x70\x5f\165\x72\x6c", $Lc);
        $HS = apply_filters("\x6d\x6f\x5f\x67\x65\164\x5f\143\x6c\x61\x73\x73\x6c\151\156\x6b\x5f\141\143\143\145\x73\163\x5f\164\x6f\153\145\156", $Lc);
        kLX:
        C7k:
        if (!has_filter("\155\x6f\137\157\141\x75\x74\150\x5f\x6d\x6f\x64\151\x66\171\x5f\147\x72\157\165\160\165\x73\145\x72\x69\x6e\146\x6f\x5f\x64\171\x61\x6d\x69\143\141\154\154\x79")) {
            goto oXF;
        }
        $Qa = apply_filters("\x6d\x6f\x5f\157\x61\x75\x74\150\137\155\x6f\144\x69\x66\171\137\x67\162\x6f\165\x70\x75\163\145\x72\x69\156\146\x6f\137\144\171\141\155\x69\143\141\x6c\154\171", $Lc, $Eu, $Qa);
        oXF:
        MO_Oauth_Debug::mo_oauth_log("\x47\x72\x6f\165\x70\x20\x44\145\x74\141\151\154\x73\x20\x55\122\114\x3a\x20" . $Qa);
        if (!('' === $HS)) {
            goto JqO;
        }
        if (has_filter("\x6d\157\x5f\157\141\165\164\150\137\x63\146\141\137\x67\x72\x6f\x75\160\x5f\x64\x65\164\141\x69\x6c\x73")) {
            goto bPD;
        }
        MO_Oauth_Debug::mo_oauth_log("\x41\x63\x63\x65\163\163\x20\x54\157\x6b\145\156\x20\105\x6d\160\164\171");
        return;
        bPD:
        JqO:
        if (!('' !== $Qa)) {
            goto kTM;
        }
        if (has_filter("\155\x6f\x5f\157\x61\165\x74\150\137\143\x66\141\x5f\147\162\x6f\x75\160\x5f\144\145\x74\x61\x69\154\163")) {
            goto GzS;
        }
        if (has_filter("\x6d\157\137\157\x61\165\x74\x68\137\147\162\x6f\165\x70\x5f\x64\145\x74\x61\x69\x6c\x73")) {
            goto sz1;
        }
        if (has_filter("\155\x6f\137\x6f\141\165\164\150\x5f\162\141\x76\x65\x6e\137\x67\162\157\x75\x70\x5f\x64\x65\x74\x61\x69\154\163")) {
            goto gAc;
        }
        if (has_filter("\x6d\157\x5f\157\141\x75\164\150\x5f\x6e\x6f\166\151\x61\155\163\137\147\162\x6f\x75\x70\137\144\145\x74\x61\x69\x6c\163")) {
            goto K80;
        }
        $qr = $this->oauth_handler->get_resource_owner($Qa, $HS);
        goto abI;
        K80:
        $qr = apply_filters("\155\157\137\x6f\x61\165\164\150\137\x6e\x6f\166\x69\141\x6d\x73\x5f\147\162\x6f\165\x70\x5f\144\x65\x74\x61\x69\x6c\x73", $Lc, $Qa);
        abI:
        goto rgS;
        gAc:
        $qr = apply_filters("\155\x6f\x5f\x6f\x61\165\x74\x68\137\x72\x61\x76\145\156\137\147\162\157\x75\160\137\144\x65\164\141\x69\154\163", $Lc["\x65\155\141\x69\154"], $Qa, $HS, $Eu, $t7);
        rgS:
        goto Fu8;
        sz1:
        $qr = apply_filters("\155\157\137\x6f\141\x75\164\150\x5f\147\x72\157\165\160\137\144\x65\164\x61\x69\x6c\x73", $Qa, $HS, $Eu, $t7);
        Fu8:
        goto ObV;
        GzS:
        MO_Oauth_Debug::mo_oauth_log("\x46\x65\x74\143\x68\151\156\147\40\x43\x46\x41\40\x47\x72\x6f\165\x70\x2e\x2e");
        $qr = apply_filters("\x6d\x6f\x5f\x6f\x61\x75\x74\150\x5f\x63\x66\x61\x5f\147\162\x6f\x75\x70\x5f\x64\x65\x74\141\151\154\x73", $Lc, $Qa, $HS, $Eu, $t7);
        ObV:
        MO_Oauth_Debug::mo_oauth_log("\x47\162\x6f\165\x70\40\104\x65\164\x61\x69\x6c\163\40\75\76\40");
        MO_Oauth_Debug::mo_oauth_log($qr);
        $ZZ = $Qc->mo_oauth_client_get_option("\x6d\157\x5f\x6f\x61\165\x74\150\137\x61\164\164\162\137\156\x61\x6d\x65\x5f\154\151\163\x74" . $Eu["\141\160\x70\x49\x64"]);
        $tp = [];
        $Co = $this->custom_merge_recursive_array($Lc, $qr);
        $Kh = $this->dropdownattrmapping('', $Co, $tp);
        $Qc->mo_oauth_client_update_option("\x6d\157\x5f\157\x61\165\x74\x68\x5f\141\x74\x74\x72\x5f\x6e\x61\155\145\137\x6c\x69\x73\164" . $Eu["\165\156\151\x71\165\x65\137\x61\160\x70\x69\x64"], $Kh);
        $Qc->update_test_config_result($Eu["\165\156\151\161\x75\x65\x5f\141\x70\x70\151\144"], $Co);
        if (!($VE && '' !== $VE)) {
            goto uP1;
        }
        if (!(is_array($qr) && !empty($qr))) {
            goto Krf;
        }
        $this->render_test_config_output($qr, true);
        Krf:
        return;
        uP1:
        kTM:
    }
    public function handle_group_user_info($Lc, $Eu, $HS)
    {
        MO_Oauth_Debug::mo_oauth_log("\x47\x72\157\165\x70\40\165\x73\145\162\40\x65\156\144\x70\x6f\x69\156\x74\40\143\157\x6e\146\151\x67\165\x72\145\x64\56");
        if (!(!isset($Eu["\x67\x72\x6f\165\160\x64\145\x74\141\151\154\x73\165\x72\154"]) || '' === $Eu["\x67\x72\x6f\x75\160\144\x65\164\141\x69\x6c\163\165\162\x6c"])) {
            goto Ki1;
        }
        return $Lc;
        Ki1:
        $Qa = $Eu["\147\x72\157\165\160\144\145\x74\x61\151\x6c\163\165\162\154"];
        if (!(strpos($Qa, "\x61\160\151\56\x63\154\145\x76\145\162\56\x63\x6f\x6d") != false && isset($Lc["\144\x61\164\x61"]["\x69\x64"]))) {
            goto u8g;
        }
        $Qa = str_replace("\165\163\145\162\151\144", $Lc["\x64\x61\x74\141"]["\151\x64"], $Qa);
        u8g:
        if (!(strpos($Qa, "\x65\156\x72\157\154\x6c\x6d\145\156\164\163") !== false)) {
            goto ams;
        }
        if (!has_filter("\x6d\157\x5f\x67\145\164\137\x63\154\141\163\163\x6c\x69\x6e\153\x5f\x67\x72\157\x75\x70\137\165\162\154")) {
            goto hMw;
        }
        MO_Oauth_Debug::mo_oauth_log("\x46\157\x75\156\x64\x20\143\154\x61\x73\x73\x6c\x69\156\153\x20\x41\x64\x64\55\157\x6e\40" . $Qa);
        $Qa = apply_filters("\155\157\137\x67\145\x74\137\x63\154\141\x73\x73\154\151\156\153\137\x67\x72\157\165\x70\x5f\165\162\154", $Lc);
        $HS = apply_filters("\155\x6f\137\147\145\164\x5f\143\x6c\x61\x73\163\x6c\x69\156\153\x5f\x61\x63\x63\x65\x73\163\137\164\157\153\x65\156", $Lc);
        hMw:
        ams:
        if (!has_filter("\x6d\157\137\157\141\x75\164\x68\x5f\x6d\x6f\144\x69\x66\x79\x5f\x67\x72\157\x75\x70\x75\163\x65\162\151\x6e\146\x6f\137\x64\171\x61\x6d\151\x63\x61\154\x6c\x79")) {
            goto v2F;
        }
        $Qa = apply_filters("\155\157\x5f\x6f\x61\165\x74\x68\x5f\155\x6f\144\x69\146\171\137\147\x72\157\x75\x70\165\x73\x65\162\151\x6e\146\157\137\144\171\x61\x6d\x69\x63\141\x6c\x6c\171", $Lc, $Eu, $Qa);
        v2F:
        if (!('' === $HS)) {
            goto JW7;
        }
        return $Lc;
        JW7:
        $qr = array();
        if (!('' !== $Qa)) {
            goto r4X;
        }
        if (has_filter("\155\157\x5f\157\x61\x75\x74\150\x5f\143\146\x61\137\x67\162\157\165\160\137\144\145\x74\141\x69\x6c\x73")) {
            goto RK1;
        }
        if (has_filter("\155\157\x5f\x6f\x61\x75\x74\150\137\147\x72\157\165\160\137\x64\x65\164\141\x69\x6c\x73")) {
            goto wpe;
        }
        if (has_filter("\155\157\137\x6f\141\165\x74\150\x5f\x72\x61\x76\145\x6e\137\147\162\157\165\x70\137\144\x65\164\x61\x69\154\163")) {
            goto kds;
        }
        if (has_filter("\x6d\x6f\x5f\x6f\141\x75\164\x68\137\x6e\157\166\151\141\x6d\x73\137\147\x72\x6f\165\160\137\x64\x65\164\141\x69\154\x73")) {
            goto Byj;
        }
        $qr = $this->oauth_handler->get_resource_owner($Qa, $HS);
        goto fQg;
        Byj:
        $qr = apply_filters("\x6d\157\x5f\x6f\x61\165\164\150\137\x6e\x6f\166\151\x61\155\x73\137\x67\162\x6f\165\x70\137\144\145\164\141\151\x6c\163", $Lc, $Qa);
        fQg:
        goto ryA;
        kds:
        $qr = apply_filters("\155\x6f\137\x6f\x61\165\x74\x68\137\162\141\166\145\x6e\137\147\x72\157\165\x70\137\144\145\x74\x61\151\154\163", $Lc["\145\155\x61\x69\x6c"], $Qa, $HS, $Eu, $t7);
        ryA:
        goto Jwo;
        wpe:
        $qr = apply_filters("\155\157\x5f\157\x61\165\x74\x68\x5f\x67\x72\x6f\x75\160\x5f\x64\145\164\x61\x69\154\x73", $Qa, $HS, $Eu);
        Jwo:
        goto sdM;
        RK1:
        MO_Oauth_Debug::mo_oauth_log("\106\x65\x74\143\150\x69\156\x67\x20\x43\x46\101\40\107\x72\x6f\165\160\x2e\56");
        $qr = apply_filters("\155\157\x5f\x6f\x61\165\x74\x68\137\x63\146\141\137\x67\x72\157\165\160\x5f\x64\x65\164\141\x69\x6c\163", $Lc, $Qa, $HS, $Eu, $t7);
        sdM:
        r4X:
        MO_Oauth_Debug::mo_oauth_log("\107\x72\157\165\160\40\x44\x65\x74\x61\x69\154\163\40\x3d\76\x20");
        MO_Oauth_Debug::mo_oauth_log($qr);
        if (!(is_array($qr) && count($qr) > 0)) {
            goto YEg;
        }
        $Lc = $this->custom_merge_recursive_array($Lc, $qr);
        YEg:
        MO_Oauth_Debug::mo_oauth_log("\122\x65\x73\157\x75\162\x63\x65\x20\117\x77\x6e\145\x72\40\x41\146\164\x65\162\40\x6d\145\x72\147\151\156\x67\x20\167\x69\164\150\40\107\162\157\165\x70\40\x64\x65\164\x69\141\x6c\163\x20\75\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log($Lc);
        return $Lc;
    }
    function custom_merge_recursive_array($RK, $pE)
    {
        function merge_recursive_unique($RK, $pE)
        {
            $gV = [];
            $F6 = array_unique(array_merge(array_keys($RK), array_keys($pE)));
            foreach ($F6 as $Rf) {
                if (isset($RK[$Rf]) && isset($pE[$Rf])) {
                    goto wZJ;
                }
                if (isset($RK[$Rf])) {
                    goto wSy;
                }
                $gV[$Rf] = $pE[$Rf];
                goto CvQ;
                wZJ:
                if (is_array($RK[$Rf]) || is_array($pE[$Rf])) {
                    goto VRm;
                }
                if ($RK[$Rf] === $pE[$Rf]) {
                    goto Ohv;
                }
                $gV[$Rf] = array_unique([$RK[$Rf], $pE[$Rf]]);
                if (!(count($gV[$Rf]) === 1)) {
                    goto vfG;
                }
                $gV[$Rf] = $gV[$Rf][0];
                vfG:
                goto QyI;
                Ohv:
                $gV[$Rf] = $RK[$Rf];
                QyI:
                goto BFw;
                VRm:
                $gV[$Rf] = merge_recursive_unique((array) $RK[$Rf], (array) $pE[$Rf]);
                BFw:
                goto CvQ;
                wSy:
                $gV[$Rf] = $RK[$Rf];
                CvQ:
                jEA:
            }
            KZa:
            return $gV;
        }
        return merge_recursive_unique($RK, $pE);
    }
    public function mo_oauth_client_map_default_role($Ec, $Eu)
    {
        MO_Oauth_Debug::mo_oauth_log("\117\156\x6c\x79\40\x64\x65\146\x61\165\x6c\164\x20\x72\x6f\154\145\x20\155\x61\160\160\145\x64");
        $M0 = new \WP_User($Ec);
        if (!(isset($Eu["\145\x6e\141\x62\x6c\145\x5f\x72\x6f\x6c\145\x5f\x6d\141\160\160\151\156\147"]) && !boolval($Eu["\145\x6e\x61\x62\x6c\145\x5f\162\157\x6c\145\137\155\141\160\x70\151\x6e\x67"]))) {
            goto ocm;
        }
        $M0->set_role('');
        return;
        ocm:
        if (!(isset($Eu["\x5f\155\x61\x70\x70\x69\156\x67\137\166\x61\x6c\x75\x65\x5f\x64\x65\x66\x61\x75\x6c\x74"]) && '' !== $Eu["\x5f\x6d\x61\x70\160\x69\156\147\x5f\x76\141\154\x75\145\x5f\144\x65\x66\x61\x75\154\x74"])) {
            goto f6s;
        }
        $P3 = explode("\54", $Eu["\x5f\155\x61\x70\160\x69\156\x67\137\166\141\x6c\x75\x65\x5f\144\145\x66\x61\165\x6c\x74"]);
        $vk = 0;
        foreach ($P3 as $nJ) {
            if (!(0 === $vk)) {
                goto bNA;
            }
            $M0->set_role('');
            bNA:
            $nJ = trim($nJ);
            $M0->add_role($nJ);
            $vk++;
            WV7:
        }
        AN2:
        f6s:
    }
    public function handle_sso($mu, $Eu, $Lc, $P2, $q_, $aB = false)
    {
        global $Qc;
        $ww = new StorageManager($P2);
        do_action("\155\157\137\x6f\x61\165\x74\x68\x5f\x6c\x69\x6e\153\x5f\x64\x69\163\143\157\162\144\x5f\x61\x63\x63\157\x75\x6e\164", $ww, $Lc);
        $Qg = isset($Eu["\165\x73\x65\x72\x6e\141\x6d\145\x5f\x61\164\x74\x72"]) ? $Eu["\165\x73\x65\162\156\141\155\x65\x5f\x61\164\164\162"] : '';
        $up = isset($Eu["\x65\155\141\151\x6c\137\141\x74\164\x72"]) ? $Eu["\x65\x6d\141\151\x6c\137\x61\x74\x74\x72"] : '';
        $TV = isset($Eu["\146\151\x72\x73\x74\x6e\141\x6d\x65\137\x61\164\164\162"]) ? $Eu["\x66\x69\x72\163\164\156\141\155\145\x5f\141\164\x74\x72"] : '';
        $li = isset($Eu["\x6c\141\163\x74\156\x61\x6d\x65\137\141\164\x74\x72"]) ? $Eu["\154\141\x73\164\156\141\x6d\x65\137\x61\164\x74\x72"] : '';
        $vZ = isset($Eu["\144\151\163\160\154\x61\x79\137\x61\x74\164\162"]) ? $Eu["\x64\x69\x73\x70\x6c\x61\x79\x5f\141\x74\x74\162"] : '';
        $U_ = $Qc->getnestedattribute($Lc, $Qg);
        $Rd = $Qc->getnestedattribute($Lc, $up);
        $EC = $Qc->getnestedattribute($Lc, $TV);
        $pC = $Qc->getnestedattribute($Lc, $li);
        $Ct = $U_;
        $this->config = $Qc->mo_oauth_client_get_option("\x6d\x6f\x5f\157\141\165\164\x68\137\143\154\x69\145\156\x74\x5f\x63\x6f\x6e\146\x69\x67");
        $this->config = !$this->config || empty($this->config) ? array() : $this->config->get_current_config();
        $a2 = isset($this->config["\141\x63\x74\x69\x76\141\x74\x65\x5f\x75\x73\145\x72\x5f\x61\156\x61\x6c\x79\164\x69\143\163"]) ? $this->config["\x61\143\x74\151\166\x61\164\x65\137\165\x73\145\162\x5f\x61\156\x61\x6c\171\164\151\143\x73"] : 0;
        $current_user = wp_get_current_user();
        if (!($current_user->ID !== 0)) {
            goto b1o;
        }
        do_action("\155\157\x5f\x6f\x61\x75\x74\150\137\x64\151\x73\x63\x6f\x72\x64\x5f\146\x6c\157\x77\137\x68\x61\156\144\x6c\145", $current_user, $q_, $Lc);
        do_action("\155\157\x5f\157\x61\x75\164\x68\x5f\x6c\157\x67\147\145\144\137\x69\156\x5f\x75\163\x65\x72\x5f\x74\x61\147\x5f\165\160\x64\x61\164\x65", $current_user, $q_, $Lc);
        $Em = get_option("\155\157\x5f\x64\162\155\137\x73\x79\156\x63\x5f\162\145\x64\x69\x72\145\143\164");
        if (!(isset($Em) && $Em)) {
            goto fn6;
        }
        wp_redirect($Em);
        exit;
        fn6:
        b1o:
        if (empty($vZ)) {
            goto Bn9;
        }
        switch ($vZ) {
            case "\106\x4e\x41\x4d\105":
                $Ct = $EC;
                goto IC7;
            case "\114\116\x41\x4d\x45":
                $Ct = $pC;
                goto IC7;
            case "\125\123\105\122\116\101\x4d\x45":
                $Ct = $U_;
                goto IC7;
            case "\106\116\x41\x4d\x45\137\114\116\101\x4d\105":
                $Ct = $EC . "\x20" . $pC;
                goto IC7;
            case "\x4c\x4e\101\115\x45\137\106\x4e\101\x4d\x45":
                $Ct = $pC . "\40" . $EC;
            default:
                goto IC7;
        }
        PZZ:
        IC7:
        Bn9:
        if (!empty($U_)) {
            goto Ahw;
        }
        MO_Oauth_Debug::mo_oauth_log("\125\163\x65\162\156\x61\x6d\145\x20\72\40" . $U_);
        $this->check_status(array("\x6d\163\147" => "\x55\163\145\162\156\141\x6d\145\40\156\157\164\x20\x72\145\x63\145\x69\166\x65\x64\56\x20\x43\150\145\x63\x6b\x20\x79\157\x75\162\40\74\163\164\162\157\156\x67\76\x41\164\164\x72\x69\142\x75\164\145\40\115\141\160\160\151\x6e\147\x3c\x2f\163\164\162\157\156\147\x3e\40\x63\x6f\156\146\151\x67\x75\162\x61\x74\151\x6f\156\56", "\x63\157\144\145" => "\x55\116\101\x4d\x45", "\163\164\141\x74\x75\x73" => false, "\141\160\160\x6c\151\x63\x61\164\x69\157\156" => $mu, "\145\155\141\151\x6c" => '', "\x75\163\x65\x72\x6e\141\155\x65" => ''), $a2);
        Ahw:
        if (!(!empty($Rd) && false === strpos($Rd, "\x40"))) {
            goto MSb;
        }
        $this->check_status(array("\x6d\163\147" => "\115\x61\x70\160\x65\x64\40\x45\x6d\x61\151\x6c\x20\x61\x74\164\x72\x69\142\165\164\145\40\x64\x6f\x65\x73\x20\x6e\157\164\x20\143\x6f\x6e\164\x61\x69\x6e\40\166\x61\x6c\x69\144\40\145\x6d\141\151\x6c\56", "\x63\x6f\x64\145" => "\x45\115\x41\x49\114", "\x73\164\141\x74\x75\x73" => false, "\x61\x70\160\154\151\143\141\x74\151\157\x6e" => $mu, "\x63\154\x69\145\156\x74\x5f\x69\160" => $Qc->get_client_ip(), "\145\x6d\x61\x69\154" => $Rd, "\x75\x73\145\x72\156\x61\155\145" => $U_), $a2);
        MSb:
        if (!is_multisite()) {
            goto lOa;
        }
        $blog_id = $ww->get_value("\x62\154\157\x67\x5f\x69\144");
        switch_to_blog($blog_id);
        do_action("\x6d\x6f\137\157\141\165\x74\x68\x5f\143\x6c\x69\x65\156\x74\x5f\143\x6f\156\143\x6f\x72\x64\x5f\162\x65\x73\164\162\x69\x63\x74\137\154\x6f\x67\151\156", $Eu, $Lc, $blog_id);
        lOa:
        if (!has_action("\155\x6f\137\x6f\x61\165\164\150\137\143\154\151\145\x6e\x74\x5f\163\141\166\145\137\165\163\x65\162\x5f\x69\x6e\x5f\x73\x65\x73\163\151\157\156")) {
            goto rdb;
        }
        do_action("\x6d\157\137\x6f\141\x75\x74\x68\137\x63\x6c\x69\145\156\x74\137\163\141\166\x65\137\x75\x73\145\x72\137\151\156\137\163\145\x73\x73\151\x6f\156", array("\141\160\x70\x5f\x63\157\156\x66\151\x67" => $Eu, "\163\164\x6f\x72\x61\x67\x65\137\x6d\x61\x6e\141\x67\x65\162" => $ww, "\x72\x65\163\157\x75\162\143\x65\x5f\x6f\167\x6e\x65\x72" => $Lc, "\165\x73\145\x72\156\x61\x6d\145" => $U_));
        rdb:
        do_action("\x6d\157\137\x6f\x61\165\x74\x68\x5f\162\x65\163\164\x72\151\143\164\137\x65\x6d\141\151\x6c\163", $Rd, $this->config);
        if (!has_filter("\x6d\157\137\157\141\x75\x74\x68\137\x6d\157\x64\x69\146\171\137\165\163\145\162\x6e\141\x6d\x65\137\x61\x74\x74\162")) {
            goto WFB;
        }
        $U_ = apply_filters("\155\x6f\x5f\157\x61\165\164\150\137\155\157\144\x69\146\171\137\x75\x73\145\x72\x6e\141\155\x65\137\141\164\164\x72", $Lc);
        WFB:
        if (!has_filter("\155\157\x5f\157\x61\165\164\x68\137\x63\x68\145\x63\x6b\137\x75\x73\145\162\x5f\141\165\x74\150\157\162\x69\x73\x65\144")) {
            goto Gj7;
        }
        $U_ = apply_filters("\155\x6f\x5f\x6f\x61\x75\164\150\137\143\150\x65\x63\x6b\x5f\165\x73\145\162\x5f\141\165\x74\150\157\162\x69\x73\x65\144", $Lc, $U_);
        Gj7:
        if (!has_action("\x6d\157\x5f\x67\x75\x65\163\164\137\154\157\x67\151\156")) {
            goto r1N;
        }
        $kx = '';
        $Lr["\x69\144\160\x5f\156\x61\155\x65"] = $mu;
        $Lr["\x64\151\x73\160\x6c\x61\171\x5f\x6e\141\155\145"] = $Ct;
        $Lr["\145\155\141\151\x6c"] = $Rd;
        do_action("\155\x6f\x5f\147\165\x65\163\164\x5f\154\x6f\x67\151\x6e", $U_, $kx, $Lr);
        r1N:
        $user = get_user_by("\x6c\x6f\x67\151\156", $U_);
        $tb = isset($Eu["\141\154\154\157\167\137\144\x75\x70\154\x69\x63\141\x74\145\x5f\x65\x6d\141\x69\x6c\163"]) ? true : false;
        if ($user) {
            goto T4t;
        }
        if (!(!$tb || $tb && !$Eu["\x61\154\x6c\157\167\137\x64\x75\x70\154\151\143\141\164\145\137\x65\x6d\141\151\x6c\163"])) {
            goto aaF;
        }
        $user = get_user_by("\x65\x6d\141\x69\x6c", $Rd);
        aaF:
        T4t:
        $Ec = $user ? $user->ID : 0;
        $ZL = 0 === $Ec;
        if (!has_filter("\x6d\157\137\x6f\141\165\164\x68\137\x67\x65\164\x5f\x75\x73\x65\x72\137\142\x79\137\145\x6d\x61\x69\x6c")) {
            goto Ah6;
        }
        $user = apply_filters("\155\157\x5f\x6f\x61\165\x74\150\x5f\x67\145\x74\137\165\163\145\162\137\142\x79\137\145\155\x61\x69\x6c", $U_, $Rd);
        Ah6:
        if (!has_filter("\155\157\137\x6f\141\x75\164\150\137\x63\150\x65\x63\153\x5f\165\163\145\162\x5f\142\x79\137\x65\155\x61\151\x6c")) {
            goto SVT;
        }
        $ZL = apply_filters("\155\157\x5f\x6f\x61\165\164\150\137\143\x68\x65\x63\153\x5f\x75\163\x65\x72\x5f\142\171\137\145\x6d\141\x69\154", $U_, $Rd);
        SVT:
        $Ec = $user ? $user->ID : 0;
        if (!(isset($Eu["\x61\165\x74\x6f\143\162\145\x61\x74\145\165\163\145\x72\163"]) && 1 !== intval($Eu["\141\x75\x74\x6f\x63\x72\145\141\164\x65\165\163\145\162\x73"]))) {
            goto QYY;
        }
        $blog_id = 1;
        $MP = apply_filters("\x6d\157\137\157\141\x75\x74\x68\x5f\x63\154\x69\145\156\164\x5f\x64\151\x73\141\x62\154\145\137\x61\x75\x74\x6f\x5f\143\162\x65\x61\x74\x65\x5f\165\163\x65\162\x73\x5f\x66\157\162\137\x73\160\145\x63\x69\x66\151\143\x5f\x69\x64\160", $Ec, $blog_id, $this->config, $Eu);
        $this->config = $MP[0];
        $Eu = $MP[1];
        QYY:
        if (!(!(isset($this->config["\x61\165\164\x6f\x5f\162\145\x67\x69\163\164\x65\162"]) && 1 === intval($this->config["\141\165\164\157\137\x72\x65\x67\151\x73\164\x65\162"])) && $ZL)) {
            goto uyT;
        }
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\147\x69\163\164\162\141\164\151\x6f\x6e\x20\x69\x73\x20\x64\151\x73\x61\142\x6c\145\144\40\146\157\x72\x20\164\x68\x69\163\40\x73\151\x74\x65\x2e\40\x50\154\x65\x61\x73\145\40\143\x68\145\x63\x6b\40\x41\165\164\x6f\40\x72\x65\147\x69\x73\x74\145\162\40\x75\x73\145\x72\40\163\145\164\164\151\x6e\x67\163\x2e\40");
        $this->check_status(array("\155\x73\147" => "\x52\145\x67\151\x73\x74\162\141\164\x69\x6f\x6e\x20\x69\x73\40\x64\x69\163\x61\142\x6c\x65\144\40\146\x6f\162\40\x74\150\x69\x73\x20\x73\x69\x74\145\56\40\120\154\x65\x61\x73\x65\40\143\157\156\x74\141\143\x74\40\x79\x6f\x75\x72\40\x61\x64\x6d\x69\x6e\151\x73\164\x72\x61\164\x6f\x72", "\x63\x6f\x64\145" => "\122\x45\107\x49\x53\124\x52\101\x54\111\x4f\x4e\x5f\104\111\123\101\102\x4c\x45\x44", "\x73\164\141\x74\x75\163" => false, "\x61\160\160\154\151\x63\x61\x74\x69\157\156" => $mu, "\143\x6c\151\145\x6e\x74\x5f\151\x70" => $Qc->get_client_ip(), "\x65\155\141\x69\x6c" => $Rd, "\x75\163\x65\162\156\x61\x6d\145" => $U_), $a2);
        uyT:
        if (!$ZL) {
            goto ywz;
        }
        $Fh = 10;
        $GM = false;
        $Dj = false;
        $vV = apply_filters("\155\157\137\157\141\x75\x74\150\137\x70\141\163\163\x77\157\x72\144\137\x70\157\x6c\151\x63\171\x5f\155\x61\x6e\141\x67\x65\x72", $Fh);
        if (!is_array($vV)) {
            goto rny;
        }
        $Fh = intval($vV["\160\x61\x73\x73\167\157\x72\x64\x5f\154\145\x6e\147\164\150"]);
        $GM = $vV["\x73\x70\145\143\x69\x61\x6c\137\143\150\x61\x72\x61\x63\x74\x65\x72\x73"];
        $Dj = $vV["\x65\x78\164\x72\x61\x5f\163\x70\145\143\x69\141\154\x5f\x63\x68\141\162\x61\143\x74\145\x72\x73"];
        rny:
        $kw = wp_generate_password($Fh, $GM, $Dj);
        $fc = get_user_by("\145\x6d\141\151\x6c", $Rd);
        if (!$fc) {
            goto Y9g;
        }
        add_filter("\160\162\x65\x5f\165\x73\145\162\x5f\x65\155\x61\x69\154", array($this, "\163\x6b\x69\160\137\x65\x6d\x61\151\154\137\145\170\151\x73\164"), 30);
        Y9g:
        $U_ = apply_filters("\155\x6f\137\157\141\165\164\x68\137\147\145\x74\137\x75\163\x65\x72\156\141\155\145\137\x77\x69\x74\150\137\160\x6f\x73\x74\146\151\x78\137\141\x64\x64\x65\144", $U_, $Rd);
        $Ec = wp_create_user($U_, $kw, $Rd);
        if (!is_wp_error($Ec)) {
            goto FNF;
        }
        MO_Oauth_Debug::mo_oauth_log("\105\x72\162\x6f\x72\40\143\162\x65\x61\164\151\x6e\147\40\x57\x50\40\165\163\x65\x72");
        wp_die("\x3c\x62\76\x45\162\x72\157\x72\72\x3c\x2f\x62\x3e\x20\125\x73\145\162\x6e\141\x6d\x65\x20\143\x6f\156\164\141\x69\156\163\40\163\160\145\143\x69\x61\x6c\40\x63\x68\141\x72\141\x63\164\145\x72\163\56\x20\x50\154\x65\141\163\x65\40\143\x6f\156\x74\x61\143\x74\x20\x79\x6f\x75\x72\x20\x61\x64\155\151\x6e\151\163\164\162\141\164\x6f\162\x2e");
        goto Mdp;
        FNF:
        MO_Oauth_Debug::mo_oauth_log("\x4e\145\x77\x20\x75\163\145\162\x20\143\x72\x65\141\164\x65\144\x20\x3d\x3e");
        MO_Oauth_Debug::mo_oauth_log("\125\x73\x65\162\x20\111\x44\40\75\76\x20" . $Ec);
        Mdp:
        if (!(get_option("\155\157\x5f\x6f\x61\x75\x74\x68\137\143\165\x73\x74\x6f\x6d\151\163\x65\144\137\x66\151\145\154\x64\137\145\156\x61\x62\154\145") == 1 && get_user_meta($Ec, "\155\157\x5f\x6f\x61\165\x74\150\x5f\143\165\x73\164\x6f\x6d\x5f\x72\145\x67\x69\163\x74\x65\x72\141\164\x69\x6f\156") !== true)) {
            goto Svr;
        }
        do_action("\155\x6f\x5f\157\141\165\x74\x68\x5f\x73\x68\x6f\167\137\143\x75\163\x74\137\146\x6f\162\x6d", $Ec);
        Svr:
        $b9 = array("\x49\x44" => $Ec, "\165\163\145\162\137\x65\x6d\141\151\x6c" => $Rd, "\165\x73\145\x72\137\154\157\147\151\x6e" => $U_, "\x75\x73\145\162\137\x6e\151\x63\145\x6e\141\155\145" => $U_);
        do_action("\165\163\x65\x72\x5f\x72\x65\x67\151\163\x74\145\162", $Ec, $b9);
        $J2 = apply_filters("\155\x6f\x5f\157\x61\165\x74\150\x5f\x75\163\145\162\137\155\157\144\145\162\141\164\151\157\156\137\163\x69\x67\x6e\165\160", $b9);
        ywz:
        if (!($ZL || (!isset($this->config["\x6b\145\x65\160\137\145\170\151\x73\x74\x69\156\x67\x5f\165\x73\145\162\x73"]) || 1 !== intval($this->config["\x6b\145\145\x70\137\145\x78\x69\163\164\x69\x6e\x67\137\165\163\x65\162\163"])))) {
            goto arh;
        }
        if (!is_wp_error($Ec)) {
            goto ApV;
        }
        if (!get_user_by("\x6c\157\147\151\156", $U_)) {
            goto dgv;
        }
        $Ec = get_user_by("\x6c\157\x67\x69\x6e", $U_)->ID;
        dgv:
        ApV:
        $jo = array("\x49\x44" => $Ec, "\x66\x69\x72\x73\164\137\x6e\x61\x6d\x65" => $EC, "\x6c\141\163\x74\x5f\156\141\x6d\145" => $pC, "\x64\x69\163\160\x6c\141\x79\x5f\x6e\x61\x6d\145" => $Ct, "\165\x73\x65\162\137\154\157\147\151\x6e" => $U_, "\x75\x73\x65\162\x5f\156\x69\143\145\156\141\155\145" => $U_);
        if (isset($this->config["\x6b\x65\145\160\x5f\145\170\x69\x73\164\x69\156\x67\137\145\155\141\151\x6c\137\141\164\164\162"]) && 1 === intval($this->config["\153\145\145\x70\137\x65\170\151\163\164\151\156\147\137\145\155\x61\x69\154\x5f\x61\x74\x74\x72"])) {
            goto NmW;
        }
        $jo["\x75\163\145\162\x5f\145\155\x61\151\154"] = $Rd;
        wp_update_user($jo);
        MO_Oauth_Debug::mo_oauth_log("\101\164\164\162\151\x62\165\x74\145\40\115\141\160\160\151\x6e\x67\40\104\x6f\156\x65");
        goto A9o;
        NmW:
        wp_update_user($jo);
        MO_Oauth_Debug::mo_oauth_log("\x41\164\164\x72\x69\x62\x75\164\145\x20\x4d\141\160\160\x69\156\x67\40\x75\160\x64\141\x74\145\x64\40\145\x78\143\x65\160\x74\x20\145\x6d\141\x69\x6c\56");
        A9o:
        if (is_user_member_of_blog($Ec, get_current_blog_id())) {
            goto uCU;
        }
        MO_Oauth_Debug::mo_oauth_log("\x55\163\145\x72\x20\151\163\40\156\157\x74\40\160\x72\145\163\145\x6e\x74\40\157\156\40\164\150\x65\40\x63\x75\x72\162\x65\x6e\164\x20\x73\165\142\163\x69\164\145\x2e");
        $ZL = true;
        goto MDR;
        uCU:
        MO_Oauth_Debug::mo_oauth_log("\x55\x73\145\162\x20\x69\x73\40\160\162\x65\163\145\x6e\164\40\157\156\x20\164\x68\x65\x20\x63\x75\x72\x72\x65\156\x74\40\163\x75\x62\163\x69\x74\x65\56");
        MDR:
        if (!isset($Lc["\163\x75\x62"])) {
            goto Fxh;
        }
        update_user_meta($Ec, "\x6d\x6f\x5f\142\141\143\x6b\143\x68\141\156\156\x65\154\137\141\164\x74\162\x5f\x73\x75\x62", $Lc["\x73\165\142"]);
        Fxh:
        if (!isset($Lc["\163\151\144"])) {
            goto aQL;
        }
        update_user_meta($Ec, "\155\157\137\x62\x61\143\x6b\143\150\x61\x6e\x6e\145\x6c\137\141\x74\x74\x72\137\163\x69\x64", $Lc["\x73\151\144"]);
        aQL:
        update_user_meta($Ec, "\155\157\137\x6f\x61\165\x74\150\x5f\x62\x75\144\x64\x79\160\162\145\163\163\137\x61\x74\164\x72\x69\142\165\x74\x65\163", $Lc);
        MO_Oauth_Debug::mo_oauth_log("\x42\x75\144\144\x79\x50\162\x65\163\x73\40\x61\x74\x74\x72\x69\142\165\x74\145\x73\x20\165\160\x64\141\x74\145\x64\x20\163\x75\x63\143\x65\163\x73\x66\165\x6c\154\171");
        arh:
        $user = get_user_by("\111\104", $Ec);
        MO_Oauth_Debug::mo_oauth_log("\x55\163\x65\x72\40\x46\157\165\x6e\x64");
        MO_Oauth_Debug::mo_oauth_log("\x55\163\x65\x72\40\111\104\40\x3d\x3e\40" . $Ec);
        $a5 = $Qc->is_multisite_plan();
        if (!(is_multisite() && $Qc->is_multisite_versi())) {
            goto XLU;
        }
        MO_Oauth_Debug::mo_oauth_log("\115\x75\x6c\x74\151\163\151\x74\145\40\120\x6c\x61\x6e");
        $Za = $Qc->mo_oauth_client_get_option("\x6d\x6f\137\x6f\x61\x75\164\150\x5f\143\63\x56\151\x63\x32\x6c\60\x5a\130\116\x7a\x5a\127\x78\154\x59\63\x52\154\132\101");
        $EI = array();
        if (!isset($Za)) {
            goto ac4;
        }
        $EI = json_decode($Qc->mooauthdecrypt($Za), true);
        ac4:
        $gn = false;
        if (!(is_array($EI) && in_array($blog_id, $EI))) {
            goto Y83;
        }
        $gn = true;
        Y83:
        $yU = intval($Qc->mo_oauth_client_get_option("\156\x6f\117\146\123\165\142\x53\151\x74\x65\x73"));
        $OZ = get_sites(["\x6e\x75\x6d\142\x65\162" => 1000]);
        if (!(is_multisite() && $a5 && ($a5 && !$gn && $yU < 1000))) {
            goto Z2a;
        }
        $cJ = "\131\157\x75\x20\x68\x61\x76\145\40\x6e\157\x74\x20\165\160\x67\162\x61\144\145\x64\x20\x74\157\40\x74\x68\145\40\143\157\162\162\145\x63\164\x20\154\x69\x63\x65\x6e\163\x65\x20\160\x6c\141\156\56\x20\x45\x69\x74\150\x65\162\x20\171\x6f\x75\x20\x68\x61\166\145\x20\x70\165\x72\143\150\x61\163\x65\144\x20\x66\157\x72\x20\x69\156\143\x6f\x72\x72\145\x63\164\40\156\x6f\x2e\40\x6f\146\x20\163\x69\x74\x65\x73\40\x6f\162\40\x79\x6f\x75\40\150\x61\x76\145\x20\143\162\x65\141\x74\x65\x64\x20\141\40\156\145\167\40\163\165\x62\x73\151\x74\145\x2e\x20\x43\x6f\156\164\x61\143\164\x20\x74\157\40\171\x6f\165\x72\40\x61\x64\155\151\x6e\x69\x73\x74\162\x61\x74\x6f\x72\x20\x74\157\x20\165\160\147\x72\x61\x64\x65\40\171\x6f\x75\x72\40\x73\x75\x62\163\151\x74\x65\x2e";
        MO_Oauth_Debug::mo_oauth_log($cJ);
        $Qc->handle_error($cJ);
        wp_die($cJ);
        Z2a:
        XLU:
        if ($user) {
            goto D1s;
        }
        return;
        D1s:
        $B_ = '';
        if (isset($this->config["\156\145\167\137\x72\145\147\151\163\164\x65\x72\137\x75\163\145\x72\x5f\x75\162\x6c"]) && '' !== $this->config["\x6e\x65\x77\x5f\162\145\x67\x69\x73\164\145\x72\x5f\x75\163\x65\x72\x5f\x75\162\154"] && $ZL) {
            goto NjN;
        }
        if (isset($this->config["\141\146\x74\145\x72\x5f\x6c\x6f\x67\151\x6e\137\x75\162\154"]) && '' !== $this->config["\141\x66\x74\145\x72\x5f\154\157\x67\151\156\x5f\165\x72\x6c"]) {
            goto EDN;
        }
        $a1 = $ww->get_value("\162\x65\144\151\162\145\143\164\x5f\165\x72\151");
        $D3 = $a1;
        $YC = parse_url($a1);
        MO_Oauth_Debug::mo_oauth_log("\122\145\144\151\x72\x65\143\164\40\125\162\x6c\x20\143\157\x6d\160\x6f\156\x65\x6e\x74\x73\x20\75\x3e");
        MO_Oauth_Debug::mo_oauth_log($YC);
        if (!(isset($YC["\160\141\164\150"]) && strpos($YC["\x70\x61\164\x68"], "\167\160\55\154\x6f\x67\151\x6e\56\x70\150\x70") !== false)) {
            goto ono;
        }
        $a1 = site_url();
        ono:
        if (!isset($YC["\161\x75\145\162\x79"])) {
            goto K4M;
        }
        parse_str($YC["\161\165\x65\162\171"], $ZH);
        if (!isset($ZH["\162\145\144\x69\162\x65\143\164\137\164\157"])) {
            goto L2G;
        }
        if (preg_match("\57\x72\x65\x64\x69\162\145\x63\164\137\x74\157\x3d\50\56\52\x29\x2f\x69", $D3, $HZ)) {
            goto Udo;
        }
        $a1 = $ZH["\162\145\x64\x69\162\x65\143\164\x5f\x74\x6f"];
        goto i2y;
        Udo:
        $a1 = urldecode($HZ[1]);
        i2y:
        L2G:
        K4M:
        $B_ = rawurldecode($a1 && '' !== $a1 ? $a1 : site_url());
        MO_Oauth_Debug::mo_oauth_log("\103\x75\163\164\157\x6d\x20\x55\122\114\x20\141\146\164\x65\x72\x20\154\x6f\147\151\x6e\x20\144\145\x66\x61\x75\x6c\x74\x20\x3d\76" . $B_);
        $nH = isset($this->config["\x77\150\x69\164\145\154\x69\163\x74\137\x72\x65\x64\151\x72\145\143\164\x5f\165\162\x6c"]) ? $this->config["\x77\150\151\x74\145\154\151\x73\x74\137\x72\145\144\x69\x72\145\143\x74\137\165\162\x6c"] : '';
        $gn = false;
        $Ssr = isset($this->config["\167\x68\151\x74\x65\x6c\x69\x73\164\x5f\x72\x65\x64\151\162\145\143\x74\x5f\x75\162\x6c\x73"]) ? $this->config["\x77\150\x69\164\x65\x6c\151\x73\164\137\162\145\x64\151\x72\145\143\x74\137\165\162\154\163"] : '';
        if (!(!empty($Ssr) && isset($Ssr) && isset($nH) && !empty($nH))) {
            goto RiU;
        }
        $Xb_ = explode("\x3b", $Ssr);
        MO_Oauth_Debug::mo_oauth_log("\127\x68\151\x74\x65\x6c\x69\x73\164\x20\122\x65\144\151\x72\x65\x63\x74\40\x55\162\154\x73\x20\x3d\76");
        MO_Oauth_Debug::mo_oauth_log($Xb_);
        $B_ = strtolower($B_);
        $B_ = trim(trim($B_), "\x2f");
        MO_Oauth_Debug::mo_oauth_log("\123\x53\x4f\40\x52\x65\x64\151\x72\x65\x63\x74\x20\125\x72\x6c\x3d\76");
        MO_Oauth_Debug::mo_oauth_log($B_);
        foreach ($Xb_ as $BKv) {
            $BKv = strtolower($BKv);
            if (!ctype_space(substr($BKv, -1))) {
                goto aJG;
            }
            $BKv = substr_replace($BKv, '', -1);
            aJG:
            $BKv = trim(trim($BKv), "\57");
            if (!(substr($BKv, -1) == "\52")) {
                goto rbZ;
            }
            $BKv = substr_replace($BKv, '', -1);
            if (!(strpos($B_, $BKv) !== false)) {
                goto pFa;
            }
            $gn = true;
            goto ei3;
            pFa:
            rbZ:
            if (!(strcmp($B_, $BKv) == 0)) {
                goto i3H;
            }
            $gn = true;
            goto ei3;
            i3H:
            izm:
        }
        ei3:
        if ($gn) {
            goto G2D;
        }
        $B_ = home_url();
        G2D:
        RiU:
        if (!(strpos($B_, "\155\157\x5f\143\150\141\x6e\147\x65\137\164\157\137\150\x61\163\150") !== false)) {
            goto WuX;
        }
        $B_ = str_replace("\155\x6f\137\x63\150\141\156\147\145\x5f\164\x6f\137\x68\x61\163\150", "\43", $B_);
        WuX:
        if (!has_filter("\x6d\157\137\x6f\x61\x75\164\150\x5f\144\151\x73\x5f\165\x70\x64\x61\x74\145\137\141\x63\164\165\x61\x6c\x5f\x6c\x69\156\x6b")) {
            goto TG1;
        }
        $B_ = apply_filters("\x6d\x6f\x5f\157\141\165\x74\150\137\144\x69\x73\x5f\165\160\144\141\164\x65\137\141\143\x74\165\141\x6c\137\154\x69\x6e\x6b", $B_, $U_);
        TG1:
        goto KH6;
        EDN:
        $B_ = $this->config["\141\x66\x74\x65\x72\137\154\x6f\147\x69\x6e\137\x75\162\x6c"];
        MO_Oauth_Debug::mo_oauth_log("\103\x75\163\x74\157\x6d\40\125\x52\x4c\40\x61\x66\x74\x65\x72\40\154\x6f\x67\x69\x6e\40\x63\x6f\x6e\146\151\147\165\162\145\144\56\40\75\x3e" . $B_);
        KH6:
        goto sPy;
        NjN:
        $B_ = $this->config["\x6e\x65\x77\x5f\162\145\147\x69\x73\164\x65\x72\137\165\163\145\x72\x5f\165\x72\154"];
        MO_Oauth_Debug::mo_oauth_log("\x43\165\163\164\157\x6d\x20\125\122\114\x20\141\x66\164\145\x72\40\156\145\167\40\162\x65\x67\151\x73\164\x65\x72\x20\x75\163\145\162\x20\x63\157\156\x66\x69\147\165\x72\145\x64\56\40\x3d\x3e" . $B_);
        sPy:
        if (!($Qc->get_versi() === 1)) {
            goto NF9;
        }
        if (isset($Eu["\x65\x6e\141\142\154\x65\x5f\162\157\x6c\145\x5f\x6d\141\x70\x70\x69\x6e\147"])) {
            goto p7V;
        }
        $Eu["\x65\x6e\x61\142\x6c\x65\x5f\162\x6f\154\x65\137\155\141\x70\x70\151\x6e\x67"] = true;
        if (!(isset($Eu["\143\154\x69\145\156\x74\x5f\x63\x72\x65\x64\x73\x5f\x65\156\143\162\160\x79\164\x65\x64"]) && boolval($Eu["\143\154\151\x65\156\x74\x5f\x63\x72\145\x64\163\x5f\145\x6e\x63\162\160\x79\x74\145\x64"]))) {
            goto sOh;
        }
        $Eu["\143\x6c\151\x65\156\164\x5f\x69\144"] = $Qc->mooauthencrypt($Eu["\x63\x6c\151\145\x6e\164\x5f\x69\144"]);
        $Eu["\143\154\151\x65\156\x74\137\x73\145\x63\x72\x65\x74"] = $Qc->mooauthencrypt($Eu["\143\154\x69\x65\x6e\x74\x5f\x73\x65\x63\x72\145\164"]);
        sOh:
        $Qc->set_app_by_name($Kl["\141\x70\160\137\x6e\x61\x6d\145"], $Eu);
        p7V:
        if (!(!user_can($Ec, "\141\x64\x6d\x69\156\x69\x73\164\x72\x61\x74\157\162") && $ZL || !isset($Eu["\x6b\145\x65\160\x5f\x65\170\151\x73\x74\x69\156\x67\137\165\163\145\162\x5f\x72\157\154\145\x73"]) || 1 !== intval($Eu["\153\x65\145\x70\x5f\x65\170\151\x73\164\151\156\x67\x5f\165\163\x65\162\137\x72\x6f\x6c\145\163"]))) {
            goto jV4;
        }
        $this->mo_oauth_client_map_default_role($Ec, $Eu);
        MO_Oauth_Debug::mo_oauth_log("\x52\x6f\x6c\x65\x20\x4d\141\160\x70\151\156\x67\40\104\157\156\145");
        jV4:
        NF9:
        do_action("\155\x6f\x5f\x6f\141\x75\x74\x68\x5f\143\154\x69\145\156\164\137\155\x61\160\x5f\x72\157\154\x65\x73", array("\x75\163\145\x72\x5f\151\x64" => $Ec, "\141\160\160\137\x63\x6f\156\x66\151\147" => $Eu, "\x6e\145\x77\137\165\x73\x65\x72" => $ZL, "\x72\x65\163\x6f\x75\x72\x63\145\137\x6f\x77\x6e\145\x72" => $Lc, "\141\x70\160\137\156\x61\x6d\145" => $mu, "\x63\157\x6e\146\151\147" => $this->config));
        MO_Oauth_Debug::mo_oauth_log("\122\157\x6c\x65\x20\x4d\x61\x70\x70\151\x6e\x67\x20\x44\157\156\x65");
        do_action("\x6d\x6f\137\157\x61\x75\x74\150\x5f\x6c\157\147\x67\145\144\x5f\151\156\137\x75\163\145\x72\137\164\157\x6b\145\156", $user, $q_);
        do_action("\x6d\157\137\157\141\165\164\150\137\141\144\x64\137\x64\x69\163\x5f\165\163\145\162\137\163\145\162\166\x65\x72", $Ec, $q_, $Lc);
        $this->check_status(array("\155\x73\x67" => "\x4c\157\x67\151\156\x20\x53\165\143\x63\x65\x73\163\x66\x75\154\41", "\143\157\144\145" => "\x4c\117\107\x49\116\137\123\125\x43\103\x45\123\x53", "\163\164\141\164\x75\x73" => true, "\x61\160\160\154\x69\143\141\x74\x69\157\156" => $mu, "\x63\154\151\x65\156\x74\x5f\x69\x70" => $Qc->get_client_ip(), "\156\x61\166\151\x67\x61\x74\151\157\x6e\x75\x72\x6c" => $B_, "\x65\x6d\141\x69\x6c" => $Rd, "\x75\163\x65\162\156\x61\155\x65" => $U_, "\x72\x65\163\157\165\x72\x63\x65\x5f\157\167\x6e\x65\162" => $Lc), $a2);
        if (!$aB) {
            goto bNP;
        }
        return $user;
        bNP:
        do_action("\155\157\x5f\x6f\x61\165\x74\x68\137\163\145\164\x5f\154\x6f\x67\151\156\137\x63\157\157\153\x69\x65");
        do_action("\x6d\157\x5f\157\x61\165\164\x68\137\x67\x65\x74\137\x75\x73\145\162\x5f\141\164\x74\x72\163", $user, $Lc);
        update_user_meta($user->ID, "\155\157\137\157\141\x75\x74\x68\x5f\x63\x6c\151\x65\156\x74\x5f\154\141\x73\x74\137\x69\x64\x5f\x74\157\x6b\145\x6e", isset($q_["\151\144\x5f\x74\157\x6b\145\x6e"]) ? $q_["\151\144\x5f\164\x6f\153\145\x6e"] : $q_["\141\x63\143\x65\163\x73\x5f\164\157\x6b\x65\x6e"]);
        wp_set_current_user($user->ID);
        $lE = false;
        $lE = apply_filters("\x6d\x6f\x5f\x72\145\155\x65\155\142\x65\x72\137\x6d\145", $lE);
        wp_set_auth_cookie($user->ID, $lE);
        MO_Oauth_Debug::mo_oauth_log("\127\x50\x20\x4f\x41\x75\x74\x68\x20\143\157\x6f\153\151\145\x20\x73\145\164\164\x65\x64\x2e");
        if (!isset($Lc["\162\157\154\x65\163"])) {
            goto jYi;
        }
        apply_filters("\x6d\157\x5f\157\x61\x75\x74\150\137\x75\160\144\x61\164\145\x5f\142\142\160\137\x72\x6f\154\145", $user->ID, $Lc["\x72\x6f\154\145\163"]);
        jYi:
        do_action("\x6d\x6f\137\167\x70\137\165\x73\x65\x72\137\141\x74\x74\162\x69\x62\165\x74\x65\163", $Ec, $Lc, $mu, "\117\x41\125\x54\110", $ZL);
        if (!has_action("\155\x6f\x5f\x68\x61\x63\153\137\154\157\x67\x69\x6e\137\x73\x65\163\x73\151\x6f\x6e\x5f\162\145\144\151\x72\x65\143\x74")) {
            goto JXD;
        }
        $cP = $Qc->gen_rand_str();
        $Zu = $Qc->gen_rand_str();
        $vV = array("\165\x73\145\x72\137\x69\x64" => $user->ID, "\x75\x73\145\162\137\x70\x61\x73\163\x77\157\x72\x64" => $Zu);
        set_transient($cP, $vV);
        do_action("\155\157\x5f\150\141\x63\153\137\x6c\157\147\151\x6e\x5f\163\x65\x73\x73\151\157\x6e\137\162\x65\144\x69\162\x65\143\164", $user, $Zu, $cP, $B_);
        JXD:
        do_action("\x77\160\137\154\157\147\151\x6e", $user->user_login, $user);
        MO_Oauth_Debug::mo_oauth_log("\x55\163\145\x72\x20\154\x6f\x67\x67\145\144\x20\x69\156");
        setcookie("\155\x6f\x5f\157\x61\165\x74\x68\137\x6c\x6f\x67\151\156\137\x61\160\160\x5f\163\x65\x73\x73\151\157\x6e", $mu, time() + 43200, "\57", '', true, true);
        do_action("\x6d\x6f\137\157\141\x75\164\150\137\147\145\164\x5f\x74\157\153\145\x6e\137\x66\157\x72\137\x68\145\141\144\x6c\x65\163\163", $user, $q_, $B_);
        do_action("\155\157\x5f\157\141\165\164\150\x5f\x67\145\164\137\x63\165\162\x72\x65\x6e\x74\137\141\x70\x70\x6e\141\155\145", $mu);
        $Sw = $ww->get_value("\x72\145\x73\164\162\x69\x63\164\x72\x65\x64\x69\162\145\x63\x74") !== false;
        $pu1 = $ww->get_value("\x70\157\x70\165\x70") === "\151\147\x6e\157\x72\145";
        if (isset($this->config["\x70\157\x70\x75\160\x5f\154\x6f\147\151\156"]) && 1 === intval($this->config["\160\157\160\x75\x70\137\x6c\x6f\147\x69\x6e"]) && !$pu1 && !boolval($Sw)) {
            goto b4P;
        }
        do_action("\x6d\157\x5f\157\141\x75\164\150\137\162\145\x64\x69\162\x65\x63\164\x5f\x6f\141\x75\x74\x68\137\165\x73\145\x72\163", $user, $B_);
        MO_Oauth_Debug::mo_oauth_log("\125\163\x65\162\x20\x72\145\x64\151\162\x65\143\x74\145\x64\x20\x74\157\x20\75\76" . $B_);
        wp_redirect($B_);
        goto J_N;
        b4P:
        MO_Oauth_Debug::mo_oauth_log("\117\x70\145\x6e\x65\144\x20\154\157\x67\x69\156\40\x77\x69\x6e\144\x6f\x77\x20\x69\x6e\40\x70\x6f\160\x75\160\x2e");
        if (!has_filter("\x6d\x6f\x5f\157\141\165\164\150\x5f\162\145\x64\151\x72\145\x63\x74\x5f\x6f\x61\x75\164\150\x5f\165\x73\x65\162\x73")) {
            goto yt_;
        }
        $B_ = apply_filters("\x6d\157\x5f\x6f\x61\165\164\x68\137\162\x65\x64\x69\162\145\x63\164\x5f\x6f\x61\x75\x74\150\x5f\x75\x73\145\162\163", $user, $B_);
        yt_:
        MO_Oauth_Debug::mo_oauth_log("\x55\163\x65\162\40\x72\x65\x64\151\162\x65\143\164\x65\x64\40\164\157\x20\75\76" . $B_);
        echo "\74\x73\143\x72\x69\160\x74\x3e\xa\11\x9\11\50\146\x75\156\x63\164\x69\x6f\156\50\x29\40\x7b\12\x9\11\11\11\x76\141\x72\x20\162\145\144\x69\x72\x65\143\164\x55\162\154\x20\75\x20\x22" . esc_js($B_) . "\x22\x3b\xa\12\x9\11\11\x9\x2f\57\40\124\x72\x79\40\x6c\x6f\143\x61\x6c\x53\x74\x6f\x72\x61\147\x65\12\x9\11\x9\x9\x69\x66\40\x28\164\171\160\145\157\x66\x20\x6c\157\143\x61\154\x53\164\157\x72\x61\x67\x65\x20\41\75\x3d\x20\42\165\156\144\145\146\151\156\145\144\x22\x20\x26\x26\40\154\157\143\141\x6c\x53\x74\x6f\162\141\x67\x65\56\x67\145\x74\111\x74\145\155\50\42\163\145\164\x4c\157\x63\141\x6c\x53\x74\x6f\162\141\147\x65\42\x29\12\x29\x20\x7b\12\11\11\11\11\x9\x9\11\11\x9\x9\x9\x6c\x6f\x63\x61\x6c\x53\164\x6f\162\141\147\145\x2e\x72\x65\x6d\x6f\x76\x65\x49\x74\x65\155\x28\x22\163\145\x74\114\x6f\143\141\x6c\123\x74\157\162\x61\x67\145\42\x29\73\xa\12\11\x9\x9\x9\11\x74\162\x79\x20\x7b\xa\11\x9\11\11\x9\x9\57\x2f\40\x53\145\x74\x20\x61\154\154\40\x72\145\x71\165\151\162\x65\x64\x20\144\141\x74\x61\40\151\x6e\40\x6c\x6f\143\x61\154\x53\164\157\162\x61\x67\x65\12\x9\x9\11\11\11\11\x6c\x6f\143\x61\154\123\164\x6f\162\141\x67\145\56\163\x65\x74\111\164\x65\155\x28\42\x6f\141\x75\164\150\x5f\162\145\x64\151\162\145\143\164\137\x75\x72\154\42\54\40\162\145\144\x69\162\x65\143\x74\125\x72\154\51\x3b\12\11\x9\x9\11\x9\11\154\157\x63\141\154\x53\x74\157\x72\141\147\145\x2e\163\x65\164\x49\164\145\155\50\42\157\141\x75\164\x68\x5f\x72\x65\163\165\154\x74\x5f\146\154\141\147\42\54\40\x22\164\162\x75\145\x22\x29\x3b\12\x9\11\11\x9\x9\x9\167\x69\x6e\144\x6f\x77\x2e\143\x6c\x6f\163\145\x28\x29\73\12\11\x9\x9\11\x9\x7d\40\143\x61\x74\x63\150\50\x65\x29\40\173\12\11\x9\x9\11\11\11\x77\151\156\144\x6f\167\x2e\x6c\x6f\x63\x61\x74\x69\x6f\x6e\x2e\150\162\x65\x66\x20\75\x20\x72\x65\144\151\162\x65\143\164\x55\162\x6c\x3b\xa\11\x9\x9\x9\11\175\xa\11\x9\x9\x9\x7d\x20\145\154\x73\145\x20\x7b\12\x9\11\11\11\x9\x69\x66\x20\50\167\x69\156\144\x6f\167\56\x6f\160\145\156\x65\162\x20\46\x26\40\x74\x79\160\145\157\146\x20\167\x69\156\x64\157\167\56\157\160\145\156\145\162\56\x48\x61\x6e\144\x6c\x65\x50\x6f\x70\x75\x70\122\x65\163\165\x6c\x74\40\75\75\x3d\x20\x22\146\x75\x6e\143\x74\151\157\x6e\42\51\x20\173\xa\11\11\x9\11\167\151\156\144\x6f\x77\x2e\157\x70\145\x6e\x65\x72\x2e\x48\141\x6e\144\154\x65\120\157\x70\x75\160\122\x65\163\165\154\x74\x28\42" . $B_ . "\42\51\x3b\167\x69\156\144\x6f\167\x2e\x63\x6c\157\163\x65\x28\x29\73\12\x9\x9\11\x7d\40\x65\154\163\145\40\173\12\x9\x9\11\x9\167\151\x6e\x64\157\x77\x2e\x6c\157\143\141\164\151\157\x6e\x2e\x72\x65\160\x6c\x61\x63\145\50\42" . $B_ . "\x22\51\73\12\x9\x9\11\x7d\xa\x9\x9\x9\11\175\xa\11\x9\x9\x7d\51\50\x29\73\xa\x9\x9\x9\74\57\163\x63\x72\151\x70\x74\76";
        J_N:
        exit;
    }
    public function check_status($Kl, $a2)
    {
        global $Qc;
        if (isset($Kl["\x73\164\x61\164\x75\x73"])) {
            goto WiY;
        }
        MO_Oauth_Debug::mo_oauth_log("\x53\157\155\x65\164\150\151\156\147\x20\167\145\156\164\40\167\x72\x6f\156\147\56\40\120\x6c\x65\141\163\x65\x20\164\162\x79\x20\114\x6f\147\147\151\156\147\40\151\x6e\x20\141\x67\x61\x69\156\x2e");
        $Qc->handle_error("\123\157\155\x65\164\150\x69\x6e\147\40\x77\145\156\x74\x20\167\x72\x6f\156\147\56\40\120\154\x65\x61\x73\145\40\x74\x72\171\x20\x4c\x6f\x67\x67\151\156\x67\40\x69\x6e\40\141\147\x61\x69\156\x2e");
        wp_die(wp_kses("\123\157\155\x65\x74\150\x69\156\x67\x20\x77\x65\156\164\40\167\162\x6f\156\x67\56\40\x50\154\145\141\x73\145\x20\164\162\x79\40\114\x6f\x67\147\151\156\147\x20\x69\x6e\40\141\x67\x61\x69\x6e\56", \mo_oauth_get_valid_html()));
        WiY:
        if (!(isset($Kl["\x73\164\141\164\165\x73"]) && true === $Kl["\163\x74\x61\164\165\163"] && (isset($Kl["\x63\x6f\x64\x65"]) && "\114\117\x47\111\116\x5f\x53\125\x43\103\x45\123\x53" === $Kl["\143\x6f\144\x65"]))) {
            goto GPF;
        }
        return true;
        GPF:
        if (!(true !== $Kl["\x73\164\x61\164\x75\163"])) {
            goto giG;
        }
        $mX = isset($Kl["\155\x73\147"]) && !empty($Kl["\x6d\163\x67"]) ? $Kl["\x6d\163\147"] : "\123\x6f\x6d\145\164\150\151\156\x67\x20\x77\x65\x6e\x74\x20\167\x72\x6f\x6e\147\x2e\40\120\154\x65\x61\163\x65\40\164\162\x79\x20\x4c\x6f\147\147\x69\x6e\x67\40\151\x6e\x20\x61\147\141\x69\x6e\56";
        MO_Oauth_Debug::mo_oauth_log($mX);
        $Qc->handle_error($mX);
        wp_die(wp_kses($mX, \mo_oauth_get_valid_html()));
        exit;
        giG:
    }
    public function skip_email_exist($xMO)
    {
        define("\127\120\x5f\x49\x4d\x50\117\122\x54\x49\116\x47", "\123\x4b\111\120\x5f\105\x4d\101\111\114\x5f\x45\x58\x49\123\x54");
        return $xMO;
    }
}
