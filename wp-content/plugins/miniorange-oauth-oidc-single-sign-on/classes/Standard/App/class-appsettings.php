<?php


namespace MoOauthClient\Standard;

use MoOauthClient\App;
use MoOauthClient\Free\AppSettings as FreeAppSettings;
class AppSettings extends FreeAppSettings
{
    public function __construct()
    {
        parent::__construct();
        add_action("\155\x6f\x5f\x6f\141\165\x74\150\x5f\143\x6c\151\x65\x6e\x74\137\163\x61\166\x65\x5f\141\x70\x70\137\163\145\x74\164\151\156\x67\163\137\151\156\164\x65\x72\156\x61\154", array($this, "\163\141\x76\145\x5f\162\x6f\x6c\x65\137\155\141\x70\160\151\x6e\x67"));
    }
    public function change_app_settings($post, $sg)
    {
        $sg = parent::change_app_settings($post, $sg);
        $sg["\x64\x69\x73\x70\x6c\141\x79\141\160\160\x6e\141\155\x65"] = isset($post["\x6d\157\x5f\157\x61\x75\164\150\x5f\144\x69\163\160\154\x61\x79\137\x61\x70\160\x5f\156\141\155\145"]) ? trim(stripslashes($post["\x6d\x6f\x5f\x6f\141\x75\164\x68\x5f\144\x69\163\x70\x6c\141\x79\x5f\x61\160\x70\x5f\x6e\141\x6d\x65"])) : '';
        return $sg;
    }
    public function change_attribute_mapping($post, $sg)
    {
        $sg = parent::change_attribute_mapping($post, $sg);
        $sg["\145\x6d\141\x69\x6c\137\x61\164\x74\162"] = isset($post["\155\x6f\x5f\x6f\x61\165\x74\x68\x5f\x65\155\x61\x69\154\x5f\141\164\x74\x72"]) ? trim(stripslashes($post["\155\157\137\157\141\x75\164\150\137\145\x6d\141\151\154\137\141\164\x74\162"])) : '';
        $sg["\x66\x69\162\163\164\156\x61\x6d\145\x5f\x61\x74\164\x72"] = isset($post["\155\157\x5f\x6f\x61\x75\x74\150\x5f\x66\x69\162\x73\164\x6e\x61\x6d\145\137\141\164\x74\x72"]) ? trim(stripslashes($post["\x6d\157\137\x6f\x61\x75\164\150\137\146\x69\x72\x73\164\156\x61\x6d\x65\137\x61\164\164\162"])) : '';
        $sg["\154\x61\x73\x74\156\x61\155\x65\x5f\x61\x74\x74\x72"] = isset($post["\155\x6f\137\157\x61\x75\164\x68\137\x6c\x61\163\164\156\x61\x6d\x65\x5f\x61\x74\x74\162"]) ? trim(stripslashes($post["\x6d\x6f\137\x6f\141\x75\x74\x68\137\154\141\163\x74\156\141\155\145\x5f\141\x74\x74\x72"])) : '';
        $sg["\145\x6e\141\x62\154\145\x5f\162\157\x6c\145\x5f\x6d\141\160\160\x69\x6e\147"] = isset($post["\145\x6e\141\142\154\x65\137\x72\157\154\145\x5f\x6d\141\160\x70\x69\156\x67"]) ? trim(stripslashes($post["\145\156\141\x62\154\145\137\162\x6f\x6c\x65\137\155\x61\160\160\x69\156\147"])) : false;
        $sg["\141\x6c\154\157\167\x5f\x64\x75\x70\154\151\143\141\x74\x65\137\x65\x6d\141\151\154\x73"] = isset($post["\x61\x6c\x6c\157\167\x5f\x64\x75\x70\154\151\143\141\164\x65\137\x65\x6d\x61\x69\154\163"]) ? trim(stripslashes($post["\x65\x6e\141\142\x6c\x65\x5f\162\x6f\154\x65\x5f\155\x61\x70\x70\151\156\147"])) : false;
        $sg["\x64\x69\163\160\x6c\141\x79\137\141\164\x74\162"] = isset($post["\157\141\x75\x74\x68\137\x63\x6c\x69\145\156\164\137\x61\x6d\x5f\144\x69\163\160\154\x61\x79\x5f\156\141\155\x65"]) ? trim(stripslashes($post["\157\x61\x75\164\x68\x5f\143\154\x69\145\x6e\164\x5f\141\x6d\x5f\144\151\x73\x70\x6c\x61\x79\x5f\x6e\x61\x6d\x65"])) : '';
        return $sg;
    }
    public function save_role_mapping()
    {
        global $Qc;
        $vV = $Qc->get_plugin_config()->get_current_config();
        $br = "\x64\x69\163\141\x62\154\x65\x64";
        $br = $Qc->mo_oauth_aemoutcrahsaphtn();
        if (!($br == "\144\x69\163\x61\x62\154\x65\144")) {
            goto O3O;
        }
        if (!(isset($_POST["\x6d\157\137\157\141\x75\x74\150\137\143\x6c\x69\x65\x6e\164\x5f\x73\x61\x76\145\137\x72\x6f\x6c\145\x5f\x6d\x61\x70\160\151\156\147\x5f\x6e\x6f\x6e\x63\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\137\x6f\141\x75\164\x68\x5f\143\154\151\x65\156\164\137\163\x61\166\145\137\x72\x6f\x6c\145\x5f\155\x61\x70\x70\x69\156\147\137\x6e\157\156\x63\x65"])), "\x6d\x6f\137\157\x61\x75\x74\x68\x5f\x63\x6c\151\145\156\164\137\163\141\x76\145\137\x72\x6f\x6c\x65\137\x6d\141\160\x70\151\156\147") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\157\x5f\x6f\x61\165\164\x68\137\143\x6c\151\145\x6e\164\137\163\141\x76\145\x5f\162\157\154\145\137\155\141\160\160\151\x6e\x67" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto hDZ;
        }
        if (!current_user_can("\x61\x64\155\x69\x6e\x69\163\x74\x72\x61\164\157\x72")) {
            goto t0h;
        }
        $ua = sanitize_text_field(wp_unslash(isset($_POST[\MoOAuthConstants::POST_APP_NAME]) ? $_POST[\MoOAuthConstants::POST_APP_NAME] : ''));
        $ec = $Qc->get_app_by_name($ua);
        $Eu = $ec->get_app_config('', false);
        $Eu["\137\x6d\141\160\x70\151\156\147\x5f\166\x61\x6c\165\x65\x5f\x64\x65\146\x61\165\x6c\164"] = isset($_POST["\x6d\x61\160\x70\151\156\x67\137\x76\x61\154\165\145\137\144\145\146\141\x75\154\164"]) ? sanitize_text_field(wp_unslash($_POST["\155\x61\x70\160\151\156\147\x5f\166\141\x6c\x75\x65\137\144\145\x66\141\x75\x6c\x74"])) : false;
        $Eu["\153\145\145\160\137\145\x78\151\x73\164\x69\x6e\147\x5f\165\x73\x65\162\137\162\157\154\x65\x73"] = isset($_POST["\153\x65\145\160\137\x65\x78\151\163\x74\151\156\147\137\x75\x73\145\162\x5f\x72\x6f\x6c\x65\x73"]) ? sanitize_text_field(wp_unslash($_POST["\153\145\145\x70\137\145\170\151\x73\164\x69\156\147\x5f\165\163\x65\x72\137\162\x6f\154\145\163"])) : 0;
        $Ui = $Qc->set_app_by_name($ua, $Eu);
        t0h:
        hDZ:
        O3O:
    }
}
