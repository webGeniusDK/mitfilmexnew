<?php


namespace MoOauthClient\Premium;

use MoOauthClient\App;
use MoOauthClient\Standard\AppSettings as StandardAppSettings;
class AppSettings extends StandardAppSettings
{
    public function __construct()
    {
        parent::__construct();
        add_action("\x6d\x6f\137\x6f\x61\165\164\x68\137\x63\x6c\151\145\x6e\164\137\163\x61\x76\145\x5f\141\160\x70\137\x73\x65\x74\164\151\156\147\x73\x5f\151\x6e\x74\145\x72\x6e\x61\x6c", array($this, "\x73\141\x76\x65\137\162\157\154\x65\x5f\x6d\x61\160\x70\x69\156\x67"));
    }
    public function change_app_settings($post, $sg)
    {
        global $Qc;
        $sg = parent::change_app_settings($post, $sg);
        $sg["\147\162\x6f\165\160\x64\x65\164\141\x69\154\x73\165\x72\154"] = isset($post["\155\157\137\157\141\165\x74\x68\x5f\147\x72\157\165\160\144\x65\164\x61\x69\x6c\163\165\162\154"]) ? trim(stripslashes($post["\155\x6f\x5f\x6f\x61\165\164\150\137\x67\x72\157\x75\160\144\145\x74\x61\x69\154\x73\165\x72\154"])) : '';
        $sg["\147\x72\141\x6e\x74\x5f\164\171\160\145"] = isset($post["\147\x72\x61\x6e\x74\137\164\171\160\145"]) ? stripslashes($post["\147\x72\141\x6e\164\137\164\x79\160\x65"]) : "\x41\165\164\150\157\162\x69\172\141\164\x69\x6f\x6e\40\103\x6f\144\x65\x20\x47\x72\141\x6e\164";
        if (isset($post["\145\156\141\x62\154\x65\137\157\141\x75\x74\x68\137\x77\160\137\x6c\x6f\147\151\x6e"]) && "\157\x6e" === $post["\145\156\x61\142\154\x65\x5f\x6f\x61\165\x74\x68\x5f\167\160\137\x6c\x6f\147\x69\x6e"]) {
            goto CG;
        }
        $Qc->mo_oauth_client_delete_option("\x6d\x6f\x5f\157\141\165\x74\x68\x5f\145\x6e\141\142\154\x65\x5f\x6f\141\x75\164\150\x5f\167\160\x5f\x6c\157\147\x69\x6e");
        goto lv;
        CG:
        $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\141\165\x74\150\137\x65\156\x61\x62\154\x65\x5f\x6f\x61\x75\164\x68\137\167\x70\x5f\x6c\x6f\x67\151\x6e", isset($_GET["\141\x70\160"]) ? sanitize_text_field(wp_unslash($_GET["\x61\x70\160"])) : '');
        lv:
        return $sg;
    }
    public function save_advanced_grant_settings()
    {
        if (!(!isset($_POST["\x6d\x6f\137\157\x61\165\164\x68\x5f\147\162\141\x6e\164\x5f\163\145\x74\164\151\x6e\x67\163\x5f\x6e\x6f\156\x63\x65"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\137\157\x61\x75\164\150\x5f\147\x72\141\156\164\137\x73\x65\164\x74\x69\x6e\147\x73\x5f\x6e\157\156\143\145"])), "\155\157\x5f\x6f\x61\x75\x74\150\x5f\x67\162\141\156\x74\x5f\x73\x65\164\164\x69\156\x67\x73"))) {
            goto jc;
        }
        return;
        jc:
        $post = $_POST;
        if (!(!isset($post[\MoOAuthConstants::OPTION]) || "\x6d\157\x5f\x6f\141\165\164\150\137\x67\x72\141\x6e\164\x5f\163\145\x74\164\151\x6e\147\163" !== $post[\MoOAuthConstants::OPTION])) {
            goto U0;
        }
        return;
        U0:
        if (!(!isset($post[\MoOAuthConstants::POST_APP_NAME]) || empty($post[\MoOAuthConstants::POST_APP_NAME]))) {
            goto J2;
        }
        return;
        J2:
        global $Qc;
        $vV = $Qc->get_plugin_config()->get_current_config();
        $br = "\144\x69\163\141\x62\x6c\x65\144";
        $br = $Qc->mo_oauth_aemoutcrahsaphtn();
        if (!($br == "\x64\x69\x73\141\142\154\145\144")) {
            goto qq;
        }
        if (!current_user_can("\x61\x64\x6d\x69\x6e\x69\163\x74\162\x61\164\x6f\x72")) {
            goto V5;
        }
        $wc = $post[\MoOAuthConstants::POST_APP_NAME];
        $sg = $Qc->get_app_by_name($wc);
        $sg = $sg->get_app_config('', false);
        $sg = $this->save_grant_settings($post, $sg);
        $Qc->set_app_by_name($wc, $sg);
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\157\x75\162\40\x53\145\x74\164\x69\x6e\147\x73\40\150\x61\x76\x65\40\142\x65\x65\156\40\x73\x61\166\x65\144\x20\163\x75\x63\143\145\163\163\146\x75\x6c\154\171\56");
        $Qc->mo_oauth_show_success_message();
        wp_safe_redirect("\x61\144\x6d\x69\156\x2e\x70\x68\x70\x3f\160\x61\147\145\75\155\157\x5f\x6f\141\165\x74\x68\137\x73\145\164\164\x69\x6e\x67\163\46\x74\141\142\x3d\x63\157\156\146\x69\147\x26\141\143\x74\151\x6f\x6e\75\165\x70\x64\141\164\x65\x26\141\x70\x70\75" . rawurlencode($wc));
        V5:
        qq:
    }
    public function save_grant_settings($post, $sg)
    {
        global $Qc;
        $sg["\155\157\x5f\x6f\141\165\x74\150\x5f\x72\x65\163\160\x6f\x6e\163\x65\137\x74\x79\160\145"] = isset($post["\155\x6f\x5f\157\141\165\x74\150\x5f\x72\145\x73\160\x6f\156\163\145\x5f\164\171\160\145"]) ? sanitize_text_field(wp_unslash($post["\155\x6f\x5f\x6f\141\x75\164\150\137\x72\145\x73\160\157\156\163\145\x5f\x74\171\x70\145"])) : '';
        $sg["\152\x77\164\x5f\x73\x75\160\x70\157\162\x74"] = isset($post["\152\x77\x74\x5f\163\165\x70\x70\157\x72\x74"]) ? 1 : 0;
        $sg["\x72\x73\x61\x5f\x63\145\x72\164\137\x74\x79\160\x65"] = isset($post["\x72\163\141\x5f\143\145\x72\x74\137\164\x79\x70\x65"]) ? stripslashes($post["\x72\x73\141\x5f\143\x65\x72\x74\137\x74\x79\160\145"]) : "\112\127\x4b\123";
        $sg["\152\x77\x74\137\x61\154\147\157"] = isset($post["\x6a\167\x74\137\x61\154\147\x6f"]) ? stripslashes($post["\x6a\167\x74\x5f\141\x6c\147\157"]) : "\110\x53\101";
        if ("\122\123\101" === $sg["\152\x77\164\137\141\154\147\157"] && "\x4a\127\x4b\123" === $sg["\162\163\141\137\x63\145\162\x74\137\164\x79\160\145"]) {
            goto b8;
        }
        if ("\x52\x53\x41" === $sg["\x6a\x77\164\x5f\x61\154\x67\157"] && "\x58\65\60\71" === $sg["\x72\163\x61\137\143\x65\x72\164\137\164\x79\x70\145"]) {
            goto Eo;
        }
        if (!(isset($sg["\x78\x35\x30\x39\137\x63\x65\162\164"]) || isset($sg["\x6a\167\153\x73\x75\x72\154"]))) {
            goto PN;
        }
        unset($sg["\170\65\x30\x39\x5f\143\x65\162\x74"]);
        unset($sg["\152\x77\x6b\163\165\x72\154"]);
        PN:
        goto A_;
        Eo:
        $sg["\x78\65\x30\x39\x5f\x63\145\162\164"] = isset($post["\155\157\x5f\157\141\x75\x74\x68\137\x78\x35\x30\71\137\143\145\x72\x74"]) ? stripslashes($post["\155\157\x5f\x6f\x61\x75\x74\x68\x5f\x78\x35\x30\71\137\143\x65\162\164"]) : '';
        unset($sg["\152\167\153\x73\x75\x72\154"]);
        A_:
        goto L8;
        b8:
        $sg["\152\167\x6b\x73\x75\162\154"] = isset($post["\155\x6f\137\157\141\x75\x74\150\x5f\x6a\x77\x6b\x73\x75\x72\x6c"]) ? trim(stripslashes($post["\x6d\157\x5f\x6f\x61\x75\164\x68\x5f\x6a\167\x6b\163\165\x72\x6c"])) : '';
        unset($sg["\170\x35\x30\71\137\143\145\x72\x74"]);
        L8:
        return $sg;
    }
    public function change_attribute_mapping($post, $sg)
    {
        $sg = parent::change_attribute_mapping($post, $sg);
        $ZM = array();
        $pD = 0;
        foreach ($post as $Rf => $Vs) {
            if (!(strpos($Rf, "\x6d\157\x5f\157\141\x75\164\x68\137\x63\x6c\x69\x65\x6e\x74\137\x63\x75\x73\x74\x6f\x6d\137\141\x74\x74\x72\x69\142\165\x74\x65\x5f\x6b\x65\171") !== false && !empty($post[$Rf]))) {
                goto Sn;
            }
            $TU = strrpos($Rf, "\137", -1);
            $pD = substr($Rf, $TU + 1);
            $he = "\155\157\x5f\x6f\x61\165\164\150\x5f\143\154\151\145\156\x74\x5f\143\x75\163\164\157\x6d\137\141\x74\164\162\151\142\165\164\x65\137\166\141\154\165\x65\x5f" . $pD;
            if (!($post[$he] == '')) {
                goto zW;
            }
            goto aE;
            zW:
            $ZM[$Vs] = sanitize_text_field(wp_unslash($post[$he]));
            Sn:
            aE:
        }
        tk:
        $sg["\143\165\163\164\x6f\155\x5f\141\164\x74\x72\x73\137\x6d\x61\x70\160\x69\156\147"] = $ZM;
        return $sg;
    }
    public function save_role_mapping()
    {
        global $Qc;
        $vV = $Qc->get_plugin_config()->get_current_config();
        $br = "\x64\x69\163\141\x62\154\145\x64";
        $br = $Qc->mo_oauth_aemoutcrahsaphtn();
        if (!($br == "\x64\x69\163\x61\142\154\x65\x64")) {
            goto UB7;
        }
        if (!(isset($_POST["\x6d\157\x5f\157\x61\165\x74\x68\x5f\143\x6c\x69\x65\x6e\x74\137\163\141\166\x65\x5f\x72\157\154\145\x5f\x6d\141\160\x70\151\156\x67\x5f\x6e\x6f\156\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\157\141\165\164\x68\137\143\154\151\x65\x6e\x74\x5f\x73\141\x76\145\x5f\x72\x6f\154\145\137\155\x61\x70\x70\x69\156\147\x5f\156\157\x6e\143\145"])), "\155\157\x5f\157\x61\x75\x74\150\x5f\x63\x6c\151\145\156\164\x5f\x73\x61\166\145\x5f\162\157\x6c\x65\x5f\x6d\x61\160\x70\x69\156\x67") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\137\x6f\x61\x75\x74\150\137\x63\x6c\151\145\x6e\x74\137\163\141\166\145\137\162\157\x6c\145\x5f\155\141\160\160\x69\156\x67" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto K75;
        }
        if (!current_user_can("\141\144\x6d\x69\156\x69\x73\164\x72\141\164\157\x72")) {
            goto uVP;
        }
        $ua = sanitize_text_field(wp_unslash(isset($_POST[\MoOAuthConstants::POST_APP_NAME]) ? $_POST[\MoOAuthConstants::POST_APP_NAME] : ''));
        $ec = $Qc->get_app_by_name($ua);
        $Eu = $ec->get_app_config('', false);
        $blog_id = !empty($_GET["\142\x6c\157\x67\x5f\x69\x64"]) && isset($_GET["\142\x6c\x6f\x67\x5f\151\x64"]) ? $_GET["\142\154\157\147\x5f\x69\144"] : 1;
        if (!empty($Eu["\155\157\137\x73\165\x62\x73\151\x74\145\137\162\157\x6c\145\x5f\155\141\160\x70\151\x6e\147"])) {
            goto Yp;
        }
        $Eu["\x6d\157\x5f\x73\x75\x62\x73\151\164\x65\x5f\162\x6f\x6c\x65\137\x6d\x61\160\x70\x69\x6e\x67"] = array();
        Yp:
        $Eu["\162\157\154\x65\x5f\x6d\x61\x70\160\151\156\147\x5f\x74\x79\x70\145"] = isset($_POST["\x72\157\154\x65\137\x6d\x61\160\x70\x69\x6e\x67\x5f\164\171\160\145"]) ? sanitize_text_field($_POST["\x72\157\154\145\137\x6d\141\x70\x70\151\x6e\147\137\164\171\160\x65"]) : 1;
        if ($Eu["\x72\157\154\x65\x5f\155\x61\x70\x70\151\x6e\x67\137\164\x79\x70\145"] == 1) {
            goto P9V;
        }
        $Eu["\x6d\x6f\x5f\163\x75\142\163\x69\164\145\x5f\162\157\x6c\145\137\155\x61\x70\160\151\156\147"][$blog_id]["\153\x65\145\160\137\x65\170\x69\163\x74\x69\156\x67\x5f\x75\163\x65\x72\x5f\x72\157\x6c\x65\x73"] = isset($_POST["\x6b\145\145\x70\x5f\145\170\x69\163\x74\x69\156\147\137\165\x73\145\162\137\162\x6f\154\x65\163"]) ? sanitize_text_field(wp_unslash($_POST["\x6b\x65\145\x70\137\x65\x78\x69\163\x74\x69\156\147\x5f\x75\163\145\162\x5f\x72\x6f\154\x65\163"])) : 0;
        $Eu["\x6d\157\x5f\x73\x75\x62\x73\x69\164\x65\x5f\x72\x6f\x6c\x65\x5f\x6d\141\x70\x70\x69\156\x67"][$blog_id]["\162\x65\163\x74\162\x69\x63\x74\x5f\154\x6f\147\x69\156\x5f\x66\x6f\162\x5f\x6d\x61\160\x70\145\144\137\162\x6f\x6c\145\163"] = isset($_POST["\162\x65\163\x74\x72\151\x63\164\137\x6c\157\147\151\x6e\x5f\146\157\162\137\155\x61\160\x70\x65\144\x5f\x72\x6f\x6c\x65\163"]) ? sanitize_text_field(wp_unslash($_POST["\x72\x65\x73\x74\x72\151\x63\x74\137\154\x6f\147\x69\156\x5f\x66\x6f\x72\137\155\x61\160\x70\x65\x64\x5f\162\157\x6c\145\x73"])) : 0;
        $Eu["\155\x6f\x5f\163\165\x62\163\151\164\145\x5f\x72\157\154\145\x5f\155\x61\160\x70\151\156\147"][$blog_id]["\x64\x6f\137\x6e\x6f\x74\137\162\145\155\x6f\166\x65\x5f\x65\x78\x69\x73\x74\x69\156\147\137\165\163\145\x72"] = isset($_POST["\144\x6f\137\x6e\157\164\x5f\x72\145\x6d\157\x76\x65\137\145\170\151\163\164\x69\x6e\x67\137\165\163\145\x72"]) ? sanitize_text_field(wp_unslash($_POST["\144\157\x5f\x6e\x6f\x74\137\x72\x65\155\157\x76\145\137\145\170\x69\x73\164\x69\156\147\137\165\163\145\162"])) : 0;
        $Eu["\155\x6f\137\163\x75\x62\163\151\164\x65\137\x72\x6f\154\145\137\x6d\141\x70\x70\151\x6e\x67"][$blog_id]["\145\170\164\162\x61\x63\164\x5f\145\155\x61\151\x6c\x5f\144\x6f\x6d\x61\151\x6e\137\146\157\x72\137\162\157\154\145\155\x61\x70\x70\x69\156\147"] = isset($_POST["\145\x78\x74\x72\141\x63\164\x5f\x65\x6d\x61\x69\x6c\x5f\144\x6f\x6d\141\151\x6e\137\x66\x6f\162\x5f\x72\x6f\154\x65\155\x61\x70\x70\151\156\x67"]) ? sanitize_text_field(wp_unslash($_POST["\145\x78\164\x72\141\x63\x74\137\x65\155\141\x69\154\137\144\157\155\x61\151\x6e\137\146\157\x72\137\x72\x6f\x6c\145\x6d\141\160\x70\x69\x6e\x67"])) : 0;
        $Eu["\155\x6f\x5f\163\x75\x62\163\151\x74\x65\x5f\x72\157\154\145\x5f\x6d\x61\x70\160\x69\156\147"][$blog_id]["\x5f\155\141\x70\x70\151\x6e\x67\137\x76\x61\x6c\x75\145\x5f\x64\x65\146\x61\x75\154\164"] = isset($_POST["\x6d\x61\160\x70\x69\156\147\137\x76\x61\154\165\145\x5f\x64\x65\x66\141\165\154\164"]) ? $_POST["\x6d\x61\160\160\151\x6e\147\137\x76\141\x6c\x75\145\137\x64\145\x66\141\165\x6c\x74"] : 0;
        $Eu["\x6d\157\x5f\163\x75\142\163\x69\x74\x65\x5f\162\x6f\x6c\x65\137\155\x61\160\x70\151\156\147"][$blog_id]["\147\x72\157\x75\160\x6e\141\x6d\145\x5f\x61\x74\x74\x72\151\142\x75\164\145"] = isset($_POST["\155\141\160\160\151\x6e\147\x5f\x67\x72\157\165\160\x6e\x61\x6d\145\x5f\141\x74\164\x72\151\x62\165\164\145"]) ? trim(stripslashes($_POST["\x6d\141\160\x70\x69\156\147\137\147\162\157\165\160\x6e\141\x6d\x65\x5f\141\x74\164\162\x69\142\165\164\145"])) : '';
        $rm = 100;
        $Qu = 0;
        $d7 = [];
        if (!isset($_POST["\155\x61\160\x70\151\156\147\137\x6b\145\x79\137"])) {
            goto J1N;
        }
        $d7 = array_map("\163\141\x6e\x69\164\151\172\145\x5f\x74\x65\170\x74\x5f\x66\151\145\154\144", wp_unslash($_POST["\x6d\141\x70\160\x69\x6e\147\x5f\153\145\x79\x5f"]));
        J1N:
        $wF = count($d7);
        $nO = 1;
        $IF = 1;
        CW2:
        if (!($IF <= $wF)) {
            goto Y8i;
        }
        if (isset($_POST["\x6d\x61\x70\x70\x69\156\x67\137\153\145\171\137"][$nO])) {
            goto KXC;
        }
        i6f:
        if (!($nO < 100)) {
            goto Ryl;
        }
        if (!isset($_POST["\x6d\141\160\160\x69\x6e\147\137\153\145\x79\x5f"][$nO])) {
            goto Hu8;
        }
        if (!('' === $_POST["\155\x61\160\160\151\156\x67\137\x6b\145\171\x5f"][$nO]["\166\x61\154\x75\145"])) {
            goto Iso;
        }
        $nO++;
        goto i6f;
        Iso:
        $Eu["\155\x6f\137\163\x75\x62\163\151\164\145\137\x72\157\x6c\x65\137\155\x61\x70\x70\x69\156\147"][$blog_id]["\x5f\x6d\x61\160\160\x69\x6e\147\x5f\x6b\145\171\137" . $IF] = sanitize_text_field(wp_unslash(isset($_POST["\155\x61\x70\160\151\156\x67\x5f\x6b\145\x79\137"][$nO]) ? $_POST["\x6d\141\x70\160\151\156\147\x5f\x6b\145\171\x5f"][$nO]["\166\x61\x6c\165\145"] : ''));
        $Eu["\155\157\x5f\x73\165\142\x73\151\164\145\137\162\157\154\145\x5f\x6d\141\160\x70\x69\156\x67"][$blog_id]["\x5f\x6d\141\x70\160\151\x6e\x67\137\x76\x61\154\165\145\x5f" . $IF] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\141\x70\x70\151\x6e\x67\x5f\153\x65\171\x5f"][$nO]) ? $_POST["\155\x61\x70\160\151\156\147\137\153\x65\171\137"][$nO]["\x72\x6f\x6c\145"] : ''));
        $Qu++;
        $nO++;
        goto Ryl;
        Hu8:
        $nO++;
        goto i6f;
        Ryl:
        goto HDh;
        KXC:
        if (!('' === $_POST["\x6d\141\160\160\x69\x6e\x67\x5f\153\145\x79\137"][$nO]["\166\x61\154\x75\x65"])) {
            goto ri_;
        }
        $nO++;
        goto ay1;
        ri_:
        $Eu["\x6d\157\137\163\165\142\x73\151\x74\145\137\x72\x6f\x6c\145\x5f\155\141\x70\x70\x69\x6e\x67"][$blog_id]["\137\x6d\x61\x70\x70\x69\156\147\x5f\x6b\145\171\x5f" . $IF] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\x61\x70\160\151\156\x67\137\153\145\171\137"][$nO]) ? $_POST["\x6d\141\160\160\151\156\147\137\x6b\145\x79\137"][$nO]["\166\x61\154\165\145"] : ''));
        $Eu["\155\157\x5f\163\165\142\x73\151\164\145\x5f\x72\x6f\x6c\145\137\155\x61\160\x70\151\x6e\x67"][$blog_id]["\x5f\155\141\160\x70\x69\x6e\x67\x5f\x76\x61\154\165\x65\x5f" . $IF] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\x61\160\160\151\156\x67\x5f\x6b\145\x79\x5f"][$nO]) ? $_POST["\x6d\141\160\x70\151\156\x67\137\153\x65\x79\x5f"][$nO]["\x72\x6f\154\x65"] : ''));
        $nO++;
        $Qu++;
        HDh:
        ay1:
        $IF++;
        goto CW2;
        Y8i:
        $Eu["\155\157\137\x73\165\142\163\151\x74\145\137\162\x6f\154\x65\137\155\x61\x70\160\151\x6e\x67"][$blog_id]["\x72\x6f\x6c\145\137\155\141\x70\160\x69\156\x67\137\x63\x6f\x75\156\164"] = $Qu;
        goto hXL;
        P9V:
        $Eu["\153\145\x65\160\x5f\145\170\151\163\x74\151\x6e\147\x5f\x75\163\x65\162\137\162\x6f\154\145\x73"] = isset($_POST["\153\145\145\x70\x5f\145\170\151\163\x74\151\x6e\147\x5f\x75\163\x65\x72\137\x72\157\154\145\x73"]) ? sanitize_text_field(wp_unslash($_POST["\153\145\x65\x70\137\x65\x78\151\x73\164\x69\x6e\x67\x5f\x75\163\x65\x72\x5f\x72\x6f\154\145\163"])) : 0;
        $Eu["\162\x65\x73\164\x72\151\143\x74\137\154\x6f\x67\151\x6e\x5f\146\157\162\x5f\155\x61\x70\x70\145\144\137\162\157\x6c\x65\x73"] = isset($_POST["\x72\x65\163\164\162\151\143\164\137\154\157\x67\151\156\x5f\x66\x6f\x72\x5f\155\141\160\x70\145\x64\x5f\162\157\154\x65\163"]) ? sanitize_text_field(wp_unslash($_POST["\162\x65\163\x74\162\x69\x63\164\x5f\154\x6f\147\x69\x6e\137\146\x6f\x72\x5f\155\x61\160\x70\145\x64\137\162\157\154\x65\x73"])) : 0;
        $Eu["\144\x6f\x5f\156\157\x74\137\162\145\x6d\157\x76\x65\137\x65\170\151\x73\x74\x69\156\147\x5f\x75\163\145\162"] = isset($_POST["\x64\157\x5f\156\157\164\137\x72\x65\x6d\157\x76\145\137\145\170\151\x73\164\151\x6e\147\x5f\x75\163\145\x72"]) ? sanitize_text_field(wp_unslash($_POST["\144\157\137\x6e\x6f\x74\137\x72\x65\155\157\x76\145\137\145\170\x69\163\x74\151\x6e\x67\x5f\x75\163\145\162"])) : 0;
        $Eu["\145\170\x74\162\x61\143\164\137\145\x6d\141\151\x6c\x5f\144\157\x6d\141\151\x6e\137\x66\x6f\162\x5f\x72\157\154\x65\x6d\141\160\x70\x69\x6e\x67"] = isset($_POST["\x65\x78\164\162\x61\143\x74\137\x65\x6d\141\x69\x6c\x5f\x64\157\155\x61\x69\156\x5f\146\x6f\x72\x5f\x72\157\x6c\x65\x6d\x61\x70\x70\x69\x6e\x67"]) ? sanitize_text_field(wp_unslash($_POST["\x65\170\164\x72\x61\x63\164\137\145\155\141\x69\154\137\144\x6f\x6d\141\x69\156\137\146\x6f\162\x5f\162\x6f\154\145\155\141\x70\x70\151\156\x67"])) : 0;
        $Eu["\x67\162\157\x75\x70\156\141\x6d\x65\x5f\141\164\x74\x72\151\142\165\x74\145"] = isset($_POST["\155\141\160\x70\151\156\147\x5f\x67\x72\157\x75\160\156\x61\155\145\137\141\x74\164\162\151\142\x75\164\x65"]) ? trim(stripslashes($_POST["\x6d\141\x70\160\151\156\147\137\x67\x72\x6f\165\x70\x6e\x61\x6d\145\x5f\x61\164\x74\162\151\x62\x75\164\x65"])) : '';
        $Eu["\x5f\x6d\x61\160\160\x69\x6e\x67\137\x76\x61\x6c\x75\x65\x5f\144\x65\146\141\x75\154\x74"] = isset($_POST["\x6d\x61\x70\160\x69\156\x67\x5f\x76\141\x6c\165\145\137\x64\x65\x66\x61\165\x6c\164"]) ? $_POST["\x6d\x61\x70\x70\x69\x6e\147\x5f\166\141\x6c\x75\x65\x5f\144\145\x66\x61\x75\x6c\x74"] : 0;
        $rm = 100;
        $Qu = 0;
        $d7 = [];
        if (!isset($_POST["\155\141\x70\x70\151\x6e\x67\x5f\153\x65\x79\x5f"])) {
            goto fy;
        }
        $d7 = array_map("\x73\141\156\x69\164\151\x7a\x65\x5f\x74\x65\x78\164\137\x66\x69\x65\154\144", wp_unslash($_POST["\x6d\141\x70\160\151\156\147\x5f\x6b\x65\171\x5f"]));
        fy:
        $wF = count($d7);
        $nO = 1;
        $IF = 1;
        iOK:
        if (!($IF <= $wF)) {
            goto LwT;
        }
        if (isset($_POST["\x6d\141\x70\160\x69\x6e\147\137\x6b\x65\171\x5f"][$nO])) {
            goto KKg;
        }
        kAh:
        if (!($nO < 100)) {
            goto Lnb;
        }
        if (!isset($_POST["\x6d\141\160\x70\x69\x6e\147\137\x6b\x65\x79\137"][$nO])) {
            goto ivL;
        }
        if (!('' === $_POST["\x6d\141\x70\160\x69\156\x67\137\153\x65\171\137"][$nO]["\166\x61\x6c\165\x65"])) {
            goto UJz;
        }
        $nO++;
        goto kAh;
        UJz:
        $Eu["\137\x6d\x61\160\x70\151\156\147\137\153\x65\x79\137" . $IF] = sanitize_text_field(wp_unslash(isset($_POST["\155\x61\160\160\x69\156\147\137\x6b\x65\171\137"][$nO]) ? $_POST["\155\141\160\x70\x69\x6e\147\x5f\153\x65\171\137"][$nO]["\x76\x61\154\x75\145"] : ''));
        $Eu["\x5f\x6d\x61\x70\x70\151\x6e\x67\x5f\166\141\154\x75\x65\x5f" . $IF] = sanitize_text_field(wp_unslash(isset($_POST["\155\141\x70\160\151\x6e\147\137\153\x65\171\137"][$nO]) ? $_POST["\155\141\160\x70\x69\x6e\x67\137\153\145\x79\137"][$nO]["\x72\157\x6c\145"] : ''));
        $Qu++;
        $nO++;
        goto Lnb;
        ivL:
        $nO++;
        goto kAh;
        Lnb:
        goto mOf;
        KKg:
        if (!('' === $_POST["\155\141\x70\x70\x69\156\147\x5f\153\x65\171\x5f"][$nO]["\x76\x61\x6c\x75\x65"])) {
            goto fWo;
        }
        $nO++;
        goto gSK;
        fWo:
        $Eu["\x5f\x6d\141\160\160\x69\156\147\x5f\153\145\x79\137" . $IF] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\x61\160\x70\x69\156\147\137\153\x65\x79\137"][$nO]) ? $_POST["\155\141\x70\x70\x69\x6e\147\x5f\153\x65\x79\x5f"][$nO]["\166\141\154\x75\145"] : ''));
        $Eu["\x5f\155\x61\160\160\151\x6e\147\x5f\166\141\x6c\x75\x65\137" . $IF] = sanitize_text_field(wp_unslash(isset($_POST["\x6d\x61\x70\160\151\x6e\147\x5f\153\x65\171\x5f"][$nO]) ? $_POST["\155\x61\160\x70\x69\x6e\147\137\x6b\x65\x79\x5f"][$nO]["\162\157\x6c\x65"] : ''));
        $nO++;
        $Qu++;
        mOf:
        gSK:
        $IF++;
        goto iOK;
        LwT:
        $Eu["\x72\x6f\154\x65\x5f\155\141\160\160\151\x6e\147\x5f\x63\x6f\165\x6e\164"] = $Qu;
        hXL:
        $Ui = $Qc->set_app_by_name($ua, $Eu);
        if (!$Ui) {
            goto mYB;
        }
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\x6f\x75\162\x20\163\x65\164\x74\151\156\x67\x73\40\x61\162\145\40\x73\141\x76\145\x64\x20\163\165\x63\x63\x65\x73\163\x66\x75\154\x6c\171\56");
        $Qc->mo_oauth_show_success_message();
        goto ANh;
        mYB:
        $Qc->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x54\150\145\162\x65\x20\167\x61\163\x20\x61\x6e\x20\145\x72\162\x6f\x72\x20\163\x61\x76\x69\x6e\147\x20\163\145\x74\x74\x69\156\x67\163\x2e");
        $Qc->mo_oauth_show_error_message();
        ANh:
        uVP:
        K75:
        UB7:
    }
}
