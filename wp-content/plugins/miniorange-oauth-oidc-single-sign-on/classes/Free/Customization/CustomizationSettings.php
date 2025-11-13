<?php


namespace MoOauthClient\Free;

class CustomizationSettings
{
    public function save_customization_settings()
    {
        global $Qc;
        $vV = $Qc->get_plugin_config()->get_current_config();
        $br = "\x64\x69\163\141\142\154\145\144";
        $br = $Qc->mo_oauth_aemoutcrahsaphtn();
        if (!($br == "\144\151\x73\141\x62\154\145\144")) {
            goto Nz;
        }
        if (!(isset($_POST["\155\x6f\137\x6f\141\x75\164\x68\137\141\x70\x70\137\x63\165\x73\x74\157\x6d\x69\172\x61\164\151\x6f\156\x5f\x6e\157\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\157\137\x6f\141\x75\164\x68\x5f\x61\x70\x70\x5f\143\165\x73\164\x6f\155\x69\x7a\141\x74\151\157\x6e\x5f\x6e\157\x6e\x63\x65"])), "\x6d\x6f\137\x6f\x61\165\164\x68\x5f\141\160\x70\137\143\165\163\164\157\155\151\x7a\x61\x74\151\x6f\x6e") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\x5f\x6f\141\165\x74\150\x5f\141\x70\160\x5f\143\x75\163\x74\157\155\151\x7a\x61\x74\151\x6f\156" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto MY;
        }
        if (!current_user_can("\x61\144\155\151\156\151\x73\x74\x72\x61\164\157\x72")) {
            goto m2;
        }
        isset($_POST["\x6d\157\x5f\157\x61\165\164\x68\137\x69\143\157\x6e\137\164\x68\145\155\x65"]) ? $Qc->mo_oauth_client_update_option("\155\x6f\137\157\x61\165\164\x68\137\151\143\157\x6e\x5f\x74\x68\145\155\145", sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\157\141\x75\x74\150\x5f\x69\x63\157\x6e\137\x74\150\145\x6d\x65"]))) : $Qc->mo_oauth_client_update_option("\155\157\137\x6f\x61\x75\x74\x68\x5f\151\143\x6f\156\137\164\x68\145\155\145", '');
        isset($_POST["\x6d\157\x5f\157\141\x75\x74\x68\137\x69\143\x6f\x6e\137\163\150\x61\160\145"]) ? $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\x61\165\164\150\x5f\151\x63\157\x6e\x5f\163\150\141\160\x65", sanitize_text_field(wp_unslash($_POST["\155\157\x5f\x6f\x61\165\x74\x68\137\x69\x63\x6f\156\x5f\163\x68\141\160\x65"]))) : $Qc->mo_oauth_client_update_option("\x6d\157\x5f\157\141\165\x74\150\x5f\151\143\x6f\156\x5f\x73\x68\141\160\145", '');
        isset($_POST["\x6d\157\137\157\141\165\x74\150\137\x69\143\x6f\x6e\137\x65\x66\x66\x65\143\164\x5f\163\x63\141\154\x65"]) ? $Qc->mo_oauth_client_update_option("\x6d\157\x5f\157\x61\165\164\x68\137\151\x63\x6f\x6e\x5f\145\146\x66\145\143\x74\137\x73\x63\141\x6c\145", sanitize_text_field(wp_unslash($_POST["\155\157\137\x6f\x61\165\x74\150\137\x69\x63\157\156\x5f\x65\x66\146\145\143\164\137\163\143\141\x6c\145"]))) : $Qc->mo_oauth_client_update_option("\155\157\x5f\157\x61\165\x74\150\x5f\151\143\x6f\156\137\x65\146\146\x65\143\164\x5f\163\x63\141\154\x65", '');
        isset($_POST["\x6d\157\137\157\141\x75\164\x68\x5f\x69\x63\157\156\x5f\145\146\146\x65\143\164\137\x73\x68\x61\144\x6f\x77"]) ? $Qc->mo_oauth_client_update_option("\155\x6f\x5f\x6f\141\x75\x74\150\x5f\151\x63\157\x6e\137\145\146\x66\145\143\x74\137\163\x68\141\x64\x6f\167", sanitize_text_field(wp_unslash($_POST["\x6d\157\137\x6f\141\x75\164\150\137\151\x63\157\x6e\137\145\146\x66\x65\x63\164\x5f\x73\x68\x61\144\157\167"]))) : $Qc->mo_oauth_client_update_option("\x6d\x6f\137\157\x61\x75\x74\150\x5f\151\143\x6f\156\x5f\145\146\146\145\143\x74\x5f\163\x68\x61\x64\x6f\167", '');
        isset($_POST["\x6d\157\x5f\x6f\x61\165\164\150\x5f\x69\x63\x6f\156\x5f\x77\x69\144\x74\150"]) ? $Qc->mo_oauth_client_update_option("\155\x6f\x5f\x6f\141\165\164\x68\x5f\x69\x63\157\x6e\x5f\x77\151\144\x74\x68", sanitize_text_field(wp_unslash($_POST["\155\157\137\x6f\x61\x75\x74\150\x5f\151\x63\x6f\156\137\167\x69\x64\x74\150"]))) : $Qc->mo_oauth_client_update_option("\x6d\157\x5f\157\141\x75\164\x68\x5f\x69\143\157\156\x5f\x77\151\144\164\150", '');
        isset($_POST["\155\157\x5f\x6f\x61\x75\x74\150\x5f\151\x63\x6f\156\x5f\150\x65\151\147\x68\x74"]) ? $Qc->mo_oauth_client_update_option("\155\x6f\x5f\157\x61\165\x74\150\x5f\151\x63\x6f\156\x5f\x68\x65\151\x67\x68\164", sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\x6f\141\x75\x74\150\137\151\143\157\x6e\x5f\150\x65\x69\x67\150\x74"]))) : $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\157\141\x75\164\150\137\x69\x63\x6f\x6e\137\x68\145\151\x67\150\164", '');
        isset($_POST["\155\157\137\x6f\x61\165\x74\x68\137\x69\x63\x6f\156\x5f\143\157\154\x6f\x72"]) ? $Qc->mo_oauth_client_update_option("\155\157\x5f\157\141\165\x74\150\137\x69\x63\x6f\156\137\143\157\x6c\157\162", sanitize_text_field(wp_unslash($_POST["\155\157\x5f\x6f\x61\x75\x74\150\x5f\151\x63\x6f\156\x5f\x63\157\154\157\x72"]))) : $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\141\165\x74\x68\x5f\151\x63\157\156\x5f\143\157\154\x6f\x72", '');
        isset($_POST["\155\157\x5f\157\x61\165\164\x68\137\151\143\x6f\x6e\137\x63\x75\163\x74\157\155\x5f\143\157\x6c\x6f\x72"]) ? $Qc->mo_oauth_client_update_option("\x6d\157\137\x6f\x61\165\164\150\137\x69\x63\157\156\x5f\143\165\x73\164\157\155\x5f\143\x6f\x6c\157\x72", sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\157\x61\x75\164\150\x5f\151\143\x6f\156\137\143\x75\x73\x74\157\155\x5f\x63\157\x6c\x6f\x72"]))) : $Qc->mo_oauth_client_update_option("\x6d\157\137\x6f\141\x75\x74\150\137\151\143\157\156\x5f\x63\165\163\x74\x6f\x6d\x5f\x63\157\154\x6f\162", '');
        isset($_POST["\155\x6f\x5f\x6f\141\165\164\150\x5f\151\x63\157\x6e\137\x73\x6d\x61\x72\x74\x5f\143\157\154\x6f\162\137\x31"]) ? $Qc->mo_oauth_client_update_option("\x6d\x6f\137\x6f\x61\x75\164\x68\x5f\x69\x63\x6f\x6e\x5f\163\155\x61\x72\164\137\x63\x6f\x6c\x6f\x72\x5f\x31", sanitize_text_field(wp_unslash($_POST["\155\157\137\x6f\141\x75\164\150\x5f\151\143\x6f\156\137\x73\155\141\x72\164\x5f\x63\157\154\x6f\162\137\61"]))) : $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\141\x75\164\x68\x5f\x69\143\x6f\156\x5f\x73\155\141\162\164\137\143\157\154\x6f\162\x5f\x31", '');
        isset($_POST["\x6d\157\x5f\x6f\141\x75\x74\x68\137\x69\143\x6f\156\137\x73\155\x61\x72\x74\137\143\157\154\157\162\x5f\x32"]) ? $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\x61\x75\x74\x68\137\151\x63\x6f\x6e\137\163\155\141\162\x74\x5f\143\x6f\x6c\157\x72\x5f\x32", sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\x6f\141\165\x74\150\x5f\x69\x63\x6f\156\137\x73\155\141\162\164\x5f\x63\157\154\x6f\x72\137\x32"]))) : $Qc->mo_oauth_client_update_option("\155\157\x5f\157\141\165\x74\150\x5f\x69\143\x6f\156\137\163\155\x61\x72\x74\137\143\157\154\157\162\x5f\62", '');
        isset($_POST["\x6d\x6f\x5f\x6f\x61\x75\x74\150\x5f\x69\x63\x6f\x6e\137\x63\165\x72\166\145"]) ? $Qc->mo_oauth_client_update_option("\155\157\x5f\157\141\165\x74\x68\137\x69\x63\157\x6e\137\x63\x75\x72\166\145", sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\x6f\141\x75\164\150\137\x69\x63\x6f\x6e\x5f\x63\165\x72\166\x65"]))) : $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\141\x75\164\x68\137\151\x63\157\x6e\x5f\x63\x75\x72\166\x65", '');
        isset($_POST["\155\x6f\137\157\141\165\x74\150\137\x69\x63\x6f\x6e\x5f\163\151\x7a\145"]) ? $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\x61\x75\x74\150\137\x69\143\x6f\x6e\x5f\163\151\x7a\145", sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\157\141\x75\x74\150\137\x69\143\157\156\137\163\151\172\145"]))) : $Qc->mo_oauth_client_update_option("\x6d\157\137\157\x61\165\164\150\x5f\x69\x63\x6f\156\x5f\163\151\172\145", '');
        isset($_POST["\x6d\157\137\x6f\141\165\x74\x68\137\x69\143\157\x6e\x5f\x6d\x61\162\147\x69\156"]) ? $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\141\165\164\150\x5f\x69\143\157\x6e\137\155\x61\162\x67\x69\156", sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\141\165\x74\x68\x5f\151\x63\157\156\137\x6d\141\162\147\151\156"]))) : $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\x61\x75\x74\x68\x5f\x69\x63\157\x6e\137\x6d\141\x72\147\x69\x6e", '');
        isset($_POST["\x6d\157\137\x6f\141\x75\164\x68\x5f\x69\143\157\156\x5f\143\157\156\x66\151\147\x75\x72\x65\x5f\x63\163\x73"]) ? $Qc->mo_oauth_client_update_option("\155\157\137\x6f\x61\165\164\150\x5f\x69\x63\x6f\x6e\137\143\157\x6e\146\151\x67\165\x72\x65\137\x63\163\x73", sanitize_text_field(wp_unslash($_POST["\155\157\x5f\157\x61\165\164\x68\x5f\151\x63\x6f\x6e\x5f\143\157\x6e\146\151\147\165\x72\145\137\x63\163\x73"]))) : $Qc->mo_oauth_client_update_option("\x6d\157\x5f\157\x61\165\x74\x68\137\x69\143\x6f\156\137\143\157\x6e\146\151\x67\165\162\145\x5f\x63\163\163", '');
        isset($_POST["\155\157\x5f\157\141\x75\x74\150\x5f\143\x75\x73\164\157\155\x5f\154\157\147\x6f\165\x74\x5f\164\145\170\164"]) ? $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\157\141\165\164\150\x5f\143\x75\x73\x74\157\x6d\137\x6c\157\147\x6f\x75\164\137\x74\145\x78\x74", wp_unslash($_POST["\x6d\x6f\x5f\157\x61\x75\x74\150\x5f\x63\x75\x73\164\157\x6d\x5f\x6c\157\x67\x6f\165\x74\x5f\164\145\170\164"])) : $Qc->mo_oauth_client_update_option("\155\157\137\x6f\141\165\x74\x68\x5f\143\x75\x73\164\x6f\x6d\x5f\154\157\147\x6f\165\164\x5f\x74\x65\170\164", '');
        isset($_POST["\155\157\137\x6f\x61\x75\x74\150\x5f\x77\x69\x64\x67\x65\x74\x5f\x63\x75\163\164\157\x6d\x69\x7a\x65\137\x74\145\170\164"]) ? $Qc->mo_oauth_client_update_option("\155\157\137\157\x61\x75\164\x68\137\167\151\144\x67\145\164\137\x63\x75\163\164\x6f\x6d\151\172\x65\x5f\164\145\170\164", sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\157\x61\x75\x74\150\x5f\x77\151\144\x67\145\164\x5f\143\165\x73\x74\x6f\x6d\x69\172\x65\x5f\164\x65\170\x74"]))) : $Qc->mo_oauth_client_update_option("\155\x6f\x5f\157\141\165\x74\x68\x5f\x77\151\x64\147\145\164\137\143\165\163\x74\157\155\151\172\x65\x5f\164\145\170\x74", '');
        $Wk = preg_replace("\57\x5c\x6e\53\57", "\xa", trim(sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\x6f\141\x75\x74\150\x5f\151\143\x6f\156\x5f\143\x6f\x6e\x66\151\147\x75\162\x65\x5f\143\x73\163"]))));
        $qM = $Qc->mo_oauth_client_get_option("\x6d\x6f\x5f\157\141\165\164\x68\137\141\x70\x70\x73\137\154\151\163\164");
        $rh = (array) $Qc->mo_oauth_client_get_option("\x6d\157\137\x6f\x61\x75\x74\150\x5f\x6c\157\x67\151\x6e\137\142\x75\164\x74\x6f\156\x5f\143\165\x73\164\157\x6d\x69\172\x65\x5f\x64\x69\x73\160\154\x61\171\x5f\164\145\170\164");
        foreach ($qM as $Rf => $ec) {
            $v9 = '' !== $ec->get_app_config("\x75\x6e\151\x71\x75\145\137\x61\160\x70\151\144") ? $ec->get_app_config("\165\x6e\x69\161\165\x65\137\141\x70\x70\151\144") : $ec->get_app_config("\141\160\x70\x49\144");
            $v9 = str_replace("\x20", "\x5f", $v9);
            $rh["\155\157\137\157\x61\165\x74\150\137\154\x6f\x67\x69\156\x5f\x62\x75\x74\164\157\x6e\137\x63\165\x73\x74\x6f\155\151\x7a\145\x5f\x64\x69\163\160\x6c\x61\x79\x5f\164\145\170\164\x5f" . $v9] = !empty($_POST["\155\157\x5f\157\x61\165\x74\x68\x5f\x6c\157\x67\x69\x6e\x5f\142\x75\x74\x74\x6f\x6e\x5f\143\165\x73\x74\157\x6d\x69\x7a\145\x5f\144\151\x73\160\x6c\x61\x79\x5f\164\x65\x78\164\137" . $v9]) ? sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\157\x61\165\x74\150\x5f\154\x6f\x67\x69\x6e\137\x62\x75\x74\164\x6f\x6e\137\143\x75\163\x74\157\155\x69\172\x65\137\144\151\x73\x70\x6c\x61\171\x5f\x74\x65\170\x74\x5f" . $v9])) : '';
            Z8:
        }
        ru:
        $Qc->mo_oauth_client_update_option("\155\x6f\x5f\157\x61\165\164\x68\137\x6c\157\147\x69\156\x5f\142\x75\164\x74\157\156\137\x63\165\x73\x74\157\155\151\x7a\145\x5f\x64\151\x73\x70\x6c\x61\171\x5f\164\145\x78\x74", $rh);
        $Qc->mo_oauth_client_update_option("\155\157\x5f\143\165\x73\164\x6f\155\137\150\x74\x6d\154\x5f\x77\x69\x74\x68\137\x6c\x6f\147\x6f\165\x74\137\x6c\151\x6e\153", isset($_POST["\x6d\x6f\137\x63\165\x73\164\x6f\x6d\137\x68\x74\155\154\x5f\167\151\164\x68\x5f\154\x6f\x67\x6f\x75\x74\x5f\154\151\156\x6b"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\143\x75\x73\x74\157\155\x5f\150\164\x6d\154\x5f\x77\x69\164\150\x5f\x6c\157\x67\157\x75\x74\x5f\154\x69\x6e\x6b"])) : "\x66\x61\154\163\145");
        $Qc->mo_oauth_client_update_option("\x6d\x6f\137\x61\x70\x70\154\171\137\143\165\x73\x74\157\x6d\x69\x7a\145\x64\137\x73\145\x74\x74\x69\156\147\x5f\157\156\x5f\167\160\137\x61\144\155\x69\x6e", isset($_POST["\x6d\x6f\x5f\x61\x70\160\x6c\x79\x5f\143\165\163\x74\x6f\x6d\x69\172\145\x64\137\x73\145\164\164\x69\x6e\147\x5f\157\156\x5f\167\160\137\141\144\155\151\156"]) ? sanitize_text_field(wp_unslash($_POST["\155\157\137\x61\160\160\x6c\171\137\x63\x75\163\164\157\x6d\x69\172\x65\x64\137\x73\145\x74\164\x69\156\147\137\x6f\156\137\167\x70\x5f\x61\144\x6d\151\x6e"])) : false);
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\157\x75\x72\x20\x73\x65\x74\x74\x69\156\147\x73\x20\167\145\x72\145\40\163\141\x76\145\x64");
        $Qc->mo_oauth_show_success_message();
        m2:
        MY:
        Nz:
    }
    public function set_default_customize_value()
    {
        global $Qc;
        $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\157\141\165\164\150\x5f\151\x63\157\156\137\164\x68\145\x6d\145", "\160\162\x65\x76\151\157\x75\x73");
        $Qc->mo_oauth_client_update_option("\155\157\x5f\157\141\x75\x74\150\x5f\151\x63\x6f\x6e\137\163\x68\x61\x70\x65", "\x6c\x6f\156\147\142\165\164\x74\x6f\x6e");
        $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\157\141\165\164\150\137\x69\143\x6f\x6e\x5f\145\x66\146\x65\x63\164\x5f\163\x63\x61\x6c\x65", '');
        $Qc->mo_oauth_client_update_option("\x6d\x6f\137\157\x61\x75\x74\150\137\x69\143\x6f\x6e\x5f\x65\x66\146\x65\143\164\137\x73\x68\x61\144\x6f\x77", '');
        if ($Qc->mo_oauth_client_get_option("\x6d\157\x5f\157\141\165\x74\150\137\x69\143\x6f\x6e\x5f\167\151\x64\x74\150")) {
            goto VZ;
        }
        $Qc->mo_oauth_client_update_option("\x6d\x6f\137\x6f\141\165\164\x68\x5f\x69\143\x6f\156\x5f\x77\151\144\x74\x68", "\x32\x37\60");
        VZ:
        if (!$Qc->mo_oauth_client_get_option("\155\157\137\x6f\141\x75\164\150\x5f\151\x63\157\x6e\x5f\150\145\x69\x67\x68\164")) {
            goto C2;
        }
        $jp = $Qc->mo_oauth_client_get_option("\x6d\157\137\157\141\x75\x74\150\x5f\x72\145\143\x74\151\x66\171\137\x69\x63\x6f\x6e\x5f\150\145\151\x67\x68\164\137\146\154\141\147");
        if (!($jp == false)) {
            goto Lb;
        }
        $cn = $Qc->mo_oauth_client_get_option("\155\157\137\x6f\x61\x75\x74\150\x5f\151\143\157\x6e\137\150\x65\151\x67\x68\x74");
        $cn = (int) $cn;
        $cn = $cn * 2;
        $cn = (string) $cn;
        $Qc->mo_oauth_client_update_option("\155\157\137\157\x61\165\164\150\137\x69\x63\x6f\x6e\137\x68\145\151\x67\x68\x74", $cn);
        $Qc->mo_oauth_client_update_option("\155\x6f\x5f\x6f\141\165\164\x68\137\162\145\x63\x74\x69\146\171\x5f\151\143\157\156\x5f\150\x65\151\x67\x68\164\137\x66\x6c\x61\147", True);
        Lb:
        goto Hl;
        C2:
        $Qc->mo_oauth_client_update_option("\155\157\137\157\x61\x75\164\150\137\x69\x63\157\x6e\x5f\150\145\151\147\x68\164", "\x33\x30");
        $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\141\165\164\x68\x5f\x72\x65\x63\x74\x69\146\x79\x5f\x69\x63\x6f\x6e\x5f\150\145\151\x67\x68\164\x5f\146\154\141\x67", True);
        Hl:
        $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\x61\165\164\x68\x5f\x69\143\157\x6e\x5f\143\x6f\x6c\157\162", "\43\x30\x30\x30\60\x30\x30");
        $Qc->mo_oauth_client_update_option("\155\x6f\137\157\141\x75\164\x68\137\x69\x63\157\156\137\143\165\163\x74\157\155\x5f\x63\x6f\x6c\157\x72", "\43\x30\60\x38\x65\x63\x32");
        $Qc->mo_oauth_client_update_option("\155\x6f\137\x6f\x61\165\x74\150\137\151\x63\x6f\x6e\137\x73\155\141\x72\x74\x5f\143\157\154\x6f\x72\x5f\61", "\43\106\x46\61\106\x34\x42");
        $Qc->mo_oauth_client_update_option("\x6d\157\x5f\x6f\x61\x75\164\x68\x5f\151\x63\157\156\137\x73\x6d\x61\162\x74\137\143\157\x6c\157\x72\137\x32", "\x23\62\x30\x30\x38\x46\x46");
        $Qc->mo_oauth_client_update_option("\155\157\x5f\157\141\x75\164\150\x5f\151\x63\157\x6e\137\143\165\x72\166\x65", "\64");
        $Qc->mo_oauth_client_update_option("\155\157\137\157\x61\165\x74\150\x5f\x69\143\x6f\156\137\x73\x69\x7a\x65", "\63\x30");
        if ($Qc->mo_oauth_client_get_option("\155\x6f\x5f\157\141\165\x74\150\137\151\x63\157\x6e\137\x6d\x61\162\x67\x69\156")) {
            goto au;
        }
        $Qc->mo_oauth_client_update_option("\155\157\x5f\x6f\141\x75\x74\150\x5f\x69\143\157\156\137\155\141\162\147\x69\x6e", "\x34");
        au:
    }
    public function mo_oauth_custom_icons_intiater()
    {
        global $Qc;
        $FT = $Qc->mo_oauth_client_get_option("\155\157\137\157\x61\x75\164\x68\x5f\151\x63\157\x6e\137\x74\x68\x65\155\x65");
        $HA = $Qc->mo_oauth_client_get_option("\155\x6f\137\x6f\x61\165\x74\x68\x5f\151\x63\x6f\156\137\x73\150\x61\160\145");
        if (!((!$FT || empty($FT)) && (!$HA || empty($HA)))) {
            goto ao;
        }
        $yG = $this->set_default_customize_value();
        ao:
    }
}
