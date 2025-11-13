<?php


namespace MoOauthClient\Free;

use MoOauthClient\App;
class AppSettings
{
    private $app_config;
    public function __construct()
    {
        $this->app_config = array("\x63\154\151\145\156\164\137\x69\144", "\143\x6c\x69\145\x6e\164\137\x73\x65\143\162\x65\x74", "\163\x63\x6f\x70\145", "\x72\x65\144\x69\x72\x65\x63\x74\x5f\x75\x72\x69", "\x61\x70\x70\137\164\171\160\x65", "\141\x75\x74\x68\x6f\x72\151\x7a\145\x75\162\x6c", "\x61\x63\x63\x65\163\163\x74\x6f\x6b\145\156\x75\x72\x6c", "\162\x65\163\x6f\165\162\143\145\x6f\x77\x6e\145\162\x64\145\x74\x61\x69\x6c\163\x75\162\x6c", "\x67\162\157\165\x70\144\x65\164\x61\x69\154\x73\x75\x72\154", "\152\167\153\x73\137\165\162\x69", "\x64\151\163\160\154\x61\x79\x61\x70\160\156\x61\155\145", "\141\160\160\111\144", "\x6d\x6f\137\x6f\x61\x75\x74\x68\x5f\x72\x65\163\160\157\x6e\163\x65\x5f\164\171\x70\145", "\x6e\x65\x6f\156\137\141\160\x69\137\x6b\145\171", "\x6e\x65\157\156\137\x6f\x72\x67\x5f\x69\x64");
    }
    public function save_app_settings()
    {
        global $Qc;
        $vV = $Qc->get_plugin_config()->get_current_config();
        $br = "\144\151\163\x61\x62\154\145\144";
        $br = $Qc->mo_oauth_aemoutcrahsaphtn();
        if (!($br == "\x64\151\163\141\x62\x6c\x65\x64")) {
            goto qf;
        }
        if (!(isset($_POST["\155\157\137\x6f\141\165\164\150\137\x61\x64\144\x5f\141\160\x70\x5f\156\x6f\156\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\x61\165\164\x68\137\141\x64\144\x5f\141\x70\160\x5f\x6e\157\x6e\143\x65"])), "\155\157\137\x6f\x61\165\x74\150\x5f\x61\x64\x64\137\x61\x70\160") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\x5f\x6f\x61\165\x74\x68\x5f\x61\x64\144\x5f\141\160\160" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto P2;
        }
        if (!current_user_can("\141\x64\155\x69\156\151\163\x74\x72\141\164\157\162")) {
            goto ob;
        }
        if (!($Qc->mo_oauth_check_empty_or_null($_POST["\x6d\x6f\x5f\157\x61\x75\164\150\137\143\x6c\x69\x65\156\164\137\151\144"]) || $Qc->mo_oauth_check_empty_or_null($_POST["\x6d\x6f\137\157\141\165\164\150\x5f\x63\x6c\x69\145\156\164\x5f\x73\x65\x63\162\145\164"]))) {
            goto T3;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x50\x6c\145\x61\x73\145\x20\x65\x6e\164\145\x72\x20\166\141\154\x69\144\40\x43\154\151\145\x6e\164\40\x49\104\40\141\x6e\x64\x20\103\154\151\x65\x6e\x74\40\123\145\143\x72\145\x74\x2e");
        $Qc->mo_oauth_show_error_message();
        return;
        T3:
        $ua = isset($_POST["\x6d\157\137\x6f\141\165\164\x68\137\143\165\x73\164\x6f\x6d\x5f\x61\160\x70\x5f\156\141\155\145"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\157\x61\x75\x74\150\x5f\143\x75\x73\x74\x6f\155\137\141\x70\160\137\156\141\x6d\x65"])) : false;
        $sg = $Qc->get_app_by_name($ua);
        $sg = false !== $sg ? $sg->get_app_config() : [];
        $KI = false !== $sg;
        $qM = $Qc->get_app_list();
        if (!(!$KI && is_array($qM) && count($qM) > 0 && !$Qc->check_versi(4))) {
            goto nU;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\x6f\165\x20\x63\141\156\x20\157\156\154\171\x20\x61\144\144\40\x31\40\141\x70\x70\x6c\151\x63\141\x74\151\x6f\x6e\40\x77\151\164\x68\x20\146\x72\145\x65\40\x76\x65\162\x73\151\157\156\x2e\x20\125\160\147\x72\141\144\x65\40\164\157\40\145\x6e\x74\145\162\x70\x72\x69\163\x65\x20\166\145\162\163\x69\157\x6e\40\151\146\40\171\x6f\x75\x20\167\x61\156\x74\x20\164\157\40\141\x64\x64\40\155\157\162\x65\40\141\160\x70\x6c\151\143\x61\x74\x69\x6f\x6e\163\56");
        $Qc->mo_oauth_show_error_message();
        return;
        nU:
        $sg = !is_array($sg) || empty($sg) ? array() : $sg;
        $sg = $this->change_app_settings($_POST, $sg);
        $xN = isset($_POST["\155\157\x5f\157\141\165\164\150\137\144\151\x73\143\157\166\145\162\x79"]) && isset($sg["\x69\163\x5f\x64\151\x73\143\x6f\x76\145\x72\x79\137\x76\141\154\x69\144"]) && $sg["\151\163\137\144\151\x73\x63\157\166\145\x72\171\137\166\141\x6c\151\x64"] == "\164\x72\x75\145";
        if (!$xN) {
            goto R8;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\157\165\x72\40\x73\x65\164\x74\151\156\147\x73\x20\x61\162\x65\40\x73\141\166\x65\144\40\x73\165\143\143\x65\x73\x73\x66\x75\154\x6c\171\56");
        $sg["\155\x6f\137\144\x69\163\x63\x6f\166\145\x72\171\137\166\141\154\x69\x64\x61\164\x69\157\156"] = "\166\x61\154\151\144";
        $Qc->mo_oauth_show_success_message();
        goto mi;
        R8:
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\74\x73\164\162\157\x6e\147\76\x45\162\x72\x6f\x72\72\x20\x3c\x2f\x73\164\162\x6f\156\147\76\x20\x49\156\143\157\162\162\145\143\x74\40\104\x6f\155\x61\x69\156\x2f\x54\145\156\x61\156\164\x2f\x50\157\x6c\x69\x63\171\57\122\x65\141\x6c\x6d\56\x20\120\154\145\x61\163\x65\x20\x63\x6f\156\x66\151\147\165\162\145\x20\167\151\x74\x68\x20\143\157\x72\162\x65\x63\x74\x20\x76\141\154\165\x65\x73\40\x61\x6e\x64\40\x74\162\171\x20\141\147\x61\x69\x6e\56");
        $sg["\155\157\137\144\x69\163\x63\x6f\x76\x65\x72\171\137\166\141\154\151\x64\x61\x74\151\157\156"] = "\x69\x6e\x76\141\154\x69\144";
        $Qc->mo_oauth_show_error_message();
        mi:
        $qM[$ua] = new App($sg);
        $qM[$ua]->set_app_name($ua);
        $qM = apply_filters("\155\x6f\137\x6f\141\x75\164\150\137\x63\154\151\x65\156\x74\137\x73\141\x76\x65\137\141\x64\144\151\x74\x69\157\x6e\x61\154\x5f\146\151\x65\x6c\144\x5f\163\145\x74\x74\151\156\147\163\137\x69\156\164\145\x72\x6e\141\154", $qM);
        $Qc->mo_oauth_client_update_option("\x6d\157\x5f\x6f\141\165\x74\150\x5f\x61\x70\x70\x73\137\x6c\x69\163\x74", $qM);
        wp_redirect("\141\x64\x6d\151\x6e\x2e\160\x68\x70\77\160\141\x67\x65\x3d\155\157\137\x6f\x61\x75\x74\150\137\x73\x65\x74\x74\x69\156\147\163\46\x74\x61\142\75\143\157\x6e\146\x69\147\x26\x61\x63\164\151\x6f\x6e\75\x75\160\x64\141\x74\x65\x26\x61\160\x70\75" . urlencode($ua));
        ob:
        P2:
        if (!(isset($_POST["\155\157\137\157\141\165\164\150\137\x61\164\164\162\151\142\165\164\145\137\155\x61\x70\160\151\156\x67\x5f\x6e\157\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\x6f\141\165\x74\x68\x5f\x61\x74\x74\x72\151\142\165\164\x65\137\x6d\141\160\x70\151\x6e\147\137\156\157\156\143\145"])), "\155\157\137\157\141\x75\164\x68\137\141\164\164\x72\x69\142\165\164\145\137\155\x61\x70\x70\x69\x6e\147") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\157\x5f\x6f\x61\165\x74\150\137\141\164\164\162\151\x62\x75\x74\145\137\x6d\141\x70\160\x69\x6e\147" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto C0;
        }
        if (!current_user_can("\141\144\155\x69\156\151\163\164\x72\141\164\x6f\x72")) {
            goto vU;
        }
        $ua = isset($_POST[\MoOAuthConstants::POST_APP_NAME]) ? sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::POST_APP_NAME])) : '';
        $ec = $Qc->get_app_by_name($ua);
        $Eu = $ec->get_app_config('', false);
        $post = array_map("\x73\x61\x6e\x69\164\151\172\x65\137\164\x65\170\x74\137\x66\x69\x65\154\144", $_POST);
        $Eu = $this->change_attribute_mapping($post, $Eu);
        $Eu = apply_filters("\155\x6f\137\x6f\x61\165\164\x68\x5f\x63\154\151\145\156\x74\x5f\163\141\x76\x65\x5f\x61\x64\x64\151\x74\151\x6f\156\141\154\x5f\141\164\x74\x72\x5f\x6d\x61\x70\x70\x69\x6e\x67\x5f\x73\145\164\164\x69\156\x67\163\137\151\x6e\x74\145\x72\156\x61\154", $Eu);
        $Ui = $Qc->set_app_by_name($ua, $Eu);
        if (!$Ui) {
            goto a8;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\x75\x72\x20\163\x65\x74\164\151\x6e\x67\x73\40\x61\x72\145\x20\163\x61\166\145\144\40\x73\165\x63\x63\x65\x73\163\146\x75\x6c\x6c\x79\56");
        $Qc->mo_oauth_show_success_message();
        goto pQ;
        a8:
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x54\x68\x65\162\x65\40\167\141\163\40\141\156\40\x65\x72\x72\x6f\162\40\163\141\x76\151\x6e\147\40\163\145\x74\x74\x69\156\x67\163\56");
        $Qc->mo_oauth_show_error_message();
        pQ:
        wp_safe_redirect("\141\x64\155\x69\156\56\160\x68\x70\x3f\x70\x61\x67\145\x3d\x6d\x6f\137\157\x61\x75\164\x68\137\163\145\164\x74\151\x6e\147\163\46\x74\x61\142\75\143\157\156\x66\x69\147\x26\x61\x63\x74\151\x6f\156\x3d\165\160\144\141\164\x65\46\141\160\160\75" . rawurlencode($ua));
        vU:
        C0:
        qf:
        do_action("\x6d\157\x5f\157\141\165\164\150\x5f\x63\154\151\x65\x6e\x74\x5f\163\x61\x76\145\137\141\x70\160\137\163\145\164\x74\151\x6e\x67\163\x5f\151\156\164\x65\162\x6e\x61\154");
    }
    public function change_app_settings($post, $sg)
    {
        global $Qc;
        $C6 = '';
        $vu = '';
        $e7 = '';
        $ua = sanitize_text_field(wp_unslash(isset($post[\MoOAuthConstants::POST_APP_NAME]) ? $post[\MoOAuthConstants::POST_APP_NAME] : ''));
        if ("\x65\166\145\157\x6e\154\151\x6e\145" === $ua) {
            goto JP;
        }
        $Bl = isset($post["\155\x6f\137\x6f\x61\165\164\x68\x5f\x64\x69\163\x63\x6f\166\x65\x72\x79"]) ? $post["\x6d\x6f\x5f\x6f\141\x75\164\150\x5f\x64\x69\163\143\157\x76\x65\162\171"] : null;
        if (!empty($Bl)) {
            goto FT;
        }
        $C6 = isset($post["\155\x6f\x5f\x6f\x61\165\x74\x68\x5f\141\x75\x74\x68\157\x72\151\172\145\165\162\154"]) ? stripslashes($post["\155\157\137\x6f\141\x75\164\x68\x5f\141\165\164\150\157\162\151\172\x65\x75\x72\154"]) : '';
        $vu = isset($post["\x6d\157\x5f\157\141\x75\x74\x68\137\141\143\143\x65\x73\x73\164\x6f\x6b\145\156\165\162\154"]) ? stripslashes($post["\155\157\x5f\x6f\x61\x75\x74\x68\137\x61\x63\x63\145\x73\163\164\x6f\x6b\145\x6e\165\x72\154"]) : '';
        $e7 = isset($post["\155\157\137\157\141\x75\164\150\x5f\x72\x65\163\157\165\162\143\145\157\x77\156\145\x72\x64\x65\164\141\151\x6c\x73\x75\162\154"]) ? stripslashes($post["\155\157\137\x6f\x61\x75\x74\150\x5f\162\145\x73\x6f\x75\x72\x63\145\157\x77\156\x65\x72\x64\x65\164\x61\151\x6c\163\165\x72\154"]) : '';
        goto mw;
        FT:
        $sg["\145\170\151\163\164\x69\x6e\147\x5f\x61\160\160\137\146\154\x6f\x77"] = true;
        if (isset($post["\x6d\157\137\x6f\141\x75\x74\150\137\x70\162\x6f\x76\x69\x64\x65\x72\137\144\x6f\x6d\x61\x69\156"])) {
            goto qn;
        }
        if (!isset($post["\155\157\137\x6f\x61\x75\x74\x68\x5f\160\162\x6f\x76\151\x64\x65\x72\137\x74\145\156\x61\x6e\x74"])) {
            goto Uc;
        }
        $Kt = stripslashes(trim($post["\155\x6f\x5f\157\x61\165\164\x68\x5f\160\x72\157\166\x69\144\x65\x72\x5f\164\145\x6e\x61\x6e\164"]));
        $Bl = str_replace("\x74\145\156\141\156\x74", $Kt, $Bl);
        $sg["\164\x65\156\x61\156\164"] = $Kt;
        Uc:
        goto Xq;
        qn:
        $qP = stripslashes(rtrim($post["\155\x6f\137\x6f\x61\x75\x74\x68\x5f\160\x72\x6f\x76\151\144\x65\162\x5f\144\157\155\x61\151\x6e"], "\x2f"));
        $Bl = str_replace("\144\x6f\155\141\x69\156", $qP, $Bl);
        $sg["\x64\x6f\155\141\x69\156"] = $qP;
        Xq:
        if (isset($post["\155\x6f\137\x6f\x61\x75\x74\x68\137\x70\162\157\166\x69\144\x65\x72\x5f\160\x6f\x6c\151\143\171"])) {
            goto MC;
        }
        if (!isset($post["\x6d\x6f\137\x6f\141\165\x74\x68\x5f\x70\162\157\166\151\x64\x65\162\137\x72\145\x61\x6c\x6d"])) {
            goto Q3;
        }
        $yB = stripslashes(trim($post["\155\x6f\x5f\157\x61\165\x74\150\137\x70\x72\x6f\x76\151\144\x65\x72\137\x72\145\x61\154\x6d"]));
        $Bl = str_replace("\162\145\141\x6c\x6d\156\141\x6d\145", $yB, $Bl);
        $sg["\162\x65\x61\154\155"] = $yB;
        Q3:
        goto YZ;
        MC:
        $s_ = stripslashes(trim($post["\155\157\x5f\x6f\141\x75\164\150\137\x70\162\x6f\166\151\x64\x65\162\137\x70\x6f\x6c\151\x63\171"]));
        $Bl = str_replace("\x70\157\x6c\x69\x63\x79", $s_, $Bl);
        $sg["\160\157\x6c\x69\143\171"] = $s_;
        YZ:
        $pe = null;
        if (filter_var($Bl, FILTER_VALIDATE_URL)) {
            goto pJ;
        }
        $sg["\151\x73\137\x64\151\x73\143\x6f\166\x65\162\171\x5f\x76\x61\x6c\151\144"] = "\x66\x61\x6c\163\x65";
        goto jm;
        pJ:
        $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\x63\x5f\166\141\x6c\x69\144\137\144\151\163\143\x6f\166\x65\162\171\x5f\x65\160", true);
        $YK = array("\x73\163\x6c" => array("\x76\x65\162\x69\x66\171\x5f\x70\145\x65\162" => false, "\x76\145\x72\x69\146\171\x5f\x70\x65\145\162\137\156\x61\155\145" => false));
        $HM = @file_get_contents($Bl, false, stream_context_create($YK));
        $pe = array();
        if ($HM) {
            goto gD;
        }
        $sg["\151\x73\x5f\x64\151\163\143\157\166\145\162\171\137\166\141\x6c\x69\144"] = "\146\x61\154\x73\x65";
        goto zw;
        gD:
        $pe = json_decode($HM);
        $sg["\151\163\x5f\x64\151\163\143\x6f\166\x65\162\171\x5f\x76\141\154\151\x64"] = "\x74\162\165\x65";
        zw:
        $OX = isset($pe->scopes_supported[0]) ? $pe->scopes_supported[0] : '';
        $gZ = isset($pe->scopes_supported[1]) ? $pe->scopes_supported[1] : '';
        $uU = stripslashes($OX) . "\40" . stripslashes($gZ);
        $sg["\x64\151\x73\x63\x6f\x76\145\x72\x79"] = $Bl;
        $sg["\163\x63\157\160\145"] = isset($Ru) && !empty($Ru) ? $Ru : $uU;
        $C6 = isset($pe->authorization_endpoint) ? stripslashes($pe->authorization_endpoint) : '';
        $vu = isset($pe->token_endpoint) ? stripslashes($pe->token_endpoint) : '';
        $e7 = isset($pe->userinfo_endpoint) ? stripslashes($pe->userinfo_endpoint) : '';
        jm:
        mw:
        goto hD;
        JP:
        $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\141\x75\x74\150\137\145\x76\x65\x6f\156\x6c\x69\x6e\145\x5f\x65\x6e\141\142\x6c\145", 1);
        $Qc->mo_oauth_client_update_option("\x6d\157\x5f\157\141\165\164\150\137\x65\x76\x65\157\x6e\x6c\151\x6e\x65\x5f\x63\x6c\x69\145\x6e\x74\137\x69\x64", $dW);
        $Qc->mo_oauth_client_update_option("\155\x6f\x5f\x6f\141\x75\x74\150\x5f\x65\x76\145\157\156\x6c\x69\156\145\137\x63\154\151\x65\x6e\x74\137\x73\145\x63\x72\x65\164", $kM);
        if (!($Qc->mo_oauth_client_get_option("\155\x6f\137\157\x61\x75\x74\x68\x5f\145\166\145\157\156\x6c\x69\156\x65\137\x63\154\x69\x65\x6e\164\x5f\x69\x64") && $Qc->mo_oauth_client_get_option("\155\157\137\157\141\165\164\x68\x5f\x65\x76\145\x6f\156\154\151\156\145\137\143\154\151\x65\156\164\x5f\x73\x65\x63\x72\x65\x74"))) {
            goto ME;
        }
        $Bd = new Customer();
        $Ln = $Bd->add_oauth_application("\145\x76\145\157\x6e\x6c\x69\x6e\x65", "\105\x56\x45\x20\x4f\x6e\154\151\x6e\x65\x20\117\x41\165\164\x68");
        if ("\x41\x70\x70\154\151\x63\x61\x74\151\x6f\x6e\40\x43\162\x65\x61\164\x65\144" === $Ln) {
            goto Wz;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, $Ln);
        $this->mo_oauth_show_error_message();
        goto h7;
        Wz:
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\x6f\165\162\x20\163\145\x74\164\x69\x6e\147\x73\x20\167\145\x72\145\x20\x73\x61\166\x65\x64\56\x20\x47\x6f\40\x74\157\40\101\x64\166\x61\x6e\143\x65\144\40\x45\126\105\x20\117\x6e\154\151\x6e\x65\x20\123\145\164\x74\151\x6e\147\x73\x20\146\x6f\162\x20\143\x6f\156\146\151\147\x75\x72\151\156\147\x20\162\x65\163\164\x72\151\x63\x74\x69\x6f\x6e\163\40\157\156\40\165\x73\145\162\x20\163\151\x67\156\40\151\156\x2e");
        $this->mo_oauth_show_success_message();
        h7:
        ME:
        hD:
        isset($post["\x6d\x6f\x5f\x6f\x61\165\x74\150\137\163\x63\x6f\160\145"]) && !empty($post["\x6d\157\x5f\x6f\141\x75\x74\150\x5f\x73\x63\x6f\160\x65"]) ? $sg["\x73\x63\157\160\145"] = sanitize_text_field(wp_unslash($post["\x6d\x6f\x5f\157\x61\x75\x74\150\x5f\163\143\x6f\160\145"])) : '';
        $sg["\165\156\151\161\x75\145\137\x61\x70\x70\151\x64"] = isset($post["\x6d\x6f\x5f\x6f\x61\x75\164\x68\x5f\143\165\163\164\x6f\x6d\137\141\160\160\x5f\156\x61\155\x65"]) ? stripslashes($post["\155\157\137\x6f\x61\165\x74\x68\x5f\143\x75\163\164\157\155\137\x61\160\x70\137\x6e\141\155\x65"]) : '';
        $sg["\x63\x6c\x69\145\156\x74\x5f\151\144"] = $Qc->mooauthencrypt(sanitize_text_field(wp_unslash(isset($post["\155\x6f\137\157\141\165\x74\x68\137\143\x6c\151\x65\156\x74\137\x69\144"]) ? $post["\x6d\157\x5f\157\141\x75\x74\150\137\143\x6c\151\145\156\x74\137\151\144"] : '')));
        $sg["\x63\154\151\145\x6e\164\x5f\x73\145\143\162\145\164"] = $Qc->mooauthencrypt(wp_unslash(isset($post["\155\157\137\157\141\165\164\x68\x5f\x63\154\151\x65\156\x74\137\163\x65\x63\162\145\164"]) ? stripslashes(trim($post["\155\157\137\157\141\165\x74\x68\137\x63\x6c\x69\x65\x6e\x74\137\x73\145\x63\162\x65\164"])) : ''));
        $sg["\x63\x6c\151\145\x6e\x74\x5f\143\x72\145\144\x73\x5f\x65\x6e\143\162\160\x79\x74\145\x64"] = true;
        $sg["\163\145\156\x64\x5f\x68\145\141\144\145\162\163"] = isset($post["\155\x6f\x5f\x6f\x61\x75\164\150\137\141\165\164\x68\157\x72\151\x7a\x61\x74\151\x6f\156\137\150\x65\x61\x64\x65\x72"]) ? (int) filter_var($post["\155\x6f\137\x6f\x61\165\164\x68\x5f\x61\165\x74\x68\x6f\162\151\x7a\x61\x74\x69\157\156\x5f\150\145\141\144\x65\x72"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $sg["\163\145\x6e\144\137\x62\x6f\x64\x79"] = isset($post["\155\x6f\x5f\x6f\x61\x75\x74\150\137\x62\x6f\144\x79"]) ? (int) filter_var($post["\155\157\137\157\x61\x75\164\150\137\x62\x6f\144\x79"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $sg["\x73\x65\x6e\144\x5f\163\164\x61\164\x65"] = isset($_POST["\x6d\157\x5f\x6f\141\x75\164\150\137\x73\164\141\164\145"]) ? (int) filter_var($_POST["\155\157\x5f\x6f\141\x75\164\150\x5f\x73\164\141\x74\x65"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $sg["\163\145\x6e\x64\x5f\x6e\x6f\x6e\x63\145"] = isset($_POST["\155\x6f\x5f\x6f\141\x75\x74\x68\x5f\156\x6f\156\x63\145"]) ? (int) filter_var($_POST["\155\x6f\137\x6f\x61\x75\164\x68\137\x6e\157\156\x63\x65"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $sg["\163\145\x6e\x64\137\x73\143\x6f\160\145"] = isset($_POST["\155\157\x5f\157\x61\x75\164\x68\137\163\145\x6e\144\137\x73\x63\157\160\145"]) ? (int) filter_var($_POST["\155\157\x5f\x6f\141\x75\164\150\x5f\163\145\156\x64\x5f\163\143\157\x70\145"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $sg["\163\150\x6f\167\137\157\x6e\137\154\157\147\x69\156\137\x70\x61\x67\x65"] = isset($post["\x6d\x6f\x5f\157\x61\165\164\150\x5f\163\x68\x6f\167\x5f\157\x6e\137\x6c\157\x67\151\x6e\137\x70\141\147\145"]) ? (int) filter_var($post["\155\x6f\x5f\x6f\141\165\164\150\137\x73\x68\157\167\137\157\156\137\x6c\157\147\x69\x6e\x5f\160\141\x67\145"], FILTER_SANITIZE_NUMBER_INT) : 0;
        $sg["\156\x65\x6f\156\137\x61\x70\151\x5f\x6b\145\x79"] = isset($post["\x6d\157\137\156\145\x6f\x6e\x5f\141\x70\x69\x6b\145\x79"]) ? stripslashes($post["\155\157\x5f\156\x65\157\156\x5f\x61\160\x69\x6b\145\171"]) : '';
        $sg["\x6e\145\157\x6e\137\157\x72\x67\137\151\144"] = isset($post["\155\157\137\x6e\145\x6f\156\x5f\x6f\x72\x67\151\144"]) ? stripslashes($post["\155\x6f\137\x6e\x65\x6f\x6e\x5f\x6f\162\x67\x69\x64"]) : '';
        if (!(!empty($sg["\x61\x70\160\137\164\171\160\x65"]) && $sg["\141\160\x70\137\x74\x79\160\x65"] === "\157\141\165\x74\150\61")) {
            goto Oi;
        }
        $sg["\162\145\x71\x75\145\163\x74\x75\162\154"] = isset($post["\x6d\157\137\157\x61\x75\x74\x68\137\x72\x65\161\x75\x65\x73\x74\165\162\x6c"]) ? stripslashes($post["\155\157\137\157\141\165\x74\150\x5f\x72\145\161\165\145\x73\164\x75\x72\154"]) : '';
        Oi:
        if (isset($sg["\141\160\160\x49\144"])) {
            goto Tt;
        }
        $sg["\141\160\160\111\144"] = $ua;
        Tt:
        $sg["\x72\x65\144\151\x72\x65\143\164\137\165\162\151"] = sanitize_text_field(wp_unslash(isset($post["\x6d\x6f\137\165\x70\144\x61\164\145\137\x75\162\x6c"]) ? $post["\155\157\137\x75\160\x64\x61\164\145\137\165\162\154"] : site_url()));
        $sg["\141\x75\164\x68\157\x72\151\172\x65\165\x72\x6c"] = $C6;
        $sg["\141\x63\143\145\x73\x73\164\x6f\153\145\x6e\x75\x72\154"] = $vu;
        $sg["\141\x70\x70\x5f\164\x79\x70\145"] = isset($post["\x6d\157\x5f\157\x61\x75\x74\x68\137\141\160\160\x5f\x74\171\x70\145"]) ? stripslashes($post["\155\x6f\x5f\x6f\x61\x75\x74\x68\x5f\x61\x70\x70\137\x74\171\160\x65"]) : stripslashes("\157\141\x75\164\150");
        if (!($sg["\x61\x70\x70\137\164\x79\160\145"] == "\157\x61\x75\164\150" || $sg["\141\160\160\137\164\171\160\145"] == "\157\x61\165\164\150\61" || isset($post["\155\157\x5f\157\x61\165\x74\x68\x5f\x72\145\x73\157\165\162\x63\145\157\167\x6e\x65\x72\x64\145\164\x61\x69\x6c\x73\x75\162\154"]))) {
            goto SK;
        }
        $sg["\162\x65\x73\157\165\x72\143\x65\157\167\x6e\x65\x72\144\x65\x74\x61\x69\154\163\x75\162\x6c"] = $e7;
        SK:
        return $sg;
    }
    public function change_attribute_mapping($post, $sg)
    {
        $Qg = sanitize_text_field(wp_unslash($post["\x6d\157\x5f\157\x61\165\164\150\137\165\163\145\162\156\x61\155\x65\x5f\x61\164\164\x72"]));
        $sg["\x75\x73\145\162\x6e\141\x6d\x65\137\141\x74\164\x72"] = $Qg;
        return $sg;
    }
}
