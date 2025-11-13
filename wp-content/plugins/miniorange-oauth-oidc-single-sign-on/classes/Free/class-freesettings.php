<?php


namespace MoOauthClient\Free;

use MoOauthClient\Settings;
use MoOauthClient\Free\CustomizationSettings;
use MoOauthClient\Free\RequestfordemoSettings;
use MoOauthClient\Free\AppSettings;
use MoOauthClient\Customer;
class FreeSettings
{
    private $common_settings;
    public function __construct()
    {
        $this->common_settings = new Settings();
        add_action("\x61\x64\x6d\x69\x6e\137\x69\x6e\x69\164", array($this, "\155\157\137\x6f\141\165\164\x68\137\143\154\151\145\156\x74\x5f\146\x72\x65\145\x5f\163\145\x74\164\x69\156\147\163"));
        add_action("\x61\x64\x6d\151\x6e\x5f\146\x6f\157\x74\145\162", array($this, "\155\x6f\137\157\141\165\164\150\x5f\x63\154\x69\145\x6e\164\x5f\146\x65\x65\144\142\x61\143\153\x5f\162\145\161\x75\x65\163\164"));
    }
    public function mo_oauth_client_free_settings()
    {
        global $Qc;
        $GV = new CustomizationSettings();
        $Bv = new RequestfordemoSettings();
        $GV->save_customization_settings();
        $Bv->save_requestdemo_settings();
        $UH = new AppSettings();
        $UH->save_app_settings();
        if (!(isset($_POST["\155\x6f\137\x6f\x61\x75\x74\150\137\144\x6f\x77\156\154\157\141\x64\137\142\141\143\x6b\x75\160\x5f\156\157\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\141\x75\164\150\x5f\x64\x6f\x77\x6e\154\157\x61\144\x5f\142\x61\x63\x6b\165\160\x5f\156\157\x6e\x63\x65"])), "\155\x6f\137\157\x61\165\164\x68\137\x64\157\167\x6e\x6c\x6f\141\144\137\142\x61\x63\x6b\165\160") && isset($_POST["\x6f\x70\x74\151\x6f\156"]) && "\x6d\x6f\137\157\141\x75\x74\x68\x5f\x64\x6f\167\x6e\x6c\x6f\141\x64\137\x62\141\143\153\165\160" === sanitize_text_field(wp_unslash($_POST["\157\x70\164\151\x6f\156"])) && $Qc->mo_oauth_aemoutcrahsaphtn() === "\x65\156\x61\142\x6c\145\144")) {
            goto J7;
        }
        if (!current_user_can("\155\x61\x6e\x61\x67\145\x5f\157\x70\164\x69\x6f\156\163")) {
            goto yI;
        }
        exit;
        yI:
        J7:
        if (!(isset($_POST["\155\x6f\x5f\157\x61\165\x74\150\137\143\x6c\151\145\156\164\137\146\145\x65\x64\x62\x61\143\x6b\x5f\x6e\157\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\x61\x75\164\x68\x5f\x63\x6c\151\145\156\164\x5f\146\x65\x65\x64\142\x61\143\153\x5f\156\x6f\x6e\x63\x65"])), "\x6d\x6f\137\x6f\141\165\164\x68\137\x63\x6c\x69\x65\156\x74\137\x66\x65\x65\144\x62\141\x63\x6b") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\x6f\137\157\x61\x75\x74\x68\x5f\x63\x6c\x69\x65\x6e\164\x5f\x66\145\145\144\142\141\143\153" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto hL;
        }
        if (!current_user_can("\x6d\141\156\141\x67\145\x5f\x6f\x70\164\151\x6f\156\x73")) {
            goto KE;
        }
        $user = wp_get_current_user();
        $Ln = "\120\x6c\165\147\151\156\x20\104\x65\x61\x63\164\151\x76\141\x74\x65\144\x3a";
        $FV = isset($_POST["\x64\x65\x61\x63\164\151\166\141\164\x65\137\162\x65\141\163\157\156\137\x72\x61\x64\151\157"]) ? sanitize_text_field(wp_unslash($_POST["\144\145\x61\x63\164\x69\166\x61\164\x65\137\162\145\141\163\x6f\x6e\x5f\162\141\x64\151\x6f"])) : false;
        $St = isset($_POST["\x71\x75\145\162\x79\137\146\x65\x65\x64\142\141\143\153"]) ? sanitize_text_field(wp_unslash($_POST["\161\x75\x65\x72\171\x5f\146\x65\145\x64\142\x61\143\x6b"])) : false;
        if ($FV) {
            goto gI;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\154\x65\x61\x73\x65\x20\163\145\x6c\x65\143\164\x20\x6f\156\x65\40\x6f\x66\x20\164\150\x65\40\162\145\x61\x73\157\x6e\163\56\40\111\146\x20\171\x6f\165\x72\x20\162\x65\x61\x73\157\x6e\x20\x69\163\x20\x6e\157\164\40\x6d\x65\156\x74\151\157\x6e\145\144\54\x20\x70\154\145\x61\163\x65\40\x73\145\x6c\x65\x63\x74\40\x4f\x74\150\145\162\56");
        $Qc->mo_oauth_show_error_message();
        gI:
        $Ln .= $FV;
        if (!$St) {
            goto ba;
        }
        $Ln .= "\72" . $St;
        ba:
        $Rd = $Qc->mo_oauth_client_get_option("\x6d\x6f\137\157\x61\165\164\150\137\x61\x64\155\151\x6e\x5f\145\x6d\141\151\x6c");
        if (!empty($Rd)) {
            goto S0;
        }
        $Rd = $user->user_email;
        S0:
        $Cd = $Qc->mo_oauth_client_get_option("\155\x6f\137\x6f\141\x75\x74\150\137\x61\144\x6d\151\x6e\x5f\x70\150\x6f\156\x65");
        $A2 = new Customer();
        $ZT = json_decode($A2->mo_oauth_send_email_alert($Rd, $Cd, $Ln), true);
        deactivate_plugins(MOC_DIR . "\155\157\137\157\141\165\x74\150\x5f\x73\145\x74\x74\x69\156\x67\163\x2e\x70\150\x70");
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\124\150\x61\156\x6b\40\x79\x6f\x75\x20\146\x6f\x72\x20\x74\x68\x65\x20\146\x65\x65\144\x62\141\x63\x6b\x2e");
        $Qc->mo_oauth_show_success_message();
        KE:
        hL:
        if (!(isset($_POST["\155\x6f\x5f\157\141\165\x74\150\137\143\x6c\x69\145\x6e\x74\x5f\x73\153\x69\x70\x5f\146\145\145\144\142\x61\x63\x6b\x5f\156\157\x6e\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\x6f\141\x75\164\150\137\x63\x6c\x69\x65\156\x74\x5f\163\153\151\160\137\146\x65\x65\144\x62\x61\x63\x6b\137\156\x6f\156\143\145"])), "\155\x6f\137\x6f\x61\x75\164\150\x5f\143\154\151\145\x6e\164\137\163\x6b\151\160\137\146\x65\x65\144\142\x61\x63\153") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\157\x5f\x6f\x61\165\164\x68\x5f\143\154\x69\145\x6e\164\x5f\x73\153\x69\x70\137\146\145\145\x64\142\141\143\x6b" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto I0;
        }
        if (!current_user_can("\x6d\141\x6e\141\147\145\x5f\x6f\x70\x74\x69\157\156\163")) {
            goto Bc;
        }
        deactivate_plugins(MOC_DIR . "\x6d\x6f\x5f\x6f\141\x75\x74\150\x5f\x73\145\164\x74\151\156\147\163\56\x70\150\x70");
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\x6c\165\x67\151\x6e\x20\104\145\x61\143\164\151\x76\141\x74\x65\x64\x2e");
        $Qc->mo_oauth_show_success_message();
        Bc:
        I0:
    }
    public function mo_oauth_client_feedback_request()
    {
        $UB = new \MoOauthClient\Free\Feedback();
        $UB->show_form();
    }
}
