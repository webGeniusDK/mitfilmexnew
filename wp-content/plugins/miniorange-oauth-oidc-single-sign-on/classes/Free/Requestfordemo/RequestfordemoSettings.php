<?php


namespace MoOauthClient\Free;

use MoOauthClient\Customer;
class RequestfordemoSettings
{
    public function save_requestdemo_settings()
    {
        global $Qc;
        if (!(isset($_POST["\x6d\157\x5f\157\141\x75\164\x68\x5f\x61\160\160\x5f\162\x65\161\165\145\x73\164\144\x65\x6d\157\137\x6e\157\156\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\157\141\x75\164\x68\x5f\x61\160\160\137\x72\145\161\165\x65\x73\164\144\x65\155\157\137\x6e\157\x6e\x63\x65"])), "\x6d\157\x5f\157\x61\x75\x74\x68\137\141\x70\x70\137\x72\145\x71\165\x65\x73\164\144\x65\155\x6f") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\x5f\157\141\x75\164\x68\x5f\141\160\x70\x5f\x72\145\161\x75\x65\x73\164\x64\145\155\157" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto WJ;
        }
        if (!current_user_can("\x61\144\155\151\156\151\163\x74\162\x61\x74\x6f\162")) {
            goto Qm;
        }
        $Rd = isset($_POST["\x6d\157\137\157\x61\x75\164\150\x5f\x63\x6c\151\145\156\164\137\x64\x65\x6d\157\x5f\145\x6d\141\x69\154"]) ? sanitize_email(wp_unslash($_POST["\155\x6f\137\x6f\141\165\x74\150\x5f\143\x6c\x69\145\x6e\x74\137\x64\145\155\x6f\137\145\155\x61\x69\154"])) : '';
        $xZ = isset($_POST["\x6d\157\x5f\x6f\141\165\x74\x68\137\x63\x6c\151\x65\156\x74\137\x64\145\155\157\137\x70\x6c\x61\x6e"]) ? sanitize_text_field(wp_unslash($_POST["\155\x6f\137\x6f\x61\165\x74\150\137\x63\154\151\145\x6e\164\137\x64\145\x6d\157\x5f\x70\154\141\156"])) : '';
        $M8 = isset($_POST["\155\x6f\137\157\141\165\164\150\137\x63\154\x69\145\156\x74\x5f\144\145\x6d\157\x5f\x64\x65\x73\x63\162\x69\x70\x74\151\157\x6e"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\141\x75\x74\150\137\x63\154\x69\x65\156\x74\137\x64\x65\155\x6f\137\x64\145\163\143\x72\151\x70\x74\x69\x6f\156"])) : '';
        $Bd = new Customer();
        if ($Qc->mo_oauth_check_empty_or_null($Rd) || $Qc->mo_oauth_check_empty_or_null($xZ)) {
            goto TP;
        }
        $Ml = json_decode($Bd->mo_oauth_send_demo_alert($Rd, $xZ, $M8, "\127\120\x20\x4f\x41\x75\164\x68\x20\123\x69\x6e\x67\154\145\x20\x53\151\x67\156\x20\117\x6e\x20\x44\x65\155\x6f\x20\x52\145\x71\165\145\x73\164\40\55\x20" . $Rd), true);
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x54\150\x61\x6e\153\163\x20\146\157\162\x20\x67\x65\164\164\x69\x6e\147\40\151\156\x20\164\157\165\143\150\x21\x20\127\145\x20\x73\x68\x61\x6c\x6c\x20\x67\x65\164\40\142\141\143\x6b\40\x74\x6f\x20\x79\157\165\40\x73\x68\157\162\x74\154\x79\56");
        $Qc->mo_oauth_show_success_message();
        goto aU;
        TP:
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x50\154\145\x61\x73\x65\x20\146\151\154\x6c\x20\165\x70\40\x45\155\x61\x69\154\x20\146\x69\145\x6c\144\x20\164\157\x20\163\x75\x62\x6d\151\164\x20\171\157\165\162\40\161\x75\x65\162\x79\x2e");
        $Qc->mo_oauth_show_success_message();
        aU:
        Qm:
        WJ:
    }
}
