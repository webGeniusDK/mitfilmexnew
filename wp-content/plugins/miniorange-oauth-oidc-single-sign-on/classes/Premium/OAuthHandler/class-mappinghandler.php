<?php


namespace MoOauthClient\Premium;

use MoOauthClient\Mo_Oauth_Debug;
class MappingHandler
{
    private $user_id = 0;
    private $app_config = array();
    private $group_mapping_attr;
    private $group_name = '';
    private $is_new_user = false;
    public function __construct($Ec = 0, $Eu = array(), $Wy = '', $ZL = false)
    {
        if (!(!array($Eu) || empty($Eu))) {
            goto qL4;
        }
        return;
        qL4:
        $cB = is_array($Wy) ? $Wy : $this->get_group_array($Wy);
        $this->group_name = $cB;
        $this->user_id = $Ec;
        $this->app_config = $Eu;
        $this->is_new_user = $ZL;
        $this->group_mapping_attr = array();
    }
    private function get_group_array($t7)
    {
        $O2 = json_decode($t7, true);
        return is_array($O2) && json_last_error() === JSON_ERROR_NONE ? $O2 : explode("\x3b", $t7);
    }
    public function apply_custom_attribute_mapping($Lc)
    {
        if (!(!isset($this->app_config["\143\x75\x73\x74\x6f\x6d\137\141\164\x74\162\x73\x5f\155\x61\160\160\x69\156\147"]) || empty($this->app_config["\143\x75\163\164\157\x6d\137\141\x74\x74\162\x73\x5f\x6d\x61\160\160\151\x6e\147"]))) {
            goto rV4;
        }
        return;
        rV4:
        global $Qc;
        $pD = -1;
        $ZM = $this->app_config["\143\165\163\x74\x6f\155\x5f\x61\164\x74\x72\x73\137\x6d\141\160\x70\151\x6e\x67"];
        $Vh = array();
        $WY = "\x73\164\x61\x74\151\x63\x5f\166\x61\x6c\165\145";
        $Yg = array();
        $RF = get_user_meta($this->user_id, "\155\x6f\137\157\x61\x75\x74\x68\137\x63\165\163\164\157\x6d\x5f\141\x74\x74\x72\x69\x62\x75\x74\145\x73", true);
        foreach ($ZM as $Rf => $Vs) {
            $az = array();
            $he = '';
            if (strpos($Vs, "\x3b") !== false) {
                goto HDr;
            }
            $he = $Qc->getnestedattribute($Lc, $Vs);
            goto mDc;
            HDr:
            $az = array_map("\164\162\151\x6d", explode("\x3b", $Vs));
            foreach ($az as $vg => $wd) {
                $a7 = $Qc->getnestedattribute($Lc, $wd);
                $he .= "\40" . $a7;
                lmK:
            }
            YqI:
            mDc:
            $Vh[$Rf] = $he;
            update_user_meta($this->user_id, $Rf, $he);
            $Yg = explode("\56", $Vs);
            if (!(strpos($Vs, $WY) !== false && isset($Yg[1]) && $Yg[1] !== '')) {
                goto E8H;
            }
            $UM = $Yg[1];
            $sV = get_user_meta($this->user_id, $Rf, true);
            $QQ = [];
            if (!(is_array($RF) && isset($RF[$Rf]))) {
                goto A7g;
            }
            $QQ = (array) $RF[$Rf];
            A7g:
            if (empty($sV)) {
                goto SB8;
            }
            if (is_array($sV)) {
                goto qc9;
            }
            $bt = $sV === $UM ? [$sV] : [$sV, $UM];
            goto Fj7;
            SB8:
            if (!empty($QQ)) {
                goto fka;
            }
            $bt = [$UM];
            goto BBE;
            fka:
            $bt = $QQ;
            if (in_array($UM, $bt, true)) {
                goto EBV;
            }
            $bt[] = $UM;
            EBV:
            BBE:
            goto Fj7;
            qc9:
            $bt = $sV;
            if (in_array($UM, $bt, true)) {
                goto GuA;
            }
            $bt[] = $UM;
            GuA:
            Fj7:
            $uj = is_array($sV) ? $sV : [$sV];
            if (!($bt !== $uj)) {
                goto y0y;
            }
            update_user_meta($this->user_id, $Rf, $bt);
            y0y:
            $Vh[$Rf] = $bt;
            E8H:
            vSB:
        }
        bix:
        update_user_meta($this->user_id, "\155\x6f\137\157\141\165\x74\x68\137\143\x75\x73\164\157\x6d\137\141\164\x74\x72\151\142\165\164\145\163", $Vh);
    }
    public function sent_attributes_to_integrator($Lc, $by)
    {
        MO_Oauth_Debug::mo_oauth_log("\x53\145\x6e\144\40\141\164\x74\x72\x69\142\x75\164\x65\x73\40\x74\x6f\x20\x69\x6e\164\145\147\x72\141\164\x6f\162\56");
        $GZ = false;
        foreach ($this->group_name as $Vs) {
            if (empty($Vs)) {
                goto KtC;
            }
            $GZ = true;
            goto zEp;
            KtC:
            cFe:
        }
        zEp:
        if ($GZ) {
            goto gHE;
        }
        MO_Oauth_Debug::mo_oauth_log("\107\162\x6f\165\x70\40\x6e\141\155\x65\40\141\x72\x72\x61\x79\x20\151\163\x20\x65\155\160\164\171\54\x20\143\x68\x65\x63\x6b\x20\164\x68\145\x20\x61\164\164\x72\151\142\x75\164\x65\x73\56");
        gHE:
        if (!$GZ) {
            goto I4a;
        }
        global $Qc;
        MO_Oauth_Debug::mo_oauth_log("\107\162\x6f\165\x70\40\x6e\x61\155\145\40\141\x72\x72\x61\171\40\151\163\x20\x6e\157\164\x20\x65\155\160\164\171\x2e");
        $ua = '';
        $ii = $Qc->mo_oauth_client_get_option("\x6d\157\137\x6f\x61\x75\x74\150\x5f\141\x70\160\163\x5f\154\x69\x73\164");
        $VO = isset($this->app_config["\165\x6e\151\x71\165\145\x5f\141\160\x70\151\144"]) ? $this->app_config["\165\x6e\151\161\165\145\x5f\141\x70\160\151\x64"] : '';
        if (!is_array($ii)) {
            goto AxA;
        }
        foreach ($ii as $wc => $vV) {
            $Wi = $vV->get_app_config();
            if ($this->app_config["\x61\160\160\x49\x64"] == $Wi["\x61\160\160\111\x64"] && $VO === $wc) {
                goto PFc;
            }
            $ua = isset($this->app_config["\x61\160\160\111\x64"]) ? $this->app_config["\141\160\160\111\x64"] : '';
            goto Yyv;
            PFc:
            MO_Oauth_Debug::mo_oauth_log("\x63\157\155\160\x61\162\x65\x64\40\x61\156\144\40\x66\157\x75\x6e\x64\x20\x63\165\x72\162\145\x6e\x74\x20\141\160\160\40\55\40" . $wc);
            $ua = $wc;
            Yyv:
            NR1:
        }
        ywO:
        AxA:
        $Qg = isset($this->app_config["\x75\x73\145\x72\x6e\x61\155\145\137\141\164\x74\162"]) ? $this->app_config["\x75\163\145\162\156\141\x6d\145\x5f\x61\164\x74\x72"] : '';
        $up = isset($this->app_config["\145\x6d\141\x69\x6c\137\x61\164\164\162"]) ? $this->app_config["\145\x6d\141\151\x6c\x5f\141\164\x74\162"] : '';
        $TV = isset($this->app_config["\x66\151\162\x73\164\156\141\x6d\145\137\x61\x74\x74\x72"]) ? $this->app_config["\x66\151\162\x73\164\156\x61\155\x65\x5f\x61\164\x74\x72"] : '';
        $li = isset($this->app_config["\154\x61\163\164\x6e\x61\155\x65\x5f\141\164\x74\x72"]) ? $this->app_config["\154\x61\x73\164\x6e\141\155\x65\x5f\141\164\164\162"] : '';
        $U_ = $Qc->getnestedattribute($Lc, $Qg);
        $Rd = $Qc->getnestedattribute($Lc, $up);
        $EC = $Qc->getnestedattribute($Lc, $TV);
        $pC = $Qc->getnestedattribute($Lc, $li);
        Mo_Oauth_Debug::mo_oauth_log("\123\145\x6e\x74\x20\144\145\164\141\151\x6c\x73\x20\x74\157\x20\x49\x6e\164\145\147\162\141\164\x6f\162\72\40");
        Mo_Oauth_Debug::mo_oauth_log($U_);
        Mo_Oauth_Debug::mo_oauth_log(json_encode($this->group_name));
        Mo_Oauth_Debug::mo_oauth_log($ua);
        $a6 = apply_filters("\155\157\137\165\160\144\x61\x74\x65\137\154\x65\x61\x72\x6e\144\141\x73\150\x5f\x67\x72\x6f\x75\160\137\155\141\x70\x70\x69\156\x67", $Lc, true, $this->user_id);
        MO_Oauth_Debug::mo_oauth_log($a6 ? "\120\x72\157\143\145\145\144\151\x6e\147\40\x77\x69\x74\x68\x20\114\x65\141\x72\x6e\x44\x61\163\150\x20\147\162\x6f\165\160\x20\155\x61\160\160\151\x6e\x67\40\165\x70\144\141\x74\145\56" : "\x53\153\151\x70\160\x69\x6e\x67\40\x4c\x65\x61\162\x6e\x44\141\163\150\x20\147\x72\x6f\165\x70\x20\x6d\x61\160\160\151\x6e\x67\40\165\160\x64\141\164\145\x2e");
        if (!$a6) {
            goto fb6;
        }
        do_action("\x6d\x6f\137\x6f\141\165\x74\x68\x5f\x61\x74\164\x72\151\142\165\x74\x65\163", $U_, $Rd, $EC, $pC, $this->group_name, $ua, $by);
        fb6:
        I4a:
    }
    public function apply_role_mapping($Lc)
    {
        $V7 = isset($this->app_config["\162\157\x6c\145\137\x6d\141\x70\160\x69\x6e\x67\137\164\171\160\145"]) ? $this->app_config["\x72\157\154\145\137\155\141\160\x70\x69\156\x67\x5f\164\x79\160\x65"] : 1;
        if ($V7 == 1) {
            goto DOG;
        }
        if ($V7 == 2) {
            goto dKP;
        }
        goto ZGs;
        DOG:
        if (!has_filter("\x6d\157\137\163\165\142\163\151\164\145\x5f\143\150\x65\x63\153\x5f\141\x6c\x6c\x6f\x77\137\154\x6f\147\x69\156")) {
            goto vcJ;
        }
        $i9 = apply_filters("\155\x6f\x5f\x73\165\142\x73\151\x74\x65\x5f\x63\150\x65\143\x6b\x5f\x65\170\151\163\x74\x69\x6e\x67\x5f\x72\x6f\154\x65\163", $this->app_config, $this->is_new_user);
        if (!($i9 === true)) {
            goto iY6;
        }
        return;
        iY6:
        goto Wjl;
        vcJ:
        if (!(!$this->is_new_user && isset($this->app_config["\x6b\x65\145\160\137\145\x78\151\x73\164\151\x6e\147\x5f\x75\x73\x65\x72\x5f\162\157\x6c\145\163"]) && 1 === intval($this->app_config["\x6b\145\145\160\x5f\145\170\x69\x73\164\x69\x6e\147\x5f\165\x73\145\x72\137\162\157\154\x65\x73"]))) {
            goto aDn;
        }
        $this->sent_attributes_to_integrator($Lc, $this->is_new_user);
        Mo_Oauth_Debug::mo_oauth_log("\x4b\145\145\160\x20\x65\170\x69\x73\164\x69\x6e\147\40\x75\163\x65\162\163\x20\x72\157\154\145\x2c\x20\x66\x75\x6e\x63\x74\151\157\x6e\x61\x6c\151\x74\171\40\145\x6e\x61\x62\154\145\x64\x2e");
        Mo_Oauth_Debug::mo_oauth_log("\x52\x6f\154\145\40\x77\x6f\x6e\x27\164\x20\142\145\40\x75\160\x64\141\x74\145\144\40\x66\x6f\x72\x20\145\170\151\x73\164\x69\156\147\40\x75\x73\x65\x72\x2e");
        return;
        aDn:
        Wjl:
        $M0 = new \WP_User($this->user_id);
        if (!(isset($this->app_config["\x65\156\141\142\154\145\x5f\162\x6f\154\145\x5f\155\141\160\160\151\x6e\147"]) && !boolval($this->app_config["\145\156\x61\142\154\x65\137\x72\157\154\145\x5f\x6d\x61\160\160\151\156\x67"]))) {
            goto Ok9;
        }
        Mo_Oauth_Debug::mo_oauth_log("\122\x6f\154\145\x20\x6d\x61\160\x70\x69\156\147\40\151\x73\40\x64\151\x73\x61\142\x6c\x65\x64");
        if ($this->is_new_user) {
            goto A4l;
        }
        if (is_multisite()) {
            goto f31;
        }
        goto byb;
        A4l:
        $M0->set_role("\163\165\x62\163\x63\x72\x69\142\145\162");
        Mo_Oauth_Debug::mo_oauth_log("\104\145\146\x61\165\x6c\x74\x20\163\x75\x62\x73\143\162\151\x62\x65\x72\x20\162\x6f\x6c\145\x20\x61\x73\163\151\147\156\x20\164\157\40\x6e\145\167\x20\165\x73\145\162\56");
        goto byb;
        f31:
        if ($M0 && user_can($this->user_id, "\162\145\x61\144")) {
            goto f29;
        }
        $M0->set_role("\163\x75\142\x73\x63\162\x69\142\x65\162");
        Mo_Oauth_Debug::mo_oauth_log("\x44\145\x66\x61\x75\x6c\164\x20\163\165\x62\x73\143\162\x69\142\x65\x72\40\162\x6f\x6c\x65\x20\x61\163\163\151\x67\x6e\40\x74\157\x20\163\165\x62\x73\151\164\x65\40\165\x73\145\162\56");
        f29:
        byb:
        return;
        Ok9:
        if (!has_filter("\155\157\137\x6f\x61\165\x74\150\x5f\x72\141\166\x65\156\x5f\x62\171\x5f\160\x61\x73\163\137\x72\x6f\x6c\145\137\x6d\141\x70\x70\151\156\147")) {
            goto qVA;
        }
        $qQ = apply_filters("\155\x6f\137\x6f\141\165\164\150\x5f\x72\x61\166\x65\156\x5f\142\171\x5f\160\x61\x73\x73\137\162\157\154\x65\x5f\x6d\141\160\160\151\x6e\x67", $M0);
        if (!($qQ === true)) {
            goto xrW;
        }
        return;
        xrW:
        qVA:
        if (!(isset($this->app_config["\145\x78\x74\x72\141\x63\164\137\x65\x6d\x61\151\154\x5f\x64\x6f\x6d\141\x69\156\137\x66\x6f\162\x5f\x72\x6f\x6c\145\x6d\141\160\160\151\156\x67"]) && boolval($this->app_config["\145\170\x74\162\x61\143\164\137\145\155\141\151\154\x5f\144\x6f\x6d\x61\x69\156\137\146\x6f\x72\137\x72\157\154\145\155\141\x70\x70\x69\156\147"]))) {
            goto hQb;
        }
        Mo_Oauth_Debug::mo_oauth_log("\105\x6e\141\x62\x6c\145\144\x20\x74\150\x65\x20\x72\x6f\x6c\145\40\x6d\141\160\160\x69\156\x67\x20\142\141\x73\145\x64\40\157\x6e\x20\144\x6f\x6d\141\x69\156\x2e");
        if (!empty($this->group_name)) {
            goto NCH;
        }
        MO_Oauth_Debug::mo_oauth_log("\x47\x72\x6f\165\160\40\x6e\x61\x6d\145\x20\x61\x72\x72\x61\171\40\x69\x73\x20\x65\155\x70\x74\x79\x2c\40\x63\x68\145\143\x6b\40\x72\x6f\x6c\x65\x20\155\x61\x70\160\151\x6e\147\40\143\157\156\x66\x69\147\165\162\x61\x74\151\x6f\x6e\56");
        wp_die("\105\155\141\151\154\x20\144\157\x6d\x61\x69\x6e\40\x6e\x6f\x74\40\162\x65\x63\x65\x69\166\x65\144\56\40\x43\x68\x65\143\x6b\x20\171\157\x75\x72\40\74\163\x74\x72\x6f\156\147\76\122\157\x6c\x65\40\115\141\160\x70\x69\156\147\74\x2f\x73\164\x72\x6f\156\x67\x3e\x20\143\157\156\x66\151\x67\x75\x72\x61\164\151\157\156\x2e");
        goto RzN;
        NCH:
        $this->group_mapping_attr = $this->group_name[0];
        RzN:
        if (!is_array($this->group_mapping_attr) && is_email($this->group_mapping_attr)) {
            goto EpS;
        }
        if (!$this->is_new_user) {
            goto uOk;
        }
        require_once ABSPATH . "\167\x70\55\141\x64\155\x69\156\57\x69\156\143\x6c\165\144\145\x73\x2f\x75\163\x65\162\x2e\x70\x68\160";
        \wp_delete_user($this->user_id);
        uOk:
        global $Qc;
        MO_Oauth_Debug::mo_oauth_log("\x45\x6d\141\x69\x6c\x20\141\144\144\x72\145\x73\x73\x20\x6e\157\x74\x20\x72\145\143\x65\x69\x76\145\144\x20\151\x6e\x20\x74\150\145\x20\x63\x6f\x6e\146\x69\x67\165\162\145\144\40\x67\x72\157\165\x70\40\141\164\164\x72\151\x62\x75\x74\x65\40\x6e\141\x6d\145\x20\141\163\x20\x74\150\145\x20\157\x70\164\151\x6f\156\x20\x69\163\40\145\156\x61\142\x6c\145\144\40\164\157\40\x65\170\164\162\141\x63\164\x20\144\x6f\x6d\x61\151\x6e\40\167\150\x65\156\x20\145\x6d\141\x69\x6c\40\x69\x73\x20\x6d\x61\160\160\x65\x64\40\146\157\162\40\162\157\154\x65\40\x6d\x61\x70\160\151\x6e\x67\x2e\x20\x43\x68\x65\143\153\40\171\157\x75\162\40\122\x6f\x6c\145\x20\x4d\141\160\x70\x69\156\147\x20\x63\157\156\x66\x69\x67\165\x72\x61\164\151\x6f\156\x2e");
        $Qc->handle_error("\105\x6d\x61\x69\x6c\40\144\157\x6d\x61\x69\x6e\x20\x6e\157\x74\40\x72\145\x63\x65\151\x76\145\144\x2e\40\103\150\x65\143\x6b\x20\171\157\165\162\x20\x3c\163\x74\x72\157\156\147\x3e\x52\x6f\154\x65\40\x4d\x61\x70\160\x69\x6e\147\x3c\57\163\164\x72\157\156\x67\76\x20\x63\157\156\x66\151\147\165\162\141\164\x69\157\156\x2e");
        wp_die("\105\x6d\141\x69\154\x20\x64\x6f\x6d\x61\151\156\40\x6e\x6f\x74\40\x72\145\x63\145\x69\166\145\144\x2e\40\103\x68\x65\143\153\40\x79\x6f\x75\x72\40\74\x73\164\x72\x6f\156\147\x3e\122\157\x6c\x65\x20\115\141\x70\160\x69\156\x67\x3c\57\x73\164\162\x6f\156\147\x3e\x20\143\x6f\x6e\x66\151\147\x75\162\x61\x74\151\157\156\x2e");
        goto rK6;
        EpS:
        $this->group_mapping_attr = substr($this->group_mapping_attr, strpos($this->group_mapping_attr, "\100") + 1);
        $this->group_name = explode("\x2c", $this->group_mapping_attr);
        rK6:
        hQb:
        $vk = 0;
        $WT = false;
        if (!has_filter("\x6d\157\137\163\145\x74\137\143\165\162\162\145\x6e\164\x5f\x73\x69\164\x65\x5f\x72\x6f\154\145\x73")) {
            goto fZj;
        }
        $DL = apply_filters("\x6d\157\137\163\x65\x74\137\x63\165\162\162\145\156\164\137\163\151\x74\145\137\x72\157\x6c\x65\x73", $this->app_config, $this->group_name, $vk, $M0);
        goto aw6;
        fZj:
        $d2 = isset($this->app_config["\162\157\154\145\137\x6d\x61\x70\x70\151\156\x67\137\143\157\165\x6e\x74"]) ? intval($this->app_config["\162\x6f\154\x65\137\x6d\x61\x70\x70\x69\x6e\x67\x5f\x63\157\165\156\x74"]) : 0;
        $Wf = array();
        $pD = 1;
        rXq:
        if (!($pD <= $d2)) {
            goto rU0;
        }
        $iG = isset($this->app_config["\137\x6d\x61\x70\160\151\x6e\147\137\153\145\171\x5f" . $pD]) ? $this->app_config["\x5f\155\141\160\x70\x69\156\147\137\153\145\x79\137" . $pD] : '';
        if (!(isset($this->app_config["\145\170\164\x72\x61\143\x74\x5f\x65\x6d\x61\151\x6c\x5f\144\157\155\141\x69\x6e\x5f\x66\x6f\x72\137\162\157\x6c\x65\155\141\x70\x70\151\x6e\x67"]) && boolval($this->app_config["\145\170\164\x72\x61\143\164\x5f\145\x6d\141\x69\154\137\x64\x6f\155\x61\151\x6e\137\x66\x6f\162\137\x72\x6f\x6c\x65\155\141\160\x70\151\156\147"]))) {
            goto SF6;
        }
        if (!(strpos($iG, "\100") === 0)) {
            goto Q6i;
        }
        $iG = ltrim($iG, "\100");
        Q6i:
        SF6:
        array_push($Wf, $iG);
        foreach ($this->group_name as $kl) {
            $kl = is_bool($kl) ? $kl ? "\x74\162\x75\x65" : "\x66\x61\x6c\x73\145" : (is_int($kl) ? strval($kl) : $kl);
            $rY = array_map("\164\162\151\155", explode("\73", $iG));
            $nV = isset($this->app_config["\x5f\155\141\160\160\x69\156\x67\137\x76\141\x6c\165\x65\x5f" . $pD]) ? $this->app_config["\137\155\x61\x70\160\x69\x6e\147\x5f\166\x61\x6c\165\x65\x5f" . $pD] : '';
            $WT = apply_filters("\x6d\x6f\137\x6f\141\x75\x74\150\x5f\143\x6c\x69\145\156\x74\137\x64\171\x6e\141\x6d\151\143\137\x76\x61\154\165\x65\x5f\162\x6f\154\145\x5f\x6d\141\160\x70\151\x6e\147", $rY, $kl, $nV);
            $x4 = array_map("\163\164\162\166\141\154", $this->group_name);
            $L5 = empty(array_diff($rY, $x4));
            $VX = array_map("\x74\x72\151\155", explode("\54", $kl));
            $o8 = array_intersect($rY, $VX) == $rY;
            if (!($L5 || $o8 || true === $WT)) {
                goto scr;
            }
            if (!$nV) {
                goto kbx;
            }
            if (!(0 === $vk)) {
                goto QBN;
            }
            $M0->set_role('');
            QBN:
            $M0->add_role($nV);
            $vk++;
            kbx:
            scr:
            wBt:
        }
        HPM:
        KYi:
        $pD++;
        goto rXq;
        rU0:
        Mo_Oauth_Debug::mo_oauth_log("\125\x73\x65\x72\40\x72\x6f\154\x65\40\x75\x70\144\141\x74\145\144\56");
        aw6:
        if (!has_filter("\x6d\x6f\x5f\163\x75\142\163\x69\164\145\x5f\143\x68\145\143\x6b\137\141\154\154\157\167\137\154\157\x67\x69\156")) {
            goto VpY;
        }
        $Vu = apply_filters("\x6d\157\x5f\x73\x75\x62\x73\x69\164\x65\x5f\143\x68\145\143\x6b\x5f\x61\x6c\x6c\157\x77\137\154\157\147\151\x6e", $this->app_config, $this->group_name, $DL["\x6d\x61\160\x70\x65\144\x5f\162\157\x6c\145\163"]);
        goto QL3;
        VpY:
        if (!(isset($this->app_config["\x72\145\x73\x74\x72\x69\143\x74\x5f\x6c\157\147\x69\156\137\146\x6f\162\137\x6d\x61\160\x70\x65\x64\137\x72\157\x6c\x65\x73"]) && boolval($this->app_config["\x72\145\163\x74\x72\x69\x63\x74\137\154\x6f\x67\x69\156\x5f\x66\157\162\137\x6d\x61\160\160\145\x64\x5f\x72\157\x6c\145\x73"]))) {
            goto Znw;
        }
        Mo_Oauth_Debug::mo_oauth_log("\105\156\141\x62\154\x65\144\x20\x66\x65\141\x74\165\x72\145\x3a\40\x44\157\x20\x4e\x6f\x74\x20\x61\x6c\x6c\157\x77\x20\154\x6f\x67\x69\x6e\x20\151\x66\x20\x72\157\x6c\145\163\x20\x61\x72\145\x20\x6e\157\x74\x20\155\141\160\x70\x65\x64");
        if (!($vk === 0)) {
            goto w_k;
        }
        require_once ABSPATH . "\x77\160\x2d\x61\144\x6d\x69\156\57\x69\156\x63\154\x75\144\145\163\57\165\x73\145\162\x2e\160\150\x70";
        $oQ = !empty($this->app_config["\144\x6f\x5f\156\157\164\x5f\x72\145\155\x6f\x76\145\137\x65\x78\151\x73\164\x69\156\147\x5f\165\x73\145\x72"]) && boolval($this->app_config["\144\x6f\x5f\x6e\x6f\x74\x5f\x72\145\x6d\x6f\166\145\137\x65\x78\151\163\x74\151\156\x67\x5f\x75\163\x65\x72"]);
        if (!$oQ) {
            goto NQC;
        }
        Mo_Oauth_Debug::mo_oauth_log("\116\x6f\164\x20\x64\x65\154\x65\164\x69\x6e\x67\40\164\x68\145\x20\165\163\x65\x72\40\x69\x66\x20\164\150\145\151\162\40\162\157\154\145\141\x20\x61\162\x65\40\156\x6f\x74\x20\x6d\141\x70\x70\145\x64\56");
        NQC:
        if (!(!has_filter("\x6d\157\137\x72\x65\163\x74\x72\x69\143\x74\137\x77\160\x5f\x75\163\x65\162\x5f\144\x65\x6c\145\x74\x65") && ($this->is_new_user || !$oQ))) {
            goto X23;
        }
        \wp_delete_user($this->user_id);
        X23:
        global $Qc;
        $cJ = "\131\157\x75\x20\x64\x6f\40\x6e\x6f\x74\x20\150\141\166\x65\40\x70\145\162\x6d\151\163\163\x69\x6f\x6e\x73\40\164\157\40\154\157\147\151\x6e\40\167\x69\164\150\40\x79\x6f\165\x72\x20\143\x75\162\162\145\x6e\x74\40\162\x6f\x6c\x65\x73\x2e\40\x50\154\145\141\163\x65\40\143\157\156\164\x61\143\164\x20\164\150\x65\40\101\x64\155\x69\156\151\163\164\x72\141\x74\x6f\162\x2e";
        $Qc->handle_error($cJ);
        Mo_Oauth_Debug::mo_oauth_log("\x4f\x6e\154\171\x20\165\x73\x65\x72\40\167\151\164\x68\40\155\x61\160\160\x65\144\40\x72\157\154\x65\x20\x77\x69\154\x6c\x20\142\x65\x20\x61\154\154\x6f\x77\40\164\x6f\40\154\157\147\151\x6e\54\x20\x63\150\145\143\x6b\40\162\157\154\x65\x20\x6d\x61\160\x70\x69\x6e\147\56");
        wp_die($cJ);
        w_k:
        Znw:
        QL3:
        if (has_filter("\x6d\157\137\163\x65\164\x5f\x63\165\x72\x72\x65\x6e\164\x5f\163\x69\x74\145\137\x72\157\154\x65\163")) {
            goto loc;
        }
        $this->sent_attributes_to_integrator($Lc, $this->is_new_user);
        loc:
        if (!empty($this->app_config["\x72\145\x73\164\162\151\143\164\x5f\154\157\147\151\x6e\137\146\x6f\x72\137\x6d\x61\160\x70\145\144\137\x72\157\154\x65\163"])) {
            goto p25;
        }
        if (!has_filter("\x6d\157\137\163\x65\164\x5f\x63\x75\162\x72\x65\156\x74\x5f\x73\151\164\x65\137\x72\x6f\x6c\x65\x73")) {
            goto BVt;
        }
        $blog_id = get_current_blog_id();
        if (0 === $DL["\162\157\x6c\x65\163"] && isset($this->app_config["\155\157\137\x73\165\x62\163\x69\164\145\137\x72\x6f\x6c\145\137\155\x61\160\160\x69\156\x67"][$blog_id]["\x5f\x6d\141\x70\160\151\156\147\x5f\x76\141\x6c\x75\145\x5f\x64\145\x66\x61\x75\x6c\x74"]) && '' !== $this->app_config["\x6d\157\x5f\163\x75\x62\x73\151\x74\x65\x5f\162\157\x6c\x65\137\155\141\x70\x70\x69\x6e\147"][$blog_id]["\137\155\141\x70\160\151\x6e\x67\x5f\x76\x61\x6c\165\x65\137\144\145\146\141\x75\154\x74"]) {
            goto T_W;
        }
        if (!(0 === $DL["\x72\157\x6c\145\163"] && empty($this->app_config["\155\157\137\163\165\142\163\151\x74\145\137\162\x6f\x6c\145\137\x6d\x61\160\x70\x69\156\x67"][$blog_id]["\137\155\x61\x70\x70\151\156\x67\x5f\x76\x61\154\165\x65\137\144\x65\x66\141\165\154\164"]))) {
            goto Azi;
        }
        $M0->set_role("\163\165\x62\163\143\x72\151\142\x65\x72");
        Azi:
        goto xLC;
        T_W:
        $M0->set_role($this->app_config["\155\x6f\137\x73\x75\142\163\x69\164\145\137\162\x6f\x6c\145\137\155\x61\x70\x70\151\x6e\147"][$blog_id]["\137\155\x61\x70\x70\151\x6e\147\137\x76\141\x6c\165\x65\137\144\x65\146\141\x75\x6c\164"]);
        xLC:
        goto PSB;
        BVt:
        if (!(0 === $vk && isset($this->app_config["\137\155\x61\x70\160\x69\156\147\137\166\x61\154\165\x65\137\144\x65\x66\141\165\x6c\164"]) && '' !== $this->app_config["\137\x6d\x61\x70\x70\151\156\x67\137\166\x61\x6c\165\145\137\x64\145\x66\x61\165\154\164"])) {
            goto ysz;
        }
        $P3 = explode("\x2c", $this->app_config["\137\x6d\x61\x70\160\x69\x6e\147\x5f\x76\x61\x6c\165\145\137\144\145\x66\x61\165\x6c\164"]);
        $vk = 0;
        foreach ($P3 as $nJ) {
            if (!(0 === $vk)) {
                goto BJT;
            }
            $M0->set_role('');
            BJT:
            $nJ = trim($nJ);
            $M0->add_role($nJ);
            $vk++;
            Mb9:
        }
        Yqk:
        Mo_Oauth_Debug::mo_oauth_log("\104\x65\146\x61\x75\x6c\x74\40\x72\157\x6c\x65\x20\141\163\163\x69\147\156\x65\144\x20\164\157\40\x75\163\x65\162");
        ysz:
        PSB:
        p25:
        goto ZGs;
        dKP:
        Mo_Oauth_Debug::mo_oauth_log("\123\x75\142\163\x69\164\145\40\x62\141\x73\x65\x64\40\x72\157\154\145\x20\155\x61\x70\160\151\156\147\x20\145\156\x61\x62\x6c\145\144\x2e");
        $blog_id = get_current_blog_id();
        if (!(user_can($this->user_id, "\162\x65\141\144") && isset($this->app_config["\155\157\137\x73\165\142\163\x69\164\x65\137\x72\x6f\x6c\x65\x5f\x6d\x61\160\x70\x69\x6e\x67"][$blog_id]["\x6b\x65\145\160\137\x65\170\151\x73\164\x69\156\x67\137\165\x73\145\162\x5f\x72\x6f\x6c\145\163"]) && 1 == intval($this->app_config["\x6d\x6f\x5f\x73\x75\x62\x73\151\x74\145\137\x72\x6f\154\x65\x5f\x6d\x61\x70\x70\151\x6e\147"][$blog_id]["\153\145\145\160\x5f\145\x78\x69\163\164\151\x6e\147\137\165\x73\x65\x72\137\162\157\154\x65\163"]))) {
            goto Pri;
        }
        $this->sent_attributes_to_integrator($Lc, $this->is_new_user);
        Mo_Oauth_Debug::mo_oauth_log("\113\145\145\x70\x20\145\x78\151\163\164\x69\x6e\147\40\x75\163\x65\162\x73\x20\162\x6f\x6c\x65\54\40\146\x75\x6e\143\164\x69\157\x6e\141\x6c\151\164\171\x20\x65\156\x61\x62\154\x65\144\56");
        Mo_Oauth_Debug::mo_oauth_log("\x55\163\x65\162\x20\151\x73\40\141\154\x72\x65\x61\x64\x79\40\x65\x78\x69\163\164\40\157\156\40\x74\x68\145\x20\x73\165\142\163\151\164\145\56");
        return true;
        Pri:
        $M0 = new \WP_User($this->user_id);
        if (!(isset($this->app_config["\x65\x6e\x61\142\154\x65\137\162\157\x6c\145\x5f\155\141\160\x70\x69\156\x67"]) && !boolval($this->app_config["\145\156\141\142\x6c\145\x5f\162\x6f\154\145\137\x6d\141\160\x70\x69\156\147"]))) {
            goto UrT;
        }
        Mo_Oauth_Debug::mo_oauth_log("\122\x6f\154\145\x20\155\x61\x70\160\151\156\147\40\x69\x73\40\144\151\x73\x61\x62\x6c\x65\x64");
        if ($this->is_new_user) {
            goto KKM;
        }
        if (is_multisite()) {
            goto rLR;
        }
        goto wFH;
        KKM:
        $M0->set_role("\163\165\142\163\143\162\x69\x62\145\x72");
        Mo_Oauth_Debug::mo_oauth_log("\104\x65\146\x61\x75\154\164\x20\163\x75\142\x73\143\162\x69\x62\x65\162\x20\162\157\154\145\x20\x61\163\x73\x69\x67\x6e\x20\x74\157\40\x6e\x65\x77\x20\x75\x73\x65\162\56");
        goto wFH;
        rLR:
        if ($M0 && user_can($this->user_id, "\162\x65\141\x64")) {
            goto OjY;
        }
        $M0->set_role("\x73\x75\142\x73\143\x72\x69\x62\145\x72");
        Mo_Oauth_Debug::mo_oauth_log("\x44\145\146\141\165\x6c\164\x20\163\x75\x62\163\x63\162\151\142\x65\162\40\x72\157\154\145\x20\x61\163\163\151\147\x6e\40\164\x6f\x20\163\165\x62\x73\x69\x74\145\40\165\163\145\x72\x2e");
        OjY:
        wFH:
        return;
        UrT:
        if (!(isset($this->app_config["\155\x6f\x5f\163\165\x62\163\x69\x74\x65\x5f\x72\157\x6c\x65\137\155\141\160\x70\x69\156\x67"][$blog_id]["\x65\x78\164\x72\x61\x63\164\137\145\155\141\151\x6c\x5f\x64\x6f\x6d\x61\151\156\137\146\x6f\x72\x5f\162\157\154\x65\155\141\x70\160\x69\156\147"]) && boolval($this->app_config["\x6d\157\137\x73\165\x62\163\x69\x74\145\137\162\x6f\154\x65\137\155\141\160\x70\x69\x6e\147"][$blog_id]["\145\x78\x74\162\141\x63\164\x5f\x65\155\141\151\154\137\x64\x6f\155\x61\151\156\137\x66\157\x72\137\162\x6f\154\145\155\x61\x70\x70\x69\x6e\x67"]))) {
            goto NIl;
        }
        Mo_Oauth_Debug::mo_oauth_log("\x45\x6e\141\x62\154\145\144\40\x74\x68\145\40\x72\157\x6c\145\40\x6d\x61\160\x70\151\x6e\147\40\x62\x61\x73\145\144\40\x6f\x6e\40\144\x6f\155\x61\x69\x6e\56");
        if (!empty($this->group_name)) {
            goto mSn;
        }
        MO_Oauth_Debug::mo_oauth_log("\107\162\x6f\165\160\40\156\141\x6d\145\40\x61\x72\x72\141\171\40\151\x73\40\145\x6d\x70\x74\x79\54\40\143\150\x65\x63\x6b\40\162\157\x6c\145\40\155\141\x70\x70\151\156\x67\40\143\157\156\146\151\147\x75\x72\141\x74\x69\x6f\x6e\x2e");
        wp_die("\105\x6d\141\151\x6c\x20\144\157\x6d\141\151\x6e\x20\156\x6f\x74\40\x72\x65\143\145\x69\x76\145\144\x2e\40\103\150\145\x63\x6b\x20\171\x6f\x75\x72\40\74\x73\x74\x72\x6f\x6e\147\76\122\157\154\x65\40\x4d\x61\x70\160\151\x6e\x67\x3c\x2f\x73\x74\x72\157\x6e\147\76\40\143\157\x6e\146\x69\x67\165\162\141\x74\x69\x6f\x6e\56");
        goto vKO;
        mSn:
        $this->group_mapping_attr = $this->group_name[0];
        vKO:
        if (!is_array($this->group_mapping_attr) && is_email($this->group_mapping_attr)) {
            goto QEy;
        }
        if (!$this->is_new_user) {
            goto dgP;
        }
        require_once ABSPATH . "\x77\160\x2d\141\x64\155\151\156\57\x69\x6e\x63\154\x75\x64\145\x73\x2f\x75\163\x65\x72\56\x70\150\160";
        \wp_delete_user($this->user_id);
        dgP:
        global $Qc;
        MO_Oauth_Debug::mo_oauth_log("\x45\x6d\141\151\154\x20\141\x64\x64\x72\x65\163\x73\x20\156\x6f\164\40\162\145\x63\x65\151\x76\x65\x64\40\x69\156\x20\x74\x68\x65\x20\x63\157\x6e\x66\x69\x67\x75\162\145\144\40\x67\162\157\165\160\40\x61\164\164\x72\x69\x62\x75\x74\145\40\156\141\x6d\145\x20\x61\163\x20\164\x68\145\x20\x6f\x70\x74\151\x6f\x6e\x20\x69\163\40\x65\156\x61\x62\x6c\x65\x64\40\x74\x6f\40\x65\x78\164\162\141\143\x74\x20\x64\x6f\155\141\x69\156\40\x77\x68\145\x6e\40\145\x6d\x61\151\x6c\x20\x69\x73\40\x6d\141\x70\x70\145\x64\x20\146\157\x72\x20\x72\157\x6c\x65\40\155\x61\160\160\151\x6e\147\56\x20\x43\150\145\x63\x6b\40\171\x6f\x75\x72\x20\x52\157\x6c\145\x20\x4d\141\x70\x70\x69\156\147\x20\x63\157\x6e\146\x69\x67\165\x72\x61\x74\151\x6f\x6e\x2e");
        $Qc->handle_error("\x45\x6d\x61\x69\x6c\x20\x64\x6f\155\x61\x69\156\x20\x6e\157\x74\x20\x72\x65\x63\x65\x69\x76\145\x64\x2e\40\x43\x68\x65\143\153\x20\171\x6f\x75\x72\40\x3c\163\x74\x72\157\x6e\x67\76\x52\x6f\154\145\x20\115\x61\x70\x70\x69\x6e\147\74\57\163\x74\x72\157\156\147\76\40\143\157\x6e\x66\x69\147\x75\162\x61\164\151\x6f\156\56");
        wp_die("\105\x6d\x61\151\154\x20\144\157\155\x61\x69\156\40\x6e\x6f\x74\40\x72\x65\x63\x65\x69\x76\x65\x64\x2e\x20\103\x68\145\x63\153\x20\171\157\165\x72\x20\x3c\x73\164\162\157\156\x67\x3e\122\157\154\x65\x20\x4d\x61\160\160\151\156\x67\74\x2f\x73\x74\x72\157\156\x67\76\40\x63\x6f\x6e\146\x69\147\165\x72\x61\x74\x69\157\x6e\x2e");
        goto G25;
        QEy:
        $this->group_mapping_attr = substr($this->group_mapping_attr, strpos($this->group_mapping_attr, "\100") + 1);
        $this->group_name = explode("\54", $this->group_mapping_attr);
        G25:
        NIl:
        $vk = 0;
        $d2 = isset($this->app_config["\155\157\137\163\165\x62\x73\151\x74\x65\x5f\162\x6f\x6c\x65\137\x6d\141\x70\x70\x69\x6e\147"][$blog_id]["\162\157\154\x65\137\x6d\x61\160\x70\151\156\147\137\143\157\x75\156\x74"]) ? intval($this->app_config["\155\157\137\x73\x75\142\163\x69\164\145\137\162\x6f\154\x65\x5f\155\x61\x70\x70\x69\x6e\147"][$blog_id]["\162\157\x6c\x65\137\155\141\x70\x70\x69\x6e\x67\x5f\143\157\165\x6e\x74"]) : 0;
        $Wf = array();
        $pD = 1;
        aEh:
        if (!($pD <= $d2)) {
            goto EBq;
        }
        $iG = isset($this->app_config["\155\x6f\137\x73\x75\142\x73\x69\x74\x65\137\x72\157\154\x65\137\155\x61\160\160\151\x6e\147"][$blog_id]["\x5f\155\x61\x70\160\151\156\147\x5f\153\x65\x79\137" . $pD]) ? $this->app_config["\155\x6f\x5f\x73\165\142\x73\x69\164\145\x5f\162\x6f\x6c\145\137\155\141\x70\x70\151\x6e\x67"][$blog_id]["\x5f\155\x61\x70\160\x69\156\147\137\x6b\145\171\x5f" . $pD] : '';
        if (!(isset($this->app_config["\x6d\x6f\137\163\165\142\x73\151\x74\145\x5f\x72\157\x6c\x65\137\x6d\141\x70\160\151\x6e\x67"][$blog_id]["\145\170\x74\162\141\x63\164\x5f\145\155\141\151\154\x5f\144\157\155\x61\x69\156\x5f\146\157\x72\x5f\162\157\154\145\x6d\x61\x70\160\x69\156\x67"]) && boolval($this->app_config["\x6d\157\137\163\165\x62\x73\151\164\x65\x5f\x72\157\154\x65\137\155\141\x70\x70\151\x6e\x67"][$blog_id]["\145\170\164\x72\x61\x63\x74\x5f\145\x6d\x61\151\x6c\137\x64\x6f\155\141\x69\x6e\137\x66\x6f\x72\137\x72\x6f\154\x65\x6d\x61\160\160\151\x6e\x67"]))) {
            goto RwP;
        }
        if (!(strpos($iG, "\x40") === 0)) {
            goto wvR;
        }
        $iG = ltrim($iG, "\x40");
        wvR:
        RwP:
        array_push($Wf, $iG);
        foreach ($this->group_name as $kl) {
            $kl = is_bool($kl) ? $kl ? "\164\x72\x75\x65" : "\x66\141\x6c\163\x65" : (is_int($kl) ? strval($kl) : $kl);
            $rY = array_map("\x74\162\x69\x6d", explode("\x3b", $iG));
            $nV = isset($this->app_config["\x6d\157\137\x73\165\x62\163\x69\x74\x65\x5f\x72\157\x6c\145\x5f\155\x61\160\x70\151\156\x67"][$blog_id]["\x5f\155\x61\x70\160\x69\x6e\147\137\166\141\154\x75\145\137" . $pD]) ? $this->app_config["\155\157\137\163\x75\x62\163\151\x74\145\137\x72\x6f\154\x65\x5f\155\141\x70\x70\151\156\147"][$blog_id]["\x5f\155\141\160\x70\151\x6e\147\x5f\166\x61\x6c\x75\145\x5f" . $pD] : '';
            $x4 = array_map("\x73\x74\162\x76\141\154", $this->group_name);
            $L5 = empty(array_diff($rY, $x4));
            $VX = array_map("\164\x72\151\x6d", explode("\54", $kl));
            $o8 = array_intersect($rY, $VX) == $rY;
            if (!($L5 || $o8)) {
                goto ouu;
            }
            if (!$nV) {
                goto xRj;
            }
            if (!(0 === $vk)) {
                goto vYh;
            }
            $M0->set_role('');
            vYh:
            $M0->add_role($nV);
            $vk++;
            xRj:
            ouu:
            g86:
        }
        vRz:
        x_8:
        $pD++;
        goto aEh;
        EBq:
        if (!(isset($this->app_config["\x6d\x6f\137\x73\165\142\163\x69\x74\145\x5f\162\157\154\x65\137\x6d\141\160\x70\x69\156\x67"][$blog_id]["\162\145\163\x74\x72\151\x63\164\137\x6c\157\147\151\156\x5f\146\157\162\x5f\x6d\141\x70\x70\145\144\x5f\x72\157\154\x65\x73"]) && 0 !== $this->app_config["\x6d\157\137\163\x75\142\163\x69\164\x65\x5f\x72\157\x6c\145\137\x6d\141\160\160\x69\x6e\147"][$blog_id]["\x72\x65\x73\x74\x72\151\x63\x74\137\154\157\147\x69\x6e\137\x66\157\162\137\155\141\x70\x70\145\x64\137\x72\x6f\x6c\x65\x73"])) {
            goto oJI;
        }
        Mo_Oauth_Debug::mo_oauth_log("\105\x6e\x61\142\x6c\145\x64\40\146\145\x61\164\165\162\x65\72\x20\x44\157\40\x4e\x6f\164\40\141\x6c\x6c\x6f\167\40\154\x6f\x67\x69\x6e\40\x69\x66\40\162\x6f\x6c\145\163\40\x61\162\145\x20\x6e\x6f\x74\x20\x6d\141\160\160\x65\x64");
        if (!($vk === 0)) {
            goto PUO;
        }
        require_once ABSPATH . "\167\160\x2d\141\144\x6d\x69\x6e\57\x69\x6e\143\x6c\x75\144\x65\x73\57\x75\163\145\x72\x2e\160\x68\x70";
        $oQ = !empty($this->app_config["\155\x6f\137\163\165\x62\163\x69\x74\x65\x5f\162\157\154\x65\137\x6d\141\x70\x70\x69\x6e\147"][$blog_id]["\x64\157\137\x6e\157\x74\x5f\x72\145\155\157\x76\145\x5f\x65\x78\x69\163\x74\151\x6e\x67\x5f\165\x73\x65\x72"]) && boolval($this->app_config["\x6d\x6f\x5f\163\165\x62\163\x69\164\145\137\162\157\154\145\137\155\x61\160\x70\x69\x6e\x67"][$blog_id]["\144\x6f\x5f\156\157\x74\x5f\162\x65\155\157\x76\145\137\145\x78\x69\163\164\x69\x6e\x67\137\x75\163\x65\162"]);
        if (!$oQ) {
            goto M4B;
        }
        Mo_Oauth_Debug::mo_oauth_log("\116\x6f\x74\x20\144\x65\x6c\145\x74\x69\x6e\147\40\164\x68\145\x20\x75\163\x65\162\40\x69\x66\40\x74\x68\x65\151\162\x20\162\x6f\x6c\145\x61\x20\x61\162\x65\40\156\157\164\x20\155\141\x70\x70\145\x64\x2e");
        M4B:
        if (!(!has_filter("\155\157\137\162\145\x73\164\162\151\x63\x74\x5f\167\160\137\x75\163\x65\162\x5f\x64\x65\x6c\145\x74\x65") && ($this->is_new_user || !$oQ))) {
            goto VnS;
        }
        \wp_delete_user($this->user_id);
        VnS:
        global $Qc;
        $cJ = "\131\157\x75\40\144\157\x20\x6e\157\164\40\x68\x61\x76\x65\40\x70\145\x72\155\151\163\163\151\x6f\x6e\x73\x20\x74\157\x20\154\157\147\x69\156\x20\x77\151\x74\x68\40\x79\x6f\x75\x72\40\143\x75\x72\162\x65\156\164\x20\x72\157\154\145\x73\x2e\x20\120\154\145\x61\163\145\40\x63\157\156\x74\141\143\164\x20\x74\x68\x65\40\101\x64\x6d\151\x6e\x69\163\164\162\141\x74\157\x72\56";
        $Qc->handle_error($cJ);
        Mo_Oauth_Debug::mo_oauth_log("\x4f\156\x6c\x79\40\165\163\x65\x72\x20\x77\x69\x74\x68\40\x6d\141\160\x70\145\x64\x20\x72\x6f\x6c\145\40\x77\151\x6c\154\x20\142\145\x20\141\x6c\154\157\167\40\x74\x6f\x20\x6c\x6f\x67\x69\x6e\54\40\x63\x68\x65\143\153\x20\162\157\154\145\40\x6d\x61\160\160\x69\x6e\147\56");
        wp_die($cJ);
        PUO:
        oJI:
        if (!empty($this->app_config["\x6d\x6f\x5f\163\x75\142\163\151\x74\x65\x5f\x72\157\x6c\145\137\155\x61\x70\x70\x69\156\147"][$blog_id]["\x72\x65\163\x74\162\x69\143\164\x5f\154\x6f\147\151\x6e\x5f\146\157\162\x5f\x6d\x61\x70\x70\145\144\137\162\157\154\x65\163"])) {
            goto Q59;
        }
        if (0 === $vk && isset($this->app_config["\155\x6f\x5f\x73\x75\x62\163\151\164\x65\x5f\162\x6f\154\x65\137\155\x61\x70\160\151\156\x67"][$blog_id]["\x5f\155\x61\x70\x70\x69\156\x67\x5f\x76\x61\x6c\x75\x65\137\x64\145\146\141\x75\x6c\164"]) && "\x66\141\154\163\145" !== $this->app_config["\155\x6f\137\x73\x75\x62\163\151\x74\145\x5f\x72\157\x6c\145\x5f\155\141\160\x70\x69\156\147"][$blog_id]["\137\x6d\x61\x70\160\151\156\x67\137\166\x61\154\165\x65\x5f\144\x65\x66\141\x75\x6c\164"]) {
            goto B78;
        }
        if (0 === $vk && empty($this->app_config["\x6d\157\x5f\x73\x75\x62\163\x69\x74\145\x5f\162\157\x6c\x65\137\155\x61\x70\160\x69\x6e\147"][$blog_id]["\137\x6d\x61\160\160\x69\x6e\147\x5f\166\141\x6c\165\x65\x5f\x64\x65\146\141\165\x6c\x74"])) {
            goto DXD;
        }
        goto pfh;
        B78:
        $P3 = explode("\54", $this->app_config["\155\x6f\x5f\163\x75\142\163\151\164\145\137\x72\x6f\x6c\x65\x5f\155\x61\x70\160\x69\x6e\147"][$blog_id]["\137\x6d\141\x70\160\151\x6e\147\137\x76\141\154\165\145\137\x64\x65\146\141\165\154\164"]);
        $vk = 0;
        foreach ($P3 as $nJ) {
            if (!(0 === $vk)) {
                goto vmt;
            }
            $M0->set_role('');
            vmt:
            $nJ = strtolower($nJ);
            $M0->add_role(trim($nJ));
            $vk++;
            FU3:
        }
        yDo:
        Mo_Oauth_Debug::mo_oauth_log("\x44\145\146\x61\x75\x6c\164\x20\x72\x6f\x6c\x65\40\141\x73\x73\x69\147\x6e\x65\x64\40\164\x6f\40\165\163\x65\x72");
        goto pfh;
        DXD:
        $M0->set_role("\x73\x75\x62\x73\x63\162\151\142\x65\x72");
        pfh:
        Q59:
        $this->sent_attributes_to_integrator($Lc, $this->is_new_user);
        ZGs:
    }
}
