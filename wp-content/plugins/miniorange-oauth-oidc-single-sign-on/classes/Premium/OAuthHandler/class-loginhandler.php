<?php


namespace MoOauthClient\Premium;

use MoOauthClient\Standard\LoginHandler as StandardLoginHandler;
use MoOauthClient\GrantTypes\Implicit;
use MoOauthClient\GrantTypes\Password;
use MoOauthClient\GrantTypes\JWSVerify;
use MoOauthClient\GrantTypes\JWTUtils;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
use MoOauthClient\Premium\MappingHandler;
use MoOauthClient\StorageManager;
use MoOauthClient\MO_Oauth_Debug;
class LoginHandler extends StandardLoginHandler
{
    private $implicit_handler;
    private $app_name = '';
    private $group_mapping_attr = false;
    private $resource_owner = false;
    public function __construct()
    {
        global $Qc;
        parent::__construct();
        add_filter("\155\x6f\x5f\141\x75\x74\x68\x5f\x75\x72\x6c\x5f\x69\x6e\x74\x65\162\156\141\x6c", array($this, "\x6d\157\x5f\157\141\x75\164\150\137\x63\154\151\145\x6e\x74\137\x67\145\156\x65\x72\x61\164\145\137\x61\x75\164\x68\x6f\x72\151\172\141\164\151\157\156\137\165\x72\x6c"), 5, 2);
        add_action("\167\160\x5f\146\x6f\157\x74\145\162", array($this, "\155\x6f\x5f\157\x61\x75\x74\150\137\143\x6c\151\x65\156\x74\137\x69\x6d\160\154\151\143\x69\x74\x5f\x66\x72\x61\x67\155\145\x6e\164\x5f\x68\x61\x6e\x64\154\145\x72"));
        add_action("\x6d\x6f\x5f\x6f\141\165\x74\150\x5f\162\145\x73\164\162\151\x63\164\137\145\x6d\x61\151\x6c\x73", array($this, "\155\157\x5f\157\x61\165\164\x68\x5f\x63\x6c\x69\x65\156\164\x5f\x72\x65\163\164\162\x69\143\x74\137\x65\155\141\x69\x6c\163"), 10, 2);
        add_action("\155\x6f\137\x6f\141\165\x74\x68\137\143\x6c\151\x65\x6e\x74\137\x6d\x61\x70\x5f\x72\157\154\145\163", array($this, "\x6d\x6f\x5f\x6f\x61\165\x74\150\x5f\143\x6c\151\145\156\164\x5f\x6d\141\160\x5f\162\157\x6c\145\x73"), 10, 1);
        add_action("\x69\156\151\x74", array($this, "\x64\151\163\141\x62\154\x65\x5f\141\x64\x6d\151\x6e\x5f\142\141\x72"));
        $qd = $Qc->mo_oauth_client_get_option("\x6d\157\137\x6f\x61\165\x74\x68\137\x65\156\x61\x62\154\x65\x5f\157\x61\165\164\150\137\x77\160\x5f\x6c\157\x67\151\156");
        if (!$qd) {
            goto NFs;
        }
        remove_filter("\x61\165\x74\150\x65\x6e\x74\x69\143\141\x74\145", "\x77\160\x5f\x61\165\164\150\x65\x6e\164\151\x63\141\164\x65\137\165\163\x65\x72\x6e\x61\x6d\x65\x5f\x70\x61\163\163\x77\157\x72\x64", 20, 3);
        $wm = new Password(true);
        add_filter("\141\x75\x74\x68\x65\156\x74\x69\143\141\164\145", array($wm, "\155\157\x5f\157\141\x75\164\150\x5f\x77\160\137\x6c\x6f\x67\151\156"), 20, 3);
        NFs:
    }
    public function mo_oauth_client_restrict_emails($Rd, $vV)
    {
        global $Qc;
        $cD = isset($vV["\162\x65\x73\164\162\151\143\x74\x65\144\137\x64\157\155\x61\151\x6e\163"]) ? $vV["\x72\145\x73\x74\x72\x69\143\x74\x65\x64\137\144\157\x6d\x61\151\156\163"] : '';
        if (!empty($cD)) {
            goto n6t;
        }
        return;
        n6t:
        MO_Oauth_Debug::mo_oauth_log("\122\145\x73\164\162\151\143\x74\x65\144\40\x64\157\x6d\x61\151\x6e\x73\x20\x61\162\145\x20\75\x3e" . $cD);
        $JU = isset($vV["\141\x6c\x6c\x6f\167\137\162\145\x73\x74\162\151\x63\x74\x65\x64\x5f\x64\157\155\x61\x69\156\x73"]) ? $vV["\141\154\x6c\157\167\137\162\145\x73\x74\162\x69\143\164\x65\144\x5f\x64\157\x6d\x61\151\x6e\163"] : '';
        if (!empty($JU)) {
            goto UZ_;
        }
        $JU = false;
        UZ_:
        if (!($JU !== false)) {
            goto Il5;
        }
        MO_Oauth_Debug::mo_oauth_log("\x4f\x6e\x6c\171\40\x72\x65\163\x74\162\151\143\x74\145\144\x20\144\x6f\155\141\151\x6e\163\x20\141\x72\x65\40\141\x6c\x6c\157\167\x65\x64\56");
        Il5:
        $JU = intval($JU);
        $cD = array_map(function ($qP) {
            return ltrim(trim(strtolower($qP)), "\x40");
        }, explode("\54", $cD));
        $qP = strtolower(substr($Rd, strpos($Rd, "\x40") + 1));
        $tE = in_array($qP, $cD, false);
        $tE = $JU ? !$tE : $tE;
        $mW = !empty($cD) && $tE;
        if (!$mW) {
            goto BnU;
        }
        $cJ = "\131\157\165\x72\40\145\155\141\151\154\40\144\x6f\x6d\x61\x69\x6e\40\151\x73\40\162\x65\x73\x74\162\151\x63\x74\145\144\40\x74\157\40\x61\143\x63\x65\x73\163\40\164\150\x65\x20\167\x65\x62\x73\151\x74\x65";
        $Qc->handle_error($cJ);
        MO_Oauth_Debug::mo_oauth_log("\105\155\x61\151\154\x20\x64\157\155\x61\151\x6e\40\x69\163\40\x72\145\x73\164\162\151\143\x74\x65\x64\54\x20\160\x6c\145\x61\163\145\40\143\157\156\x74\x61\x63\164\40\x61\144\155\x69\x6e\x2e");
        wp_die($cJ);
        BnU:
    }
    public function mo_oauth_client_generate_authorization_url($J9, $wc)
    {
        global $Qc;
        $jy = $Qc->parse_url($J9);
        $vV = $Qc->get_app_by_name($wc)->get_app_config();
        $wg = md5(rand());
        setcookie("\x6d\x6f\137\x6f\141\165\164\150\137\156\x6f\156\x63\145", $wg, time() + 120, "\x2f", '', true, true);
        if (isset($vV["\147\x72\x61\156\x74\x5f\164\171\x70\x65"]) && "\x49\155\160\x6c\151\143\x69\164\40\x47\x72\141\156\164" === $vV["\x67\x72\x61\x6e\x74\137\164\171\160\x65"]) {
            goto hKz;
        }
        if (!(isset($vV["\147\x72\141\156\x74\137\x74\171\x70\x65"]) && "\x48\171\x62\x72\x69\144\x20\107\x72\x61\x6e\164" === $vV["\x67\x72\141\156\x74\137\164\171\x70\145"])) {
            goto stP;
        }
        MO_Oauth_Debug::mo_oauth_log("\107\x72\x61\x6e\164\72\x20\x48\171\142\x72\151\144\x20\107\162\141\156\164");
        $M5 = isset($vV["\155\157\137\157\141\x75\x74\150\x5f\x72\145\x73\x70\157\156\x73\145\137\164\171\160\145"]) && !empty($vV["\x6d\157\x5f\x6f\x61\165\164\150\x5f\162\x65\x73\x70\x6f\x6e\x73\x65\x5f\164\171\160\x65"]) ? $vV["\155\157\x5f\157\x61\x75\x74\150\137\162\145\x73\x70\x6f\x6e\163\x65\137\164\171\160\x65"] : "\164\x6f\x6b\x65\156\x25\x32\60\151\144\x5f\x74\x6f\153\145\156\45\x32\60\x63\x6f\x64\x65";
        $jy["\x71\x75\145\x72\x79"]["\x72\x65\163\x70\x6f\x6e\163\x65\x5f\x74\x79\160\145"] = $M5;
        return $Qc->generate_url($jy);
        stP:
        goto YTq;
        hKz:
        MO_Oauth_Debug::mo_oauth_log("\x47\162\141\156\x74\x3a\40\111\x6d\x70\x6c\x69\143\151\x74\x20\107\x72\141\x6e\x74");
        $jy["\161\x75\x65\162\x79"]["\156\157\x6e\143\145"] = $wg;
        $jy["\x71\x75\145\x72\x79"]["\162\x65\163\160\157\x6e\163\x65\x5f\164\x79\160\145"] = "\x74\157\153\145\156";
        $M5 = isset($vV["\155\157\x5f\x6f\141\x75\x74\150\137\x72\145\x73\x70\x6f\x6e\x73\145\137\x74\171\x70\x65"]) && !empty($vV["\155\157\137\x6f\x61\165\164\x68\137\162\x65\x73\160\x6f\156\x73\145\x5f\x74\x79\x70\145"]) ? $vV["\155\x6f\x5f\157\x61\x75\x74\x68\x5f\x72\x65\x73\x70\x6f\156\163\145\137\164\171\x70\x65"] : "\x74\157\153\x65\156";
        $jy["\x71\x75\x65\x72\171"]["\162\x65\163\160\157\x6e\x73\145\137\x74\x79\160\x65"] = $M5;
        return $Qc->generate_url($jy);
        YTq:
        return $J9;
    }
    public function disable_admin_bar()
    {
        global $Qc;
        $current_user = wp_get_current_user();
        $vV = $Qc->get_plugin_config();
        $OF = $vV->get_config("\150\x69\144\x65\x5f\141\144\x6d\151\x6e\x5f\142\141\x72");
        if (!($OF == "\61")) {
            goto NIC;
        }
        if (!$current_user->exists()) {
            goto ZQQ;
        }
        $SK = $current_user->roles;
        if (in_array("\141\144\x6d\x69\156\151\x73\x74\162\141\164\157\162", $SK)) {
            goto G5u;
        }
        show_admin_bar(false);
        G5u:
        ZQQ:
        NIC:
    }
    public function mo_oauth_client_map_roles($Kl)
    {
        $Eu = isset($Kl["\141\160\x70\137\x63\157\156\146\151\147"]) && !empty($Kl["\141\160\x70\137\143\157\156\146\151\147"]) ? $Kl["\x61\160\160\x5f\x63\x6f\156\x66\x69\147"] : [];
        $V7 = isset($Eu["\162\157\154\145\137\155\141\160\x70\151\x6e\147\137\164\x79\160\145"]) ? $Eu["\162\157\x6c\x65\137\x6d\141\160\x70\151\x6e\x67\x5f\164\171\x70\x65"] : 1;
        $blog_id = get_current_blog_id();
        if ($V7 == 1) {
            goto r2I;
        }
        $et = isset($Eu["\155\157\x5f\163\x75\142\163\151\164\145\x5f\162\157\154\x65\x5f\x6d\141\x70\x70\x69\x6e\147"][$blog_id]["\x67\162\x6f\165\160\x6e\141\155\x65\137\141\164\164\162\151\142\x75\x74\x65"]) && '' !== $Eu["\x6d\157\x5f\163\165\142\163\x69\x74\145\137\162\157\154\145\137\155\x61\160\160\151\156\x67"][$blog_id]["\147\x72\157\x75\160\156\141\x6d\145\137\141\164\164\162\151\x62\x75\x74\x65"] ? $Eu["\155\157\x5f\x73\x75\x62\163\151\x74\x65\x5f\x72\x6f\154\145\x5f\155\x61\x70\x70\x69\x6e\x67"][$blog_id]["\x67\162\157\x75\x70\156\141\155\x65\x5f\x61\164\x74\x72\151\142\x75\164\145"] : false;
        goto Bpw;
        r2I:
        $et = isset($Eu["\x67\x72\157\165\160\x6e\x61\x6d\x65\x5f\x61\x74\x74\x72\x69\x62\x75\164\x65"]) && '' !== $Eu["\147\162\x6f\x75\160\x6e\141\x6d\x65\x5f\x61\x74\x74\x72\151\142\165\x74\x65"] ? $Eu["\x67\x72\x6f\165\160\156\141\x6d\145\x5f\x61\164\164\162\x69\x62\x75\164\x65"] : false;
        Bpw:
        $by = isset($Kl["\156\x65\167\x5f\x75\x73\145\x72"]) && !empty($Kl["\x6e\145\x77\137\x75\x73\x65\x72"]) ? $Kl["\156\x65\167\x5f\x75\163\145\x72"] : 0;
        global $Qc;
        $gn = false;
        if (isset($Eu["\x65\x6e\141\142\154\x65\137\x72\157\154\145\137\x6d\141\160\x70\x69\156\147"])) {
            goto hNt;
        }
        $Eu["\x65\x6e\x61\x62\x6c\145\x5f\162\157\154\x65\137\155\x61\x70\x70\x69\156\147"] = true;
        $gn = true;
        hNt:
        if (isset($Eu["\137\x6d\x61\x70\160\151\156\x67\137\x76\x61\x6c\x75\x65\x5f\144\x65\146\x61\x75\154\164"])) {
            goto c2N;
        }
        $Eu["\137\155\x61\160\160\x69\x6e\147\137\166\x61\x6c\165\145\x5f\x64\x65\146\141\x75\x6c\x74"] = "\163\x75\x62\163\143\x72\x69\x62\x65\162";
        $gn = true;
        c2N:
        if (!boolval($gn)) {
            goto HH9;
        }
        if (!(isset($Eu["\x63\x6c\x69\x65\156\164\x5f\143\x72\145\x64\x73\x5f\x65\x6e\143\162\160\x79\164\145\x64"]) && boolval($Eu["\143\154\x69\x65\156\x74\137\x63\x72\145\x64\x73\x5f\x65\x6e\x63\162\160\x79\164\x65\144"]))) {
            goto fhR;
        }
        $Eu["\143\x6c\151\x65\156\x74\x5f\151\x64"] = $Qc->mooauthencrypt($Eu["\x63\x6c\151\x65\156\x74\137\x69\144"]);
        $Eu["\x63\x6c\151\145\156\164\x5f\163\x65\x63\x72\145\164"] = $Qc->mooauthencrypt($Eu["\143\154\x69\145\156\164\x5f\x73\x65\143\x72\x65\x74"]);
        fhR:
        $Qc->set_app_by_name($Kl["\141\160\160\x5f\156\x61\155\145"], $Eu);
        HH9:
        $this->resource_owner = isset($Kl["\x72\x65\x73\157\x75\162\x63\x65\x5f\157\167\156\x65\x72"]) && !empty($Kl["\162\145\163\157\x75\x72\143\x65\x5f\157\x77\x6e\x65\162"]) ? $Kl["\162\145\163\x6f\165\162\143\145\137\157\167\156\x65\162"] : [];
        $rX = array_map("\x74\162\x69\155", explode("\x3b", $et));
        MO_Oauth_Debug::mo_oauth_log("\107\162\157\165\160\40\x6d\x61\160\x70\x69\x6e\x67\x20\141\162\x72\141\x79\x20\x3d\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log($rX);
        $Ay = array();
        foreach ($rX as $nV) {
            $YH = $this->get_group_mapping_attribute($this->resource_owner, false, $nV);
            if (!(!is_array($YH) && !empty($YH))) {
                goto iOw;
            }
            $YH = strval($YH);
            if (strpos($YH, "\73") !== false) {
                goto ipS;
            }
            $na = json_decode($YH, true);
            if (is_array($na)) {
                goto V0l;
            }
            if ($na === NULL || is_numeric($na)) {
                goto YrC;
            }
            $YH = [$na];
            goto qYp;
            V0l:
            $YH = $na;
            goto qYp;
            YrC:
            $YH = [$YH];
            qYp:
            goto SOw;
            ipS:
            $YH = explode("\x3b", $YH);
            SOw:
            iOw:
            array_push($Ay, $YH);
            cET:
        }
        QhA:
        $Ay = array_filter($Ay);
        $this->group_mapping_attr = call_user_func_array("\141\162\162\141\x79\x5f\x6d\145\162\x67\x65", $Ay);
        MO_Oauth_Debug::mo_oauth_log("\x47\x72\x6f\x75\x70\x20\x6d\141\160\x70\x69\156\147\x20\141\x74\164\162\x20\166\141\154\165\x65\x20\75\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log($this->group_mapping_attr);
        $Rw = new MappingHandler(isset($Kl["\165\x73\x65\x72\x5f\x69\x64"]) && is_numeric($Kl["\x75\163\x65\162\137\x69\144"]) ? intval($Kl["\x75\163\x65\162\x5f\151\x64"]) : 0, $Eu, isset($this->group_mapping_attr) ? $this->group_mapping_attr : '', isset($Kl["\156\145\x77\137\x75\x73\145\x72"]) ? \boolval($Kl["\x6e\x65\167\x5f\165\x73\145\162"]) : true);
        $vV = $Kl["\143\x6f\x6e\x66\x69\147"];
        if (!($by || (!isset($vV["\153\x65\145\160\137\x65\x78\x69\163\164\x69\x6e\x67\137\165\163\145\x72\x73"]) || 1 !== intval($vV["\x6b\x65\x65\160\x5f\x65\x78\x69\163\x74\x69\156\147\137\165\x73\145\162\x73"])))) {
            goto eBK;
        }
        $Rw->apply_custom_attribute_mapping(is_array($this->resource_owner) ? $this->resource_owner : []);
        MO_Oauth_Debug::mo_oauth_log("\143\x75\163\x74\157\x6d\40\x61\x74\164\162\x69\x62\165\x74\x65\x20\155\141\160\x70\151\156\147\x20\x64\157\x6e\x65\x2e");
        eBK:
        $jJ = false;
        $jJ = apply_filters("\x6d\157\137\157\x61\165\x74\x68\137\143\154\x69\x65\x6e\x74\x5f\165\x70\144\x61\x74\x65\137\141\x64\x6d\x69\x6e\x5f\x72\x6f\x6c\x65", $jJ);
        if (!$jJ) {
            goto Uvm;
        }
        MO_Oauth_Debug::mo_oauth_log("\101\144\155\x69\156\40\122\157\154\x65\x20\x77\x69\x6c\x6c\x20\142\x65\x20\x75\x70\144\141\x74\x65\x64");
        Uvm:
        if (!(user_can($Kl["\165\163\145\x72\x5f\151\144"], "\141\144\x6d\x69\x6e\x69\x73\x74\x72\141\164\157\162") && !$jJ)) {
            goto n2B;
        }
        MO_Oauth_Debug::mo_oauth_log("\101\144\155\x69\156\40\x52\157\154\x65\x20\x63\141\156\x20\156\157\164\x20\142\x65\x20\165\160\x64\141\x74\x65\x64");
        return;
        n2B:
        if ($V7 == 1) {
            goto Dra;
        }
        if (!($by || !user_can($Kl["\165\x73\145\x72\137\151\144"], "\162\x65\141\144") || !(isset($Eu["\155\x6f\x5f\x73\165\x62\163\x69\x74\145\x5f\162\157\154\x65\137\x6d\x61\160\x70\x69\x6e\147"][$blog_id]["\x6b\145\145\x70\x5f\145\170\151\163\x74\x69\156\x67\137\165\163\x65\162\137\162\157\154\x65\x73"]) && 1 === intval($Eu["\155\157\137\x73\165\142\163\x69\x74\145\137\x72\x6f\x6c\x65\x5f\x6d\141\160\160\x69\x6e\x67"][$blog_id]["\153\x65\145\x70\137\x65\x78\x69\x73\x74\151\156\147\x5f\165\x73\145\x72\x5f\x72\x6f\154\145\x73"])))) {
            goto CtM;
        }
        $Rw->apply_role_mapping(is_array($this->resource_owner) ? $this->resource_owner : []);
        if (!(has_action("\143\165\163\x74\157\155\137\143\150\145\x63\x6b\x5f\x73\165\x70\145\162\137\x61\144\155\151\156") && ($by || !(isset($Eu["\153\145\145\160\137\x65\x78\x69\163\164\151\x6e\x67\x5f\165\x73\145\x72\137\162\157\154\x65\x73"][$blog_id]) && 1 === intval($Eu["\153\145\145\160\x5f\145\x78\x69\x73\164\x69\x6e\x67\x5f\x75\163\x65\162\x5f\162\x6f\x6c\x65\163"][$blog_id]))))) {
            goto NWJ;
        }
        do_action("\143\x75\x73\x74\157\x6d\x5f\143\150\145\143\x6b\137\x73\x75\160\x65\x72\137\141\x64\x6d\x69\156", $Kl["\165\x73\145\x72\x5f\151\144"], $Eu["\x6d\157\137\x73\165\142\163\x69\x74\x65\x5f\x72\157\154\x65\137\155\141\x70\160\x69\156\x67"][$blog_id]);
        NWJ:
        CtM:
        goto w6b;
        Dra:
        $Rw->apply_role_mapping(is_array($this->resource_owner) ? $this->resource_owner : []);
        if (!(has_action("\x63\165\163\164\157\155\137\x63\150\145\x63\x6b\137\x73\165\x70\x65\x72\x5f\x61\x64\x6d\x69\156") && ($by || !(isset($Eu["\x6b\x65\x65\x70\137\x65\170\x69\163\x74\x69\156\x67\x5f\165\163\145\162\x5f\x72\157\154\145\163"]) && 1 === intval($Eu["\153\145\145\160\137\x65\x78\x69\163\x74\x69\156\147\x5f\165\x73\x65\162\137\x72\157\x6c\x65\x73"]))))) {
            goto eFS;
        }
        do_action("\143\165\x73\164\157\x6d\x5f\143\x68\145\x63\153\137\x73\165\x70\x65\x72\137\x61\144\155\x69\156", $Kl["\165\x73\x65\162\137\x69\144"], $Eu);
        eFS:
        w6b:
    }
    public function mo_oauth_client_implicit_fragment_handler()
    {
        echo "\x9\x9\x9\74\163\x63\x72\x69\x70\x74\76\12\11\11\11\x9\146\x75\x6e\x63\x74\x69\x6f\x6e\x20\143\x6f\x6e\x76\145\162\164\x5f\x74\x6f\137\x75\162\x6c\x28\157\142\152\51\x20\173\xa\11\11\x9\11\x9\162\x65\164\x75\162\x6e\40\x4f\x62\152\x65\143\164\xa\11\11\x9\x9\x9\x2e\x6b\x65\x79\x73\x28\x6f\x62\152\51\12\x9\x9\x9\11\11\x2e\155\x61\x70\x28\153\40\75\x3e\x20\x60\44\x7b\145\156\143\157\x64\145\x55\122\x49\x43\157\x6d\160\x6f\156\145\x6e\x74\50\x6b\51\175\75\x24\x7b\145\156\143\157\144\x65\x55\122\x49\x43\157\x6d\x70\x6f\x6e\145\156\164\50\157\142\152\x5b\x6b\x5d\x29\175\x60\51\12\x9\11\11\11\11\56\152\x6f\x69\x6e\x28\47\x26\47\x29\73\12\x9\x9\x9\x9\175\xa\12\x9\11\11\x9\146\165\x6e\143\x74\x69\x6f\156\40\x70\x61\x73\x73\x5f\164\x6f\137\142\x61\143\153\145\x6e\x64\50\51\x20\x7b\12\x9\x9\11\x9\x9\151\x66\x28\167\151\156\144\157\167\x2e\x6c\x6f\143\x61\164\x69\157\x6e\56\150\141\163\150\x29\40\173\xa\x9\x9\x9\x9\x9\x9\x76\141\x72\x20\x68\x61\x73\150\x20\75\x20\167\x69\156\144\157\x77\56\154\x6f\x63\x61\x74\x69\x6f\156\56\150\141\x73\x68\73\xa\11\x9\x9\11\11\11\166\x61\x72\40\145\154\x65\155\x65\156\164\163\40\75\40\x7b\x7d\73\12\x9\11\x9\11\x9\11\150\141\x73\150\56\x73\x70\154\x69\164\50\x22\43\42\51\x5b\x31\x5d\x2e\163\x70\154\151\x74\50\42\46\x22\51\56\x66\x6f\x72\105\141\x63\150\50\x65\154\x65\x6d\x65\156\x74\x20\x3d\x3e\x20\173\12\x9\x9\11\11\x9\x9\11\166\x61\x72\40\166\141\x72\x73\x20\75\40\145\x6c\145\x6d\x65\x6e\164\56\x73\160\x6c\x69\164\50\x22\x3d\42\x29\73\12\x9\x9\11\x9\11\11\11\145\154\x65\x6d\x65\156\164\x73\133\x76\x61\x72\163\x5b\60\x5d\135\x20\x3d\40\166\141\162\163\x5b\x31\135\73\12\11\11\11\11\x9\x9\175\51\x3b\xa\11\x9\11\11\11\x9\x69\146\x28\50\x22\141\143\143\145\163\x73\137\x74\x6f\153\145\156\42\40\x69\156\40\145\x6c\145\x6d\x65\x6e\x74\x73\x29\40\174\x7c\40\x28\42\x69\x64\x5f\164\157\x6b\145\156\42\40\x69\156\40\145\x6c\145\155\145\x6e\x74\163\x29\40\174\x7c\x20\x28\x22\x74\x6f\153\145\x6e\42\x20\x69\156\x20\x65\154\x65\155\x65\x6e\164\x73\x29\x29\40\x7b\12\x9\11\x9\11\x9\x9\x9\x69\x66\x28\x77\x69\x6e\x64\x6f\x77\56\154\157\143\141\x74\151\157\x6e\x2e\x68\x72\x65\146\56\x69\156\x64\145\x78\117\146\50\x22\77\42\x29\40\41\x3d\x3d\x20\55\61\51\40\173\12\11\x9\x9\x9\x9\x9\x9\11\167\151\x6e\144\157\x77\x2e\x6c\x6f\143\x61\x74\x69\157\156\40\75\40\50\167\x69\156\144\157\x77\x2e\154\157\x63\x61\164\x69\x6f\x6e\56\150\162\x65\x66\x2e\x73\160\x6c\151\x74\x28\42\x3f\42\x29\133\x30\135\40\x2b\40\167\x69\156\144\x6f\167\x2e\x6c\157\x63\x61\164\151\x6f\156\56\x68\141\163\x68\51\x2e\163\160\154\151\164\x28\47\x23\47\51\x5b\x30\x5d\40\x2b\40\42\77\x22\x20\53\x20\x63\x6f\156\x76\145\x72\x74\137\x74\157\x5f\165\162\154\50\x65\154\x65\x6d\145\156\164\x73\51\73\12\11\x9\11\x9\11\11\x9\175\40\145\154\x73\x65\x20\173\12\x9\x9\x9\x9\x9\11\11\11\167\151\x6e\144\157\x77\56\154\x6f\143\x61\164\151\x6f\156\40\x3d\40\x77\151\x6e\144\x6f\x77\x2e\154\157\x63\x61\164\151\157\156\x2e\150\x72\x65\x66\56\x73\x70\x6c\x69\x74\x28\47\x23\47\51\x5b\60\x5d\40\x2b\x20\42\x3f\42\x20\x2b\40\143\x6f\x6e\166\145\x72\164\137\x74\x6f\x5f\165\162\x6c\x28\145\154\x65\x6d\145\x6e\164\x73\51\73\12\x9\11\x9\x9\x9\x9\11\x7d\12\11\11\x9\11\x9\11\175\xa\x9\11\x9\x9\x9\x7d\xa\11\x9\x9\11\x7d\xa\xa\11\x9\11\x9\x70\141\x73\163\x5f\164\157\x5f\142\141\x63\153\145\x6e\144\x28\51\x3b\xa\11\x9\11\x3c\57\x73\x63\162\151\160\164\76\xa\12\x9\11";
    }
    private function check_state($JJ)
    {
        global $Qc;
        $P2 = urldecode($JJ->get_query_param("\163\x74\x61\164\145"));
        $P2 = str_replace("\x25\x33\x64", "\x3d", $P2);
        if (!empty($P2)) {
            goto HJg;
        }
        if (isset($_COOKIE["\x73\x74\x61\164\145\x5f\160\x61\162\x61\155"])) {
            goto H1j;
        }
        if (isset($_GET["\163\164\x61\164\x65"]) && !empty($_GET["\x73\x74\141\164\x65"])) {
            goto fRy;
        }
        $VQ = new StorageManager();
        if (!is_multisite()) {
            goto mIC;
        }
        $VQ->add_replace_entry("\142\154\x6f\147\137\151\x64", 1);
        mIC:
        $ec = $Qc->get_app_by_name();
        $wc = isset($_GET["\141\x70\160\x5f\156\x61\x6d\145"]) ? sanitize_text_field(wp_unslash($_GET["\141\x70\160\x5f\x6e\141\155\x65"])) : $ec->get_app_name();
        $vV = $ec->get_app_config();
        $Br = $vV["\x72\x65\x64\151\x72\145\143\x74\137\x75\x72\x69"];
        $YC = parse_url($Br);
        if (!(isset($vV["\147\162\141\156\x74\137\x74\x79\x70\x65"]) && $vV["\147\x72\141\x6e\x74\137\164\x79\160\145"] === "\x41\x75\x74\x68\157\x72\151\x7a\141\x74\x69\157\156\x20\x43\157\144\145\40\107\x72\x61\156\x74" && isset($_SERVER["\122\105\121\125\105\x53\124\x5f\125\122\111"]) && strpos(trim($YC["\x70\141\x74\x68"]), urldecode($_SERVER["\122\x45\121\x55\x45\123\x54\137\125\122\111"])) === false)) {
            goto xkO;
        }
        return;
        xkO:
        $VQ->add_replace_entry("\141\160\x70\156\141\155\x65", $wc);
        $P2 = $VQ->get_state();
        goto FMy;
        H1j:
        $P2 = sanitize_text_field(wp_unslash($_COOKIE["\x73\x74\141\164\145\137\x70\141\162\141\x6d"]));
        goto FMy;
        fRy:
        $P2 = sanitize_text_field(wp_unslash($_GET["\163\x74\x61\164\x65"]));
        FMy:
        HJg:
        $ww = new StorageManager($P2);
        if (!is_wp_error($ww)) {
            goto KCM;
        }
        $Qc->handle_error($ww->get_error_message());
        wp_die(wp_kses($ww->get_error_message(), \mo_oauth_get_valid_html()));
        KCM:
        $wX = $ww->get_value("\165\151\144");
        if (!($wX && MO_UID === $wX)) {
            goto MX2;
        }
        $this->app_name = $ww->get_value("\x61\x70\160\x6e\x61\x6d\x65");
        return $ww;
        MX2:
        return false;
    }
    public function mo_oauth_login_validate()
    {
        if (isset($_REQUEST["\155\x6f\x5f\x6c\157\x67\151\x6e\137\x70\157\x70\x75\x70"]) && 1 == sanitize_text_field(wp_unslash($_REQUEST["\x6d\x6f\x5f\154\157\x67\151\156\x5f\x70\157\160\165\x70"]))) {
            goto RG6;
        }
        parent::mo_oauth_login_validate();
        global $Qc;
        if (!(isset($_REQUEST["\x74\x6f\x6b\145\x6e"]) && !empty($_REQUEST["\164\157\153\145\156"]) || isset($_REQUEST["\x69\144\137\x74\157\153\x65\x6e"]) && !empty($_REQUEST["\x69\144\137\x74\x6f\x6b\x65\x6e"]))) {
            goto KzP;
        }
        if (!(isset($_REQUEST["\164\157\x6b\145\x6e"]) && !empty($_REQUEST["\x74\157\x6b\x65\x6e"]))) {
            goto vEL;
        }
        $sL = $Qc->is_valid_jwt(sanitize_text_field(wp_unslash(urldecode($_REQUEST["\x74\x6f\x6b\x65\x6e"]))));
        if ($sL) {
            goto DXh;
        }
        return;
        DXh:
        vEL:
        if (!(isset($_REQUEST["\156\x6f\x6e\143\145"]) && (isset($_COOKIE["\155\x6f\x5f\x6f\x61\165\x74\150\137\x6e\x6f\x6e\x63\145"]) && sanitize_text_field(wp_unslash($_COOKIE["\x6d\157\137\x6f\141\165\x74\150\x5f\x6e\157\x6e\x63\145"])) != sanitize_text_field(wp_unslash($_REQUEST["\156\157\156\143\x65"]))))) {
            goto Mwj;
        }
        $Qc->handle_error("\x4e\157\156\x63\x65\x20\166\145\x72\151\x66\151\143\x61\164\x69\157\156\x20\151\163\x20\146\x61\x69\154\145\x64\x2e\x20\120\154\145\x61\163\145\x20\x63\x6f\x6e\x74\141\143\x74\40\x74\157\x20\171\157\165\162\40\141\144\x6d\x69\x6e\x69\x73\164\x72\x61\164\x6f\162\x2e");
        wp_die("\x4e\157\x6e\x63\x65\40\x76\x65\162\151\x66\x69\x63\x61\x74\x69\x6f\156\x20\151\163\40\x66\x61\151\x6c\145\144\56\x20\120\154\x65\x61\x73\145\x20\x63\x6f\156\x74\x61\x63\164\x20\x74\x6f\x20\x79\157\x75\x72\x20\141\144\155\x69\x6e\x69\x73\x74\162\141\x74\157\x72\x2e");
        exit;
        Mwj:
        $JJ = new Implicit(isset($_SERVER["\x51\125\x45\122\x59\x5f\123\x54\x52\111\116\107"]) ? sanitize_text_field(wp_unslash($_SERVER["\x51\125\x45\x52\131\x5f\123\x54\x52\x49\116\x47"])) : '');
        $ww = $this->check_state($JJ);
        if (!(!$ww || !method_exists($ww, "\147\x65\x74\137\166\141\x6c\165\145"))) {
            goto dzS;
        }
        return new \WP_Error("\163\x74\x6f\162\x61\147\145\x5f\155\x61\x6e\141\147\x65\162\137\145\x72\162\x6f\x72", "\123\164\x6f\x72\141\x67\x65\40\155\141\x6e\x61\x67\145\162\x20\156\x6f\x74\x20\x61\x76\141\x69\x6c\x61\x62\x6c\145\40\x6f\162\40\x69\156\x76\141\x6c\x69\x64\56");
        dzS:
        $Eu = $Qc->get_app_by_name($ww->get_value("\x61\160\x70\x6e\x61\x6d\x65"));
        $Eu = $Eu ? $Eu->get_app_config() : false;
        if ($ww) {
            goto WJN;
        }
        $KF = "\123\164\x61\x74\145\40\x50\x61\x72\x61\x6d\145\164\x65\x72\x20\144\x69\x64\40\x6e\157\164\40\166\145\x72\x69\x66\x79\x2e\x20\120\x6c\145\141\163\145\x20\x54\162\171\40\x4c\157\x67\x67\x69\x6e\x67\x20\151\156\x20\x61\x67\x61\151\156\x2e";
        $Qc->handle_error($KF);
        MO_Oauth_Debug::mo_oauth_log("\123\164\141\164\145\x20\x50\141\x72\x61\x6d\x65\164\x65\162\x20\144\x69\144\x20\x6e\x6f\x74\x20\166\x65\162\x69\146\x79\56\x20\120\x6c\145\141\x73\145\40\124\x72\x79\x20\114\157\x67\147\151\156\147\40\151\156\40\141\x67\141\151\156\61\56");
        wp_die($KF);
        WJN:
        if (!is_wp_error($JJ)) {
            goto nK1;
        }
        $Qc->handle_error($JJ->get_error_message());
        wp_die(wp_kses($JJ->get_error_message(), \mo_oauth_get_valid_html()));
        MO_Oauth_Debug::mo_oauth_log("\120\x6c\145\x61\x73\x65\x20\x74\162\171\x20\114\157\147\147\x69\156\147\40\x69\156\40\x61\x67\141\x69\156\x2e");
        exit("\x50\x6c\x65\141\163\x65\x20\164\x72\x79\x20\x4c\x6f\147\147\x69\x6e\x67\x20\151\x6e\x20\x61\x67\141\151\x6e\x2e");
        nK1:
        if (!($JJ->get_query_param("\x61\143\x63\x65\163\x73\x5f\164\x6f\x6b\x65\156") && $Eu["\141\x70\x70\137\x74\x79\160\x65"] == "\157\x61\165\x74\150")) {
            goto OMn;
        }
        $ms = isset($_COOKIE["\163\164\141\164\x65\x5f\160\x61\x72\x61\x6d"]) ? sanitize_text_field(wp_unslash($_COOKIE["\163\x74\x61\x74\145\x5f\160\x61\x72\x61\155"])) : '';
        $gC = isset($_REQUEST["\x73\x74\x61\x74\x65"]) ? sanitize_text_field(wp_unslash($_REQUEST["\163\164\141\x74\145"])) : '';
        $P2 = !empty($ms) ? $ms : $gC;
        if (!empty($P2)) {
            goto saM;
        }
        return;
        saM:
        $ww = new StorageManager($P2);
        if (!empty($ww->get_value("\141\160\160\x6e\x61\155\x65"))) {
            goto jDq;
        }
        return;
        jDq:
        $this->check_access_token();
        return;
        OMn:
        $Jj = $JJ->get_jwt_from_query_param();
        if (!is_wp_error($Jj)) {
            goto O8d;
        }
        $Qc->handle_error($Jj->get_error_message());
        MO_Oauth_Debug::mo_oauth_log($Jj->get_error_message());
        wp_die(wp_kses($Jj->get_error_message(), \mo_oauth_get_valid_html()));
        O8d:
        MO_Oauth_Debug::mo_oauth_log("\x4a\x57\x54\40\x54\x6f\153\145\156\40\165\x73\x65\144\40\x66\x6f\162\x20\157\x62\x74\141\x69\156\x69\156\x67\x20\x72\145\x73\157\165\162\x63\145\40\157\167\156\145\x72\x20\75\x3e\40");
        MO_Oauth_Debug::mo_oauth_log($Jj);
        $Lc = $this->handle_jwt($Jj);
        MO_Oauth_Debug::mo_oauth_log("\x52\145\x73\157\165\162\x63\x65\x20\117\167\156\145\162\40\75\x3e\40");
        MO_Oauth_Debug::mo_oauth_log($Lc);
        if (!is_wp_error($Lc)) {
            goto tCj;
        }
        $Qc->handle_error($Lc->get_error_message());
        wp_die(wp_kses($Lc->get_error_message(), \mo_oauth_get_valid_html()));
        tCj:
        if ($Eu) {
            goto UBR;
        }
        $DF = "\123\x74\x61\x74\145\x20\x50\x61\162\x61\155\x65\x74\x65\x72\x20\x64\x69\x64\40\x6e\x6f\x74\x20\166\x65\162\151\146\x79\x2e\40\x50\154\145\141\163\x65\x20\x54\x72\x79\x20\x4c\157\x67\147\151\156\147\40\151\156\40\141\147\x61\151\x6e\62\56";
        $Qc->handle_error($DF);
        MO_Oauth_Debug::mo_oauth_log("\x53\164\141\164\x65\40\120\141\x72\x61\155\x65\164\x65\162\40\144\x69\144\x20\x6e\157\x74\40\166\x65\x72\151\146\171\56\x20\120\x6c\x65\x61\163\145\x20\124\162\x79\x20\114\157\x67\x67\151\156\147\x20\151\156\40\141\147\141\x69\x6e\x2e");
        wp_die($DF);
        UBR:
        if ($Lc) {
            goto QWQ;
        }
        $p_ = "\x4a\127\x54\x20\123\x69\147\156\x61\164\x75\x72\x65\40\144\151\x64\40\156\157\164\40\166\x65\x72\x69\x66\171\x2e\40\x50\x6c\x65\x61\x73\x65\x20\x54\x72\171\x20\x4c\157\147\x67\151\156\147\40\151\x6e\x20\141\x67\141\151\156\x2e";
        $Qc->handle_error($p_);
        MO_Oauth_Debug::mo_oauth_log("\112\127\x54\x20\x53\151\x67\x6e\x61\164\x75\162\x65\40\x64\x69\x64\40\156\x6f\164\x20\166\x65\162\151\x66\171\x2e\x20\x50\154\x65\141\x73\145\40\x54\x72\x79\x20\114\x6f\x67\147\x69\156\x67\x20\151\x6e\x20\x61\147\x61\151\x6e\x2e");
        wp_die($p_);
        QWQ:
        $VE = $ww->get_value("\164\145\163\164\x5f\143\x6f\x6e\146\151\x67");
        $this->resource_owner = $Lc;
        $this->handle_group_details($JJ->get_query_param("\141\143\x63\x65\x73\x73\x5f\164\157\153\x65\x6e"), isset($Eu["\x67\162\x6f\165\160\x64\x65\x74\x61\151\154\163\x75\x72\154"]) ? $Eu["\147\162\157\165\x70\144\x65\x74\x61\x69\x6c\x73\165\x72\x6c"] : '', isset($Eu["\147\x72\157\x75\x70\x6e\x61\155\145\137\141\x74\x74\x72\151\142\x75\164\145"]) ? $Eu["\147\x72\x6f\165\160\156\141\x6d\x65\137\141\164\x74\162\151\142\x75\x74\145"] : '', $VE);
        $ZZ = [];
        $Kh = $this->dropdownattrmapping('', $Lc, $ZZ);
        $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\x61\165\164\150\137\141\x74\x74\162\x5f\156\141\155\x65\137\x6c\151\x73\x74" . $Eu["\165\x6e\151\161\165\x65\x5f\141\160\160\x69\x64"], $Kh);
        $Qc->update_test_config_result($Eu["\x75\x6e\x69\x71\165\x65\137\141\x70\160\151\x64"], $Lc);
        if (!($VE && '' !== $VE)) {
            goto FxX;
        }
        $this->render_test_config_output($Lc);
        exit;
        FxX:
        MO_Oauth_Debug::mo_oauth_log("\102\x65\x66\x6f\x72\145\40\x68\x61\156\144\x6c\x65\40\163\x73\157\x31");
        $this->handle_sso($Eu["\x75\156\151\x71\x75\x65\137\x61\x70\160\x69\x64"], $Eu, $Lc, $ww->get_state(), $JJ->get_query_param());
        KzP:
        if (!(isset($_REQUEST["\x68\165\142\x6c\145\164"]) || isset($_REQUEST["\160\157\162\164\141\x6c\137\144\x6f\x6d\x61\x69\x6e"]))) {
            goto qO3;
        }
        return;
        qO3:
        if (!(isset($_REQUEST["\141\143\x63\x65\163\x73\x5f\164\x6f\x6b\x65\156"]) && '' !== $_REQUEST["\141\x63\143\x65\x73\163\137\x74\157\x6b\145\x6e"])) {
            goto LHo;
        }
        $ms = isset($_COOKIE["\x73\164\x61\164\x65\137\x70\x61\x72\141\155"]) ? sanitize_text_field(wp_unslash($_COOKIE["\x73\x74\141\x74\x65\137\x70\141\x72\141\155"])) : '';
        $gC = isset($_REQUEST["\163\164\141\164\145"]) ? sanitize_text_field(wp_unslash($_REQUEST["\x73\164\x61\164\x65"])) : '';
        $P2 = !empty($ms) ? $ms : $gC;
        if (!empty($P2)) {
            goto swl;
        }
        return;
        swl:
        $ww = new StorageManager($P2);
        if (!empty($ww->get_value("\x61\x70\160\x6e\141\x6d\145"))) {
            goto oWX;
        }
        return;
        oWX:
        $this->check_access_token();
        LHo:
        if (!(isset($_REQUEST["\154\157\x67\151\x6e"]) && "\x70\x77\x64\147\162\x6e\164\146\x72\x6d" === sanitize_text_field(wp_unslash($_REQUEST["\154\157\147\x69\x6e"])))) {
            goto V2g;
        }
        $wm = new Password();
        $Sl = isset($_REQUEST["\143\141\x6c\x6c\x65\x72"]) && !empty($_REQUEST["\143\141\x6c\154\145\x72"]) ? sanitize_text_field(wp_unslash($_REQUEST["\x63\x61\154\154\145\x72"])) : false;
        $T_ = isset($_REQUEST["\164\x6f\157\154"]) && !empty($_REQUEST["\164\x6f\157\154"]) ? sanitize_text_field(wp_unslash($_REQUEST["\164\x6f\157\154"])) : false;
        $wc = isset($_REQUEST["\x61\x70\x70\137\x6e\141\x6d\x65"]) && !empty($_REQUEST["\141\160\160\137\x6e\141\155\x65"]) ? sanitize_text_field(wp_unslash($_REQUEST["\141\160\160\x5f\x6e\x61\x6d\145"])) : '';
        if (!($wc == '')) {
            goto Ht3;
        }
        $mX = "\116\157\40\x73\x75\x63\x68\40\x61\160\x70\40\x66\x6f\165\156\144\x20\x63\157\156\x66\151\x67\x75\x72\x65\x64\x2e\40\x50\x6c\145\x61\x73\145\40\x63\x68\x65\x63\x6b\x20\x69\146\40\171\157\165\40\141\162\x65\40\163\x65\x6e\x64\x69\156\147\40\x74\150\145\x20\x63\157\162\x72\x65\143\164\x20\141\160\x70\154\151\x63\x61\164\151\x6f\156\40\x6e\141\155\x65";
        $Qc->handle_error($mX);
        wp_die(wp_kses($mX, \mo_oauth_get_valid_html()));
        exit;
        Ht3:
        $qM = $Qc->mo_oauth_client_get_option("\155\157\137\157\x61\165\x74\x68\137\141\160\x70\163\137\154\151\163\x74");
        if (is_array($qM) && isset($qM[$wc])) {
            goto ABh;
        }
        $mX = "\116\157\x20\x73\x75\x63\x68\x20\141\160\160\x20\x66\x6f\x75\156\x64\40\x63\x6f\x6e\146\x69\x67\165\x72\145\x64\56\40\120\154\145\141\x73\x65\x20\143\150\145\x63\153\x20\151\x66\40\x79\x6f\x75\40\x61\162\145\x20\163\145\156\x64\151\x6e\147\40\x74\x68\145\40\143\x6f\162\162\145\143\164\x20\x61\160\160\137\156\x61\x6d\145";
        $Qc->handle_error($mX);
        wp_die(wp_kses($mX, \mo_oauth_get_valid_html()));
        exit;
        ABh:
        $ip = isset($_REQUEST["\x6c\157\x63\141\x74\151\x6f\156"]) && !empty($_REQUEST["\154\157\143\141\164\x69\157\156"]) ? $_REQUEST["\154\x6f\x63\141\x74\x69\157\156"] : site_url();
        $vs = isset($_REQUEST["\164\145\x73\164"]) && !empty($_REQUEST["\x74\x65\163\164"]);
        if (!(!$Sl || !$T_ || !$wc)) {
            goto nII;
        }
        $Qc->redirect_user(urldecode($ip));
        nII:
        do_action("\x6d\x6f\137\157\141\x75\164\150\x5f\143\x75\x73\x74\x6f\155\x5f\x73\x73\157", $Sl, $T_, $wc, $ip, $vs);
        $wm->behave($Sl, $T_, $wc, $ip, $vs);
        V2g:
        goto vEQ;
        RG6:
        echo "\11\x9\11\x3c\163\143\162\x69\160\164\x20\164\171\160\x65\x3d\42\164\145\x78\x74\x2f\152\x61\x76\x61\163\143\x72\x69\160\164\x22\x3e\xa\x9\x9\11\166\141\x72\40\x62\141\x73\145\x5f\x75\x72\x6c\40\x3d\x20\42";
        echo esc_url(site_url());
        echo "\x22\73\12\11\x9\11\x76\141\162\40\141\x70\x70\x5f\x6e\141\x6d\145\40\x3d\x20\42";
        echo esc_attr(sanitize_text_field(wp_unslash($_REQUEST["\141\160\x70\137\x6e\x61\155\x65"])));
        echo "\42\73\12\x9\x9\11\11\x76\141\162\40\x6d\171\x57\151\156\x64\x6f\x77\40\x3d\40\167\x69\156\x64\157\x77\56\157\160\145\156\x28\x20\142\141\163\x65\x5f\x75\x72\x6c\x20\x2b\x20\x27\57\x3f\157\x70\164\x69\x6f\x6e\75\x6f\141\x75\164\150\x72\x65\144\151\x72\145\x63\164\46\141\160\160\x5f\x6e\x61\155\145\75\47\40\53\40\x61\x70\160\137\x6e\141\155\x65\x2c\40\x27\x27\54\40\47\167\151\x64\x74\x68\75\65\x30\x30\x2c\x68\x65\151\x67\150\164\75\x35\60\x30\x27\x29\x3b\12\11\11\x9\11\74\x2f\163\x63\x72\x69\160\x74\76\xa\11\x9\11\x9";
        vEQ:
    }
    public function check_access_token()
    {
        global $Qc;
        do_action("\x6d\x6f\137\x6f\141\x75\164\150\137\143\x68\x65\143\x6b\x5f\143\165\x73\164\x6f\155\x5f\x61\x63\143\x65\163\163\x5f\164\157\x6b\145\x6e", $_REQUEST);
        $JJ = new Implicit(isset($_SERVER["\121\125\x45\122\x59\137\123\124\x52\x49\x4e\x47"]) ? sanitize_text_field(wp_unslash($_SERVER["\121\125\x45\122\131\x5f\123\124\x52\x49\x4e\x47"])) : '');
        $ww = $this->check_state($JJ);
        if (!(!$ww || !method_exists($ww, "\x67\x65\x74\x5f\x76\x61\x6c\165\145"))) {
            goto o4w;
        }
        return new \WP_Error("\163\x74\157\x72\141\x67\x65\x5f\x6d\141\156\141\147\145\x72\137\x65\x72\162\157\x72", "\x53\x74\x6f\x72\141\147\x65\40\155\x61\x6e\141\x67\145\x72\x20\x6e\157\164\40\141\166\141\x69\154\141\x62\x6c\x65\40\x6f\162\x20\x69\x6e\166\x61\154\x69\x64\x2e");
        o4w:
        $Eu = $Qc->get_app_by_name($ww->get_value("\141\x70\160\156\141\x6d\x65"));
        $Eu = $Eu ? $Eu->get_app_config() : false;
        $Lc = [];
        if (empty($Eu["\x75\156\151\x71\165\145\137\x61\x70\160\151\144"])) {
            goto OF_;
        }
        $wc = $Eu["\165\156\x69\x71\165\145\x5f\141\x70\160\151\144"];
        $ec = $Qc->get_app_by_name($wc);
        $Qc->mo_oauth_client_update_option("\x6d\157\x5f\x6f\x61\x75\164\150\137\143\x75\x72\x72\x65\x6e\164\x5f\141\160\x70\x6c\151\143\141\164\151\157\156", $ec);
        OF_:
        if (!(isset($Eu["\162\x65\163\157\165\162\x63\145\157\167\x6e\x65\162\x64\x65\x74\141\x69\x6c\x73\x75\162\154"]) && !empty($Eu["\162\x65\163\x6f\165\162\143\145\157\x77\156\145\162\144\x65\x74\x61\x69\x6c\x73\165\x72\154"]))) {
            goto X2N;
        }
        $Lc = $this->oauth_handler->get_resource_owner($Eu["\x72\145\x73\x6f\165\x72\143\x65\157\167\156\145\162\144\x65\164\x61\x69\154\x73\x75\162\x6c"], $JJ->get_query_param("\141\143\x63\145\x73\163\137\x74\157\153\x65\156"));
        X2N:
        MO_Oauth_Debug::mo_oauth_log("\x41\x63\x63\145\163\x73\x20\x54\157\153\145\x6e\40\75\76\x20");
        MO_Oauth_Debug::mo_oauth_log($JJ->get_query_param("\141\x63\x63\145\x73\163\x5f\x74\157\x6b\145\156"));
        $um = [];
        if (!$Qc->is_valid_jwt($JJ->get_query_param("\x61\x63\x63\145\163\163\137\x74\x6f\x6b\x65\x6e"))) {
            goto c3w;
        }
        $Jj = $JJ->get_jwt_from_query_param();
        $um = $this->handle_jwt($Jj);
        c3w:
        if (empty($um)) {
            goto nwk;
        }
        $Lc = array_merge($Lc, $um);
        nwk:
        if (!(empty($Lc) && !$Qc->is_valid_jwt($JJ->get_query_param("\x61\x63\x63\x65\x73\163\x5f\x74\157\153\145\x6e")))) {
            goto H45;
        }
        $Qc->handle_error("\x49\x6e\x76\x61\154\151\144\40\x52\x65\x73\x70\157\x6e\x73\x65\x20\x52\145\143\x65\x69\x76\x65\144\56");
        MO_Oauth_Debug::mo_oauth_log("\111\x6e\x76\x61\154\151\x64\x20\122\145\163\x70\x6f\x6e\x73\x65\x20\122\x65\x63\x65\151\x76\x65\144");
        wp_die("\x49\x6e\166\141\x6c\x69\x64\40\x52\145\163\x70\157\x6e\163\x65\40\122\x65\x63\x65\x69\166\145\x64\56");
        exit;
        H45:
        $this->resource_owner = $Lc;
        MO_Oauth_Debug::mo_oauth_log("\122\145\x73\157\x75\x72\x63\x65\x20\117\167\156\145\162\x20\75\x3e\x20");
        MO_Oauth_Debug::mo_oauth_log($this->resource_owner);
        $VE = $ww->get_value("\x74\145\163\x74\x5f\x63\x6f\x6e\x66\151\x67");
        $this->handle_group_details($JJ->get_query_param("\x61\143\x63\145\x73\163\x5f\164\x6f\153\145\156"), isset($Eu["\147\162\x6f\x75\x70\144\145\164\x61\151\154\163\165\x72\154"]) ? $Eu["\x67\x72\x6f\x75\160\144\x65\164\x61\x69\x6c\x73\165\162\154"] : '', isset($Eu["\x67\x72\157\x75\x70\x6e\141\x6d\x65\x5f\141\x74\164\x72\x69\142\165\x74\145"]) ? $Eu["\x67\x72\x6f\165\x70\x6e\141\155\x65\x5f\x61\164\164\x72\x69\142\x75\164\x65"] : '', $VE);
        $ZZ = [];
        $Kh = $this->dropdownattrmapping('', $Lc, $ZZ);
        $Qc->mo_oauth_client_update_option("\x6d\x6f\137\x6f\x61\165\164\x68\137\x61\164\164\162\x5f\156\x61\155\x65\137\154\x69\x73\164" . $Eu["\165\156\151\x71\x75\x65\x5f\141\x70\x70\151\x64"], $Kh);
        $Qc->update_test_config_result($Eu["\165\x6e\x69\x71\x75\145\x5f\141\160\x70\151\x64"], $Lc);
        if (!($VE && '' !== $VE)) {
            goto L5P;
        }
        $this->render_test_config_output($Lc);
        exit;
        L5P:
        $P2 = str_replace("\45\63\x44", "\75", rawurldecode($JJ->get_query_param("\x73\x74\x61\164\145")));
        $this->handle_sso($this->app_name, $Eu, $Lc, $P2, $JJ->get_query_param());
    }
    public function handle_group_details($HS = '', $Qa = '', $Wy = '', $VE = false)
    {
        $qr = [];
        if (!('' === $HS || '' === $Wy)) {
            goto kYY;
        }
        return;
        kYY:
        if (!('' !== $Qa)) {
            goto X16;
        }
        $qr = $this->oauth_handler->get_resource_owner($Qa, $HS);
        if (!(isset($_COOKIE["\155\x6f\x5f\x6f\x61\x75\164\150\137\x74\x65\x73\164"]) && sanitize_text_field(wp_unslash($_COOKIE["\155\157\x5f\x6f\141\x75\x74\150\x5f\x74\145\x73\164"])))) {
            goto RHk;
        }
        if (!(is_array($qr) && !empty($qr))) {
            goto EY1;
        }
        $this->render_test_config_output($qr, true);
        EY1:
        return;
        RHk:
        X16:
        $et = $this->get_group_mapping_attribute($this->resource_owner, $qr, $Wy);
        $this->group_mapping_attr = '' !== $et ? false : $et;
    }
    public function get_group_mapping_attribute($Lc = array(), $qr = array(), $Wy = '')
    {
        global $Qc;
        $JZ = '';
        if (!('' === $Wy)) {
            goto dbH;
        }
        return '';
        dbH:
        $nV = true;
        if (isset($qr) && !empty($qr)) {
            goto bsK;
        }
        if (isset($Lc) && !empty($Lc)) {
            goto eTb;
        }
        goto djV;
        bsK:
        $JZ = $Qc->getnestedattribute($qr, $Wy);
        goto djV;
        eTb:
        $JZ = $Qc->getnestedattribute($Lc, $Wy, $nV);
        djV:
        if (!($JZ === 0 || $JZ === "\x30")) {
            goto a7u;
        }
        return $JZ;
        a7u:
        return !empty($JZ) ? $JZ : '';
    }
    public function handle_jwt($Jj)
    {
        global $Qc;
        $ec = $Qc->get_app_by_name($this->app_name);
        $zw = $ec->get_app_config("\152\x77\164\137\163\x75\160\160\157\162\x74");
        if ($zw) {
            goto oIo;
        }
        return $Jj->get_decoded_payload();
        oIo:
        MO_Oauth_Debug::mo_oauth_log("\112\127\x54\x20\x76\x65\x72\x69\x66\x69\x63\141\x74\151\x6f\x6e\x20\x65\156\141\142\x6c\145\144\56");
        MO_Oauth_Debug::mo_oauth_log("\144\145\143\157\144\x65\x64\x20\x70\141\171\x6c\157\x61\144\x2e");
        MO_Oauth_Debug::mo_oauth_log($Jj->get_decoded_payload());
        $Bj = $ec->get_app_config("\x6a\x77\x74\x5f\141\x6c\x67\157");
        if ($Jj->check_algo($Bj)) {
            goto UNs;
        }
        return new \WP_Error("\151\x6e\166\x61\x6c\x69\x64\137\x73\151\x67\x6e", __("\x4a\127\124\40\123\151\147\156\151\156\x67\x20\141\x6c\x67\157\162\151\x74\x68\x6d\x20\151\x73\x20\x6e\157\x74\x20\141\x6c\x6c\x6f\x77\145\144\40\x6f\162\x20\x75\x6e\163\x75\x70\160\157\162\164\x65\144\56"));
        UNs:
        $CU = "\x52\123\101" === $Bj ? $ec->get_app_config("\170\65\60\71\137\143\145\162\164") : $ec->get_app_config("\143\154\x69\145\156\x74\137\163\145\x63\x72\145\164");
        $hD = $ec->get_app_config("\x6a\x77\x6b\163\x75\x72\x6c");
        $BD = $hD ? $Jj->verify_from_jwks($hD) : $Jj->verify($CU);
        return !$BD ? $BD : $Jj->get_decoded_payload();
    }
    public function get_resource_owner_from_app($GI, $ec)
    {
        global $Qc;
        $this->app_name = $ec;
        $Jj = new JWTUtils($GI);
        if (!is_wp_error($Jj)) {
            goto yEl;
        }
        $Qc->handle_error($Jj->get_error_message());
        MO_Oauth_Debug::mo_oauth_log("\x49\x6e\x76\141\x6c\x69\144\x20\x4a\x57\x74\40\164\x6f\x6b\x65\156\x2c\x20\x70\x6c\145\141\163\145\40\x63\150\145\143\153\x20\x49\104\x20\x74\157\153\145\156");
        wp_die($Jj);
        yEl:
        MO_Oauth_Debug::mo_oauth_log("\x4a\x57\124\x20\x54\x6f\153\145\x6e\40\x75\163\145\144\40\x66\x6f\x72\40\157\x62\x74\141\x69\156\x69\156\147\40\162\145\x73\157\165\x72\143\145\40\157\167\156\145\162\x20\146\162\x6f\x6d\40\141\160\x70\x20\75\76\40");
        MO_Oauth_Debug::mo_oauth_log("\x64\x65\x63\x6f\x64\145\x64\40\150\145\x61\144\145\162\56");
        MO_Oauth_Debug::mo_oauth_log($Jj->get_decoded_header());
        $Lc = $this->handle_jwt($Jj);
        if (!is_wp_error($Lc)) {
            goto kNQ;
        }
        $Qc->handle_error($Lc->get_error_message());
        MO_Oauth_Debug::mo_oauth_log("\106\141\151\154\x65\x64\x20\x74\157\x20\166\145\162\x69\x66\171\x20\112\127\x54\x20\x54\x6f\x6b\x65\156\56\x20" . $Lc);
        wp_die($Lc);
        kNQ:
        if (!(false === $Lc)) {
            goto ti7;
        }
        $cJ = "\x46\141\x69\154\145\144\x20\164\x6f\x20\166\x65\x72\x69\x66\171\x20\112\x57\x54\40\x54\x6f\153\145\x6e\x2e\x20\120\x6c\x65\141\163\x65\40\143\x68\x65\x63\x6b\40\x79\x6f\165\x72\40\x63\157\156\146\x69\147\165\x72\141\164\x69\x6f\156\x20\157\162\40\x63\x6f\156\x74\141\143\x74\40\171\x6f\165\162\40\x41\144\x6d\151\156\x69\x73\x74\x72\x61\164\x6f\162\x2e";
        $Qc->handle_error($cJ);
        MO_Oauth_Debug::mo_oauth_log("\106\141\x69\154\x65\144\x20\x74\x6f\40\x76\145\x72\151\x66\x79\40\x4a\127\124\x20\x54\157\x6b\x65\x6e\56\40\x50\154\145\x61\x73\x65\x20\x63\x68\145\143\x6b\x20\x79\x6f\165\162\x20\143\157\156\146\151\x67\x75\162\141\x74\x69\x6f\x6e\x20\157\162\x20\143\x6f\x6e\x74\x61\x63\x74\40\x79\157\x75\162\x20\101\144\x6d\151\156\x69\x73\164\x72\x61\164\x6f\x72\x2e");
        wp_die($cJ);
        ti7:
        return $Lc;
    }
}
