<?php


namespace MoOauthClient\Standard;

use MoOauthClient\Free\FreeSettings;
use MoOauthClient\Free\CustomizationSettings;
use MoOauthClient\Standard\AppSettings;
use MoOauthClient\Standard\SignInSettingsSettings;
use MoOauthClient\Standard\Customer;
use MoOauthClient\App;
use MoOauthClient\Config;
use MoOauthClient\Widget\MOUtils;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
use MoOauthClient\MO_Oauth_Debug;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
class StandardSettings
{
    private $free_settings;
    public function __construct()
    {
        add_filter("\143\x72\157\156\137\163\143\150\x65\x64\x75\154\x65\x73", array($this, "\x6d\157\x5f\x6f\x61\x75\x74\x68\137\x73\143\150\145\144\x75\x6c\145"));
        if (wp_next_scheduled("\x6d\x6f\137\157\141\x75\164\150\137\x73\143\x68\145\144\165\154\x65")) {
            goto PvB;
        }
        wp_schedule_event(time(), "\x65\x76\145\162\x79\x5f\x6e\x5f\x6d\x69\x6e\x75\164\x65\x73", "\x6d\157\137\157\141\x75\x74\x68\137\x73\143\x68\145\144\165\x6c\x65");
        PvB:
        add_action("\155\x6f\x5f\x6f\141\x75\x74\x68\137\163\143\150\145\144\165\154\x65", array($this, "\145\x76\145\162\171\x5f\163\x65\x76\145\156\x5f\144\141\171\x73\x5f\145\x76\x65\x6e\164\137\146\x75\x6e\x63"));
        $this->free_settings = new FreeSettings();
        add_action("\141\144\155\151\156\137\151\x6e\151\164", array($this, "\x6d\x6f\137\157\x61\165\164\x68\137\x63\154\151\145\x6e\164\x5f\x73\x74\x61\156\144\141\162\x64\137\163\145\164\x74\151\x6e\x67\x73"));
        add_action("\x64\x6f\137\155\141\151\156\137\163\145\x74\x74\151\156\x67\163\137\151\x6e\164\145\162\156\141\x6c", array($this, "\144\157\137\151\x6e\164\x65\x72\x6e\x61\x6c\x5f\x73\x65\x74\x74\x69\156\147\163"), 1, 10);
    }
    public function mo_oauth_schedule($bH)
    {
        $bH["\145\x76\145\x72\x79\137\156\x5f\x6d\151\156\165\164\x65\x73"] = array("\x69\x6e\164\145\162\x76\141\x6c" => 60 * 60 * 24 * 7, "\144\x69\163\x70\154\141\171" => __("\x45\x76\145\x72\171\x20\156\x20\x4d\151\156\165\164\x65\x73", "\164\145\x78\x74\x64\157\155\x61\151\x6e"));
        return $bH;
    }
    public function mo_oauth_update_license_expiry()
    {
        $this->every_seven_days_event_func();
    }
    public function every_seven_days_event_func()
    {
        global $Qc;
        $Bd = new Customer();
        $HM = $Bd->check_customer_ln();
        $HM = json_decode($HM, true);
        if (!(is_multisite() && $Qc->is_multisite_versi())) {
            goto dW_;
        }
        $Qc->mo_oauth_client_update_option("\x6e\157\x4f\x66\x53\165\x62\x53\151\164\145\163", intval($HM["\x6e\157\x4f\x66\x53\165\142\x53\x69\x74\x65\x73"]));
        dW_:
        $this->mo_oauth_initiate_expiration();
        $this->mo_oauth_initiate_license_domain_check($Bd);
    }
    public function mo_oauth_initiate_expiration()
    {
        global $Qc;
        $FG = "\x64\151\163\x61\142\154\145\x64";
        $e8 = new SignInSettingsSettings();
        $vV = $e8->get_config_option();
        if (class_exists("\x4d\157\117\141\165\164\x68\103\x6c\151\x65\156\164\134\x4c\x69\143\x65\156\x73\x65\x4c\151\142\162\x61\162\x79\134\115\x6f\x5f\x4c\x69\x63\145\156\163\x65\x5f\123\x65\162\166\151\x63\145")) {
            goto d96;
        }
        MO_Oauth_Debug::mo_oauth_log("\123\x75\142\x73\143\162\151\160\x74\151\157\156\40\114\x69\x62\162\141\x72\171\40\143\x6c\x61\163\x73\40\x4d\x6f\x5f\x4c\151\x63\x65\x6e\x73\x65\137\123\x65\162\x76\x69\x63\145\x20\156\157\164\x20\146\157\x75\x6e\144");
        goto qka;
        d96:
        Mo_License_Service::refresh_license_expiry();
        if (!class_exists("\115\157\x4f\x61\x75\x74\150\x43\154\x69\145\x6e\x74\x5c\114\x69\x63\145\156\x73\x65\x4c\151\x62\162\141\x72\171\134\125\164\151\154\163\134\x4d\x6f\137\x4c\151\143\145\x6e\x73\145\x5f\x41\143\164\151\x6f\156\x73\x5f\x55\164\x69\x6c\x69\x74\171")) {
            goto fKb;
        }
        $vV->add_config("\x6d\x6f\137\144\164\145\137\x64\x61\x74\141", $Qc->mooauthencrypt(Mo_License_Actions_Utility::fetch_license_expiry_date()));
        $e8->save_config_option($vV);
        fKb:
        qka:
    }
    public function mo_oauth_initiate_license_domain_check($Bd)
    {
        global $Qc;
        $yY = $Qc->mo_oauth_client_get_option("\x6d\157\x5f\157\x61\165\x74\150\137\x6c\x6b");
        $YR = $Qc->mooauthdecrypt($yY);
        $HM = json_decode($Bd->XfskodsfhHJ($YR), true);
        if (isset($HM) && strcasecmp($HM["\163\164\x61\164\165\163"], "\106\x41\x49\114\x45\104") === 0) {
            goto eil;
        }
        if (isset($HM) && strcasecmp($HM["\x73\x74\x61\164\x75\163"], "\123\125\x43\103\105\123\x53") === 0) {
            goto uZo;
        }
        goto Pm4;
        eil:
        if (!(strcasecmp($HM["\x6d\x65\x73\x73\141\x67\x65"], "\103\x6f\x64\x65\40\150\141\x73\x20\x45\x78\x70\151\162\145\x64") === 0)) {
            goto BFv;
        }
        $Qc->mo_oauth_client_update_option("\x6d\x6f\137\x6f\141\x75\x74\150\137\x6c\x64", $Qc->mooauthencrypt("\x66\x61\x6c\163\x65"));
        BFv:
        goto Pm4;
        uZo:
        $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\x61\165\164\x68\137\x6c\x64", $Qc->mooauthencrypt("\164\162\x75\145"));
        Pm4:
    }
    public function mo_oauth_client_standard_settings()
    {
        $GV = new CustomizationSettings();
        $e8 = new SignInSettingsSettings();
        $UH = new AppSettings();
        $GV->save_customization_settings();
        $UH->save_app_settings();
        $e8->mo_oauth_save_settings();
    }
    public function do_internal_settings($post)
    {
        global $Qc;
        if (!(isset($_POST["\155\x6f\x5f\157\141\x75\164\x68\137\x63\154\151\145\156\164\137\166\x65\162\x69\x66\x79\x5f\x6c\151\143\145\156\x73\145\x5f\156\x6f\x6e\x63\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\141\165\164\150\x5f\x63\x6c\151\x65\156\164\137\166\x65\x72\x69\x66\171\137\x6c\x69\143\145\156\163\145\137\x6e\157\x6e\143\x65"])), "\x6d\x6f\137\x6f\141\x75\164\x68\x5f\x63\x6c\151\x65\x6e\164\137\x76\x65\162\x69\146\x79\x5f\154\x69\143\x65\x6e\x73\x65") && isset($post[\MoOAuthConstants::OPTION]) && "\x6d\x6f\x5f\157\x61\165\x74\x68\x5f\143\x6c\151\145\156\164\x5f\x76\145\162\151\146\x79\x5f\154\151\143\145\156\163\145" === sanitize_text_field(wp_unslash($post[\MoOAuthConstants::OPTION])))) {
            goto Woz;
        }
        if (!current_user_can("\141\x64\155\151\x6e\151\163\164\x72\141\x74\x6f\x72")) {
            goto zg8;
        }
        if (!(!isset($post["\x6d\157\x5f\x6f\141\x75\164\150\137\143\154\151\x65\x6e\164\137\x6c\x69\143\145\x6e\x73\145\x5f\153\145\x79"]) || empty($post["\x6d\157\137\157\x61\165\164\150\x5f\143\154\151\145\156\164\137\154\151\143\x65\x6e\163\145\x5f\x6b\145\x79"]))) {
            goto pJ0;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x50\154\145\141\163\x65\x20\145\156\x74\x65\162\40\166\x61\154\151\x64\40\154\x69\x63\x65\x6e\x73\x65\40\x6b\145\171\x2e");
        $this->mo_oauth_show_error_message();
        return;
        pJ0:
        $YR = trim($post["\x6d\157\137\x6f\x61\165\164\x68\x5f\x63\154\x69\145\x6e\164\137\x6c\151\x63\145\x6e\163\x65\137\x6b\145\x79"]);
        $Bd = new Customer();
        $HM = json_decode($Bd->check_customer_ln(), true);
        $a5 = false;
        if (!(isset($HM["\151\163\115\x75\154\x74\151\123\151\164\x65\120\154\x75\147\x69\156\x52\145\161\x75\x65\163\x74\145\x64"]) && boolval($HM["\151\163\115\165\x6c\164\x69\x53\151\164\145\120\154\165\x67\x69\x6e\122\x65\161\165\145\x73\x74\145\144"]) && is_multisite())) {
            goto Be2;
        }
        $a5 = boolval($HM["\x69\163\x4d\x75\x6c\x74\151\x53\151\x74\x65\120\x6c\x75\147\151\156\x52\145\161\x75\x65\163\x74\x65\144"]);
        $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\141\x75\164\x68\x5f\x69\x73\115\165\x6c\x74\151\x53\x69\164\x65\120\x6c\165\x67\x69\x6e\122\x65\161\x75\145\x73\x74\x65\144", $a5);
        $Qc->mo_oauth_client_update_option("\156\157\117\146\123\165\142\x53\x69\164\x65\163", intval($HM["\x6e\x6f\x4f\146\x53\165\x62\123\151\x74\145\x73"]));
        Be2:
        $Sm = 0;
        if (!is_multisite()) {
            goto qdR;
        }
        if (!function_exists("\147\x65\164\x5f\163\x69\164\x65\x73")) {
            goto Tki;
        }
        $Sm = count(get_sites(["\x6e\x75\x6d\142\x65\162" => 1000])) - 1;
        Tki:
        qdR:
        if (!(is_multisite() && $a5 && ($a5 && (!array_key_exists("\156\157\117\146\x53\165\x62\123\x69\x74\x65\163", $HM) && $Qc->is_multisite_versi())))) {
            goto mVv;
        }
        $Bt = $Qc->mo_oauth_client_get_option("\x68\157\x73\x74\x5f\x6e\141\x6d\x65");
        $Bt .= "\x2f\155\157\141\x73\57\x6c\157\147\x69\x6e\x3f\162\x65\x64\x69\162\x65\143\x74\125\x72\x6c\x3d";
        $Bt .= $Qc->mo_oauth_client_get_option("\150\157\163\164\137\x6e\141\155\145");
        $Bt .= "\x2f\x6d\x6f\141\x73\57\x69\156\x69\164\151\x61\154\x69\x7a\145\160\x61\171\x6d\x65\156\x74\x3f\162\145\x71\165\145\x73\x74\117\x72\x69\147\x69\x6e\75";
        $Bt .= "\167\160\137\x6f\x61\165\164\x68\x5f\x63\154\x69\145\156\164\137" . strtolower($Qc->get_versi_str()) . "\x5f\x70\154\141\x6e";
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\x75\x20\x68\x61\x76\145\40\x6e\x6f\x74\x20\x75\x70\147\162\141\144\x65\x64\40\164\x6f\40\164\150\x65\x20\143\x6f\162\x72\145\143\164\x20\x6c\x69\x63\145\156\x73\145\x20\x70\154\x61\156\x2e\40\x45\151\x74\x68\x65\162\x20\171\157\x75\x20\x68\x61\x76\145\x20\x70\165\162\x63\150\141\x73\145\144\40\146\157\x72\40\x69\x6e\143\x6f\x72\x72\145\143\164\x20\x6e\x6f\x2e\x20\x6f\x66\40\x73\x69\164\145\163\40\157\162\x20\x79\x6f\165\x20\150\x61\166\145\40\x6e\157\x74\x20\163\x65\x6c\145\x63\x74\x65\144\40\x6d\165\x6c\x74\x69\x73\x69\x74\x65\40\157\160\164\151\x6f\x6e\x20\x77\x68\x69\154\145\40\160\x75\162\x63\x68\x61\163\x69\x6e\147\56\x20\x3c\x61\x20\164\141\x72\147\145\x74\x3d\x22\x5f\x62\154\x61\156\x6b\x22\40\x68\162\145\146\x3d\42" . $Bt . "\x22\40\76\x43\x6c\x69\x63\x6b\x20\x68\145\x72\x65\74\x2f\x61\x3e\40\x74\157\x20\165\x70\147\x72\x61\144\x65\x20\x74\x6f\x20\x70\162\145\155\x69\x75\x6d\40\166\145\x72\163\151\157\156\x2e");
        $Qc->mo_oauth_show_error_message();
        return;
        mVv:
        if (strcasecmp($HM["\x73\164\141\x74\165\163"], "\x53\125\x43\103\x45\123\x53") === 0) {
            goto uX7;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\x75\x20\150\x61\x76\145\156\x27\x74\40\x75\160\x67\162\141\144\145\144\x20\164\x6f\x20\x74\150\x69\x73\40\160\x6c\x61\x6e\40\x79\x65\164\56");
        $Qc->mo_oauth_show_error_message();
        goto Ug0;
        uX7:
        $HM = json_decode($Bd->XfskodsfhHJ($YR), true);
        if (isset($HM)) {
            goto S9W;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\x6c\x65\141\x73\x65\40\143\x68\x65\143\x6b\40\151\x66\40\x79\x6f\x75\x20\x68\141\166\x65\40\x65\x6e\164\x65\x72\x65\x64\x20\x61\x20\166\141\x6c\x69\x64\40\x6c\151\143\145\x6e\x73\x65\x20\153\x65\171");
        $Qc->mo_oauth_show_error_message();
        goto Xas;
        S9W:
        if (strcasecmp($HM["\163\x74\141\x74\x75\163"], "\x53\125\103\x43\x45\123\x53") === 0) {
            goto KIp;
        }
        if (strcasecmp($HM["\163\x74\141\x74\x75\163"], "\x46\x41\111\x4c\x45\x44") === 0) {
            goto YCM;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x41\x6e\40\145\162\162\157\162\40\157\x63\143\x75\x72\x65\144\40\167\150\151\x6c\145\40\160\x72\157\x63\x65\163\x73\151\156\x67\x20\171\x6f\x75\x72\x20\x72\145\161\165\x65\163\x74\x2e\40\120\x6c\145\141\x73\145\40\124\x72\x79\x20\141\x67\x61\151\x6e\x2e");
        $Qc->mo_oauth_show_error_message();
        goto tnU;
        KIp:
        $Qc->mo_oauth_client_update_option("\155\x6f\x5f\157\x61\x75\164\x68\137\x6c\153", $Qc->mooauthencrypt($YR));
        $Qc->mo_oauth_client_update_option("\x6d\x6f\137\x6f\x61\165\x74\150\137\154\166", $Qc->mooauthencrypt("\x74\x72\x75\x65"));
        $this->mo_oauth_initiate_expiration();
        $qM = $Qc->get_app_list();
        if (!(!empty($qM) && is_array($qM))) {
            goto dp6;
        }
        foreach ($qM as $ua => $Ep) {
            if (is_array($Ep) && !empty($Ep)) {
                goto NAw;
            }
            if (boolval($Ep->get_app_config("\143\x6c\x69\x65\x6e\164\137\x63\x72\x65\144\x73\x5f\145\156\143\162\x70\x79\x74\145\x64"))) {
                goto suQ;
            }
            $Sy = $Ep->get_app_config("\143\x6c\151\145\x6e\x74\137\151\144");
            !empty($Sy) ? $Ep->update_app_config("\143\154\x69\145\156\x74\x5f\x69\x64", $Qc->mooauthencrypt($Sy)) : '';
            $P6 = $Ep->get_app_config("\x63\154\x69\x65\x6e\x74\137\163\x65\143\162\x65\164");
            !empty($P6) ? $Ep->update_app_config("\x63\x6c\x69\x65\x6e\164\x5f\163\145\x63\x72\x65\164", $Qc->mooauthencrypt($P6)) : '';
            $Ep->update_app_config("\x63\x6c\x69\x65\156\164\137\x63\x72\x65\144\x73\x5f\x65\x6e\143\x72\160\171\x74\145\144", true);
            suQ:
            $kA[$ua] = $Ep;
            goto l4r;
            NAw:
            if (!(!isset($Ep["\143\x6c\x69\145\x6e\164\x5f\151\x64"]) || empty($Ep["\143\x6c\x69\x65\156\164\x5f\151\x64"]))) {
                goto lPb;
            }
            $Ep["\143\154\x69\x65\x6e\164\137\151\144"] = isset($Ep["\143\154\151\145\156\x74\x69\x64"]) ? $Ep["\x63\x6c\151\x65\x6e\164\x69\x64"] : '';
            lPb:
            if (!(!isset($Ep["\x63\154\151\x65\x6e\164\x5f\x73\x65\143\x72\x65\164"]) || empty($Ep["\143\x6c\x69\145\x6e\x74\x5f\x73\145\143\162\x65\164"]))) {
                goto NjA;
            }
            $Ep["\x63\154\x69\x65\x6e\x74\137\163\x65\143\162\x65\164"] = isset($Ep["\143\154\x69\x65\x6e\164\163\145\x63\162\x65\x74"]) ? $Ep["\143\x6c\151\145\x6e\x74\x73\145\x63\162\145\164"] : '';
            NjA:
            unset($Ep["\143\x6c\x69\x65\156\164\x69\x64"]);
            unset($Ep["\x63\x6c\151\145\x6e\x74\x73\145\x63\x72\x65\x74"]);
            if (!(!isset($Ep["\143\x6c\151\x65\156\164\x5f\143\x72\x65\x64\x73\137\145\156\x63\162\160\171\164\145\x64"]) || !boolval($Ep["\143\x6c\x69\145\x6e\x74\x5f\143\162\145\x64\x73\137\145\156\143\x72\160\x79\x74\145\144"]))) {
                goto lPd;
            }
            isset($Ep["\143\154\151\145\x6e\x74\x5f\151\144"]) ? $Ep["\x63\154\x69\145\x6e\164\x5f\x69\x64"] = $Qc->mooauthencrypt($Ep["\143\154\x69\145\x6e\x74\137\x69\144"]) : '';
            isset($Ep["\143\x6c\151\145\156\164\x5f\163\x65\143\162\x65\x74"]) ? $Ep["\x63\154\x69\x65\x6e\164\x5f\163\x65\143\162\x65\164"] = $Qc->mooauthencrypt($Ep["\x63\x6c\151\x65\x6e\x74\137\x73\145\143\162\145\x74"]) : '';
            $Ep["\143\154\151\145\x6e\x74\137\143\162\145\x64\x73\137\145\x6e\x63\162\160\x79\x74\x65\144"] = true;
            lPd:
            $ec = new App();
            $ec->migrate_app($Ep, $ua);
            $kA[$ua] = $ec;
            l4r:
            l42:
        }
        KIq:
        dp6:
        !empty($qM) ? $Qc->mo_oauth_client_update_option("\x6d\x6f\137\157\x61\165\x74\x68\137\141\160\x70\x73\x5f\154\151\163\x74", $kA) : '';
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\x6f\x75\x72\x20\x6c\151\143\x65\156\163\x65\x20\151\x73\40\x76\145\x72\x69\146\x69\x65\x64\x2e\x20\x59\x6f\165\x20\x63\x61\x6e\x20\x6e\157\x77\x20\x73\x65\x74\x75\x70\x20\x74\x68\145\x20\x70\x6c\x75\x67\x69\x6e\x2e");
        $Qc->mo_oauth_show_success_message();
        goto tnU;
        YCM:
        if (strcasecmp($HM["\x6d\145\x73\x73\141\147\145"], "\103\157\x64\145\40\x68\x61\x73\40\x45\x78\x70\x69\x72\145\x64") === 0) {
            goto qtq;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\x6f\x75\x20\150\x61\166\145\x20\x65\x6e\164\145\x72\145\x64\x20\141\156\40\x69\156\x76\x61\154\151\x64\x20\154\151\143\145\156\163\145\40\x6b\145\x79\x2e\40\120\154\145\x61\x73\x65\x20\x65\156\164\145\162\x20\x61\x20\x76\x61\154\151\x64\x20\x6c\151\143\145\x6e\x73\x65\x20\x6b\x65\171\56");
        $Qc->mo_oauth_show_error_message();
        goto mKQ;
        qtq:
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x4c\x69\143\145\156\x73\145\x20\153\x65\x79\40\171\x6f\165\x20\150\141\166\x65\x20\145\x6e\164\145\x72\145\x64\40\x68\x61\163\x20\141\x6c\162\145\x61\x64\x79\x20\142\x65\145\156\40\x75\163\145\144\x2e\40\120\x6c\x65\x61\163\x65\x20\x65\x6e\x74\x65\x72\40\x61\x20\x6b\145\x79\x20\167\150\151\x63\150\x20\x68\141\163\x20\156\157\x74\40\x62\x65\x65\x6e\40\x75\163\x65\144\40\142\x65\146\157\162\145\x20\x6f\x6e\x20\141\156\x79\x20\157\164\x68\x65\162\40\151\156\163\164\141\x6e\143\x65\40\157\162\x20\x69\x66\x20\171\x6f\x75\x20\150\x61\x76\145\x20\x65\170\141\165\163\164\145\144\40\141\x6c\x6c\x20\171\x6f\165\162\x20\153\145\171\163\40\164\150\x65\156\x20\142\165\171\x20\x6d\157\162\x65\x2e");
        $Qc->mo_oauth_show_error_message();
        mKQ:
        tnU:
        Xas:
        Ug0:
        zg8:
        Woz:
        if (!(isset($_POST["\x6d\157\x5f\157\x61\165\164\x68\137\143\x68\141\156\147\x65\137\154\151\x63\145\x6e\x73\x65\x5f\156\x6f\156\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\157\137\x6f\141\165\164\x68\137\143\x68\x61\156\x67\x65\137\154\151\143\145\x6e\x73\x65\137\156\157\156\x63\145"])), "\x6d\157\x5f\157\141\x75\x74\150\137\x63\x68\x61\x6e\147\145\137\x6c\x69\x63\145\156\163\x65") && isset($_POST[\MoOAuthConstants::OPTION]) && "\143\x68\x61\156\147\145\137\154\151\143\145\x6e\x73\145" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])) || isset($_POST["\x6d\x6f\137\165\160\x64\141\x74\145\137\x6c\x69\143\145\156\143\145\137\163\164\141\x74\x75\x73\x5f\x62\165\x74\x74\157\x6e"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\165\x70\x64\141\164\x65\x5f\154\151\x63\x65\x6e\143\145\x5f\163\164\x61\x74\x75\x73\137\142\165\x74\x74\x6f\x6e"])), "\x6d\157\137\157\x61\x75\x74\150\x5f\x75\x70\144\x61\x74\x65\137\154\151\x63\156\x65\163\x65\x5f\163\164\141\x74\165\163") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x75\x70\144\x61\164\145\x5f\x6c\151\143\x65\x6e\x73\x65\137\163\x74\141\164\x75\163" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto ga5;
        }
        if (!current_user_can("\141\x64\x6d\x69\x6e\151\163\x74\x72\x61\x74\157\x72")) {
            goto C9w;
        }
        $this->mo_oauth_update_license_expiry();
        return;
        C9w:
        ga5:
        if (!(current_user_can("\x6d\141\156\x61\147\145\137\x6f\160\x74\x69\157\156\163") && !empty($_POST["\157\160\164\151\x6f\156"]) && Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID === $_POST["\x6f\x70\164\151\x6f\156"] && check_admin_referer(Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID))) {
            goto Ysn;
        }
        $this->mo_oauth_initiate_expiration();
        Ysn:
    }
}
