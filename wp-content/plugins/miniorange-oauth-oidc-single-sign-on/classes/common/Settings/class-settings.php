<?php


namespace MoOauthClient;

use MoOauthClient\Backup\BackupHandler;
use MoOauthClient\mc_utils;
use MoOauthClient\Customer;
use MoOauthClient\Config;
class Settings
{
    public $config;
    public $util;
    public function __construct()
    {
        global $Qc;
        $this->util = $Qc;
        add_action("\x61\x64\155\x69\156\137\x69\156\151\164", array($this, "\x6d\151\x6e\x69\x6f\x72\141\156\147\x65\x5f\x6f\x61\x75\x74\x68\137\163\x61\x76\145\137\163\x65\164\x74\x69\156\147\x73"));
        add_action("\x61\144\155\151\156\x5f\x69\156\x69\x74", array($this, "\x6d\x6f\x5f\x6f\141\165\x74\150\137\144\x65\x62\x75\147\137\x6c\x6f\147\x5f\141\152\x61\x78\x5f\150\157\157\153"));
        $this->config = $this->util->get_plugin_config();
    }
    function mo_oauth_debug_log_ajax_hook()
    {
        add_action("\x77\x70\137\x61\152\x61\x78\137\155\157\x5f\x6f\x61\x75\x74\150\x5f\144\145\x62\165\x67\137\x61\152\x61\170", array($this, "\x6d\x6f\137\x6f\141\x75\x74\x68\x5f\144\145\x62\x75\x67\137\154\157\147\137\141\x6a\x61\170"));
    }
    function mo_oauth_debug_log_ajax()
    {
        if (!isset($_POST["\x6d\157\x5f\157\x61\x75\164\x68\137\x6e\157\156\143\x65"]) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\157\137\x6f\141\165\164\x68\x5f\156\x6f\156\143\x65"])), "\x6d\157\x2d\x6f\x61\x75\164\x68\x2d\x44\145\142\165\147\x2d\154\157\147\x73\55\165\x6e\x69\161\x75\x65\55\x73\164\162\x69\x6e\x67\x2d\156\157\x6e\143\145")) {
            goto kr;
        }
        switch (sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\157\141\165\164\x68\137\157\160\x74\151\157\156"]))) {
            case "\155\157\x5f\157\141\165\164\x68\x5f\162\145\163\145\x74\137\144\145\142\x75\x67":
                $this->mo_oauth_reset_debug();
                goto vK;
        }
        c3:
        vK:
        goto xs;
        kr:
        wp_send_json("\145\162\162\157\x72");
        xs:
    }
    public function mo_oauth_reset_debug()
    {
        global $Qc;
        if (!current_user_can("\141\144\x6d\151\x6e\151\x73\x74\x72\141\x74\x6f\x72")) {
            goto HB;
        }
        if (isset($_POST["\x6d\157\x5f\157\x61\165\x74\150\137\157\160\164\x69\157\156"]) and sanitize_text_field(wp_unslash($_POST["\x6d\157\137\157\x61\x75\164\150\x5f\x6f\160\164\x69\x6f\156"])) == "\155\x6f\x5f\x6f\141\165\x74\x68\x5f\x72\x65\163\145\x74\x5f\144\145\x62\165\x67" && isset($_REQUEST["\x6d\x6f\137\x6f\141\165\x74\x68\x5f\x6e\x6f\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_REQUEST["\x6d\x6f\x5f\157\141\x75\164\150\x5f\x6e\x6f\x6e\143\145"])), "\x6d\157\55\x6f\x61\165\x74\x68\x2d\104\x65\x62\x75\147\x2d\x6c\157\x67\x73\55\165\156\151\x71\165\x65\55\163\164\x72\151\156\x67\55\x6e\157\x6e\x63\145")) {
            goto Jw;
        }
        echo "\145\x72\x72\157\x72";
        goto Ud;
        Jw:
        $Y6 = false;
        if (!isset($_POST["\x6d\x6f\137\157\141\x75\x74\x68\137\x6d\x6f\137\157\141\x75\164\150\137\144\145\x62\165\147\x5f\x63\x68\x65\143\153"])) {
            goto Br;
        }
        $Y6 = sanitize_text_field(wp_unslash($_POST["\155\x6f\x5f\157\x61\x75\164\x68\x5f\155\157\137\157\x61\165\164\x68\137\144\145\142\x75\147\137\143\x68\145\x63\153"]));
        Br:
        $Ro = current_time("\x74\x69\x6d\145\163\164\141\x6d\160");
        $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\x64\x65\142\x75\147\x5f\145\x6e\141\x62\154\x65", $Y6);
        if (!$Qc->mo_oauth_client_get_option("\155\x6f\137\x64\145\142\165\147\x5f\x65\x6e\141\x62\x6c\145")) {
            goto ot;
        }
        $Qc->mo_oauth_client_update_option("\155\157\137\x64\145\x62\165\147\x5f\x63\x68\145\143\x6b", 1);
        $Qc->mo_oauth_client_update_option("\155\157\x5f\x64\x65\142\165\x67\137\x74\x69\x6d\145", $Ro);
        ot:
        if (!$Qc->mo_oauth_client_get_option("\x6d\157\x5f\144\x65\x62\x75\x67\x5f\145\156\x61\142\154\145")) {
            goto gT;
        }
        $Qc->mo_oauth_client_update_option("\x6d\157\137\157\x61\165\164\150\137\x64\x65\x62\x75\x67", "\155\x6f\x5f\x6f\141\x75\164\x68\x5f\x64\x65\142\165\x67" . uniqid());
        $bF = $Qc->mo_oauth_client_get_option("\155\157\137\x6f\141\x75\164\x68\x5f\x64\145\x62\x75\x67");
        $yQ = dirname(__DIR__) . DIRECTORY_SEPARATOR . "\117\101\165\164\x68\110\x61\156\x64\154\x65\x72" . DIRECTORY_SEPARATOR . $bF . "\56\154\157\147";
        $uQ = fopen($yQ, "\x77");
        chmod($yQ, 0644);
        $Qc->mo_oauth_client_update_option("\x6d\x6f\137\x64\x65\142\165\147\137\x63\150\145\x63\153", 1);
        MO_Oauth_Debug::mo_oauth_log('');
        $Qc->mo_oauth_client_update_option("\155\x6f\137\x64\145\142\165\147\x5f\143\x68\145\143\153", 0);
        gT:
        $Dv = $Qc->mo_oauth_client_get_option("\x6d\x6f\137\144\x65\x62\x75\147\x5f\145\x6e\x61\142\x6c\x65");
        $om["\163\167\x69\164\x63\150\x5f\163\164\x61\x74\x75\x73"] = $Dv;
        wp_send_json($om);
        Ud:
        HB:
    }
    public function miniorange_oauth_save_settings()
    {
        global $Qc;
        $vV = $Qc->get_plugin_config()->get_current_config();
        $br = "\144\x69\x73\x61\142\x6c\x65\144";
        $br = $Qc->mo_oauth_aemoutcrahsaphtn();
        if (!(isset($_POST["\x63\150\141\156\x67\x65\x5f\x6d\151\x6e\x69\x6f\x72\x61\156\x67\145\137\x6e\x6f\156\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x63\x68\141\x6e\x67\x65\137\x6d\x69\x6e\151\157\x72\141\x6e\147\145\137\156\157\156\143\145"])), "\143\x68\141\156\147\x65\137\155\151\x6e\x69\157\x72\141\x6e\x67\145") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x63\x68\141\156\x67\x65\137\155\x69\x6e\151\x6f\x72\141\x6e\x67\145" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto BK;
        }
        if (!current_user_can("\x61\144\155\x69\x6e\x69\x73\164\162\x61\x74\x6f\x72")) {
            goto zs;
        }
        mo_oauth_deactivate();
        return;
        zs:
        BK:
        if (!(isset($_POST["\x6d\x6f\137\157\x61\165\x74\x68\137\x65\x6e\141\x62\x6c\145\137\144\x65\142\165\x67\137\x64\x6f\167\x6e\x6c\157\141\x64\x5f\156\157\x6e\x63\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\141\x75\x74\x68\x5f\x65\156\x61\x62\154\145\137\x64\145\x62\x75\x67\137\144\x6f\167\156\154\157\141\144\x5f\156\157\x6e\143\145"])), "\x6d\x6f\x5f\x6f\141\165\164\150\137\145\156\x61\142\x6c\145\x5f\x64\x65\x62\x75\x67\137\144\157\x77\156\x6c\x6f\x61\x64") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\157\137\x6f\141\x75\164\150\x5f\145\156\141\142\154\x65\x5f\144\145\x62\165\147\137\144\x6f\167\156\154\157\141\x64" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto k4;
        }
        if (!current_user_can("\141\144\x6d\x69\x6e\x69\x73\x74\162\141\164\x6f\x72")) {
            goto h1;
        }
        $Pe = plugin_dir_path(__FILE__) . "\57\56\x2e\57\117\x41\x75\x74\x68\110\x61\x6e\144\154\x65\162\x2f" . $Qc->mo_oauth_client_get_option("\x6d\x6f\137\157\x61\x75\x74\150\x5f\144\145\142\165\147") . "\x2e\154\x6f\147";
        if (is_file($Pe)) {
            goto i3;
        }
        echo "\64\60\64\x20\x46\151\x6c\x65\x20\x6e\x6f\x74\x20\x66\x6f\165\x6e\x64\41";
        exit;
        i3:
        $Ff = filesize($Pe);
        $Qb = basename($Pe);
        $IX = strtolower(pathinfo($Qb, PATHINFO_EXTENSION));
        $j9 = "\x61\160\x70\x6c\x69\x63\x61\164\151\157\x6e\57\146\157\162\143\x65\x2d\144\x6f\167\156\x6c\x6f\141\x64";
        if (!ob_get_contents()) {
            goto aX;
        }
        ob_clean();
        aX:
        header("\120\162\x61\x67\155\x61\x3a\x20\160\165\x62\x6c\151\143");
        header("\105\x78\160\x69\162\x65\x73\72\x20\60");
        header("\x43\141\143\x68\145\55\x43\157\156\164\x72\x6f\x6c\x3a\40\x6d\x75\x73\x74\55\162\x65\166\141\x6c\x69\144\x61\x74\145\x2c\40\160\x6f\x73\164\55\143\150\x65\143\153\x3d\60\x2c\40\x70\x72\145\55\143\150\145\143\x6b\75\x30");
        header("\x43\x61\x63\150\x65\55\x43\157\156\164\x72\x6f\154\72\x20\x70\165\142\x6c\x69\x63");
        header("\x43\x6f\x6e\164\145\x6e\164\x2d\104\145\163\143\x72\151\160\x74\x69\157\156\72\40\x46\x69\154\x65\40\x54\162\x61\156\x73\146\x65\162");
        header("\103\x6f\156\164\x65\x6e\164\x2d\x54\171\160\145\x3a\x20{$j9}");
        $jA = "\x43\x6f\156\164\x65\156\x74\x2d\104\151\x73\160\x6f\x73\x69\x74\x69\x6f\156\72\40\141\164\x74\141\x63\x68\155\145\156\x74\x3b\x20\146\151\154\x65\x6e\x61\x6d\145\75" . $Qb . "\x3b";
        header($jA);
        header("\103\157\156\x74\145\x6e\x74\55\124\x72\141\x6e\163\146\145\162\x2d\x45\x6e\x63\x6f\144\x69\156\x67\72\40\x62\x69\156\x61\x72\x79");
        header("\103\x6f\156\164\145\x6e\164\x2d\114\x65\156\147\164\x68\x3a\40" . $Ff);
        @readfile($Pe);
        exit;
        h1:
        k4:
        if (!(isset($_POST["\155\x6f\x5f\x6f\x61\x75\164\150\137\143\x6c\145\141\162\x5f\x6c\x6f\147\x5f\x6e\157\x6e\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\157\x5f\157\x61\165\x74\150\x5f\x63\x6c\145\141\x72\x5f\154\x6f\x67\x5f\156\x6f\156\x63\145"])), "\x6d\157\x5f\157\141\165\164\150\x5f\143\x6c\145\x61\162\x5f\x6c\x6f\147") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\x6f\137\157\x61\165\164\x68\137\x63\154\x65\141\162\x5f\x6c\x6f\x67" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto I2;
        }
        if (!current_user_can("\141\x64\x6d\x69\156\151\x73\164\162\x61\164\157\162")) {
            goto ZU;
        }
        $Pe = plugin_dir_path(__FILE__) . "\x2f\56\x2e\x2f\117\101\x75\164\150\x48\x61\156\144\x6c\x65\x72\x2f" . $Qc->mo_oauth_client_get_option("\155\157\137\157\x61\x75\164\150\137\144\145\x62\x75\x67") . "\56\x6c\x6f\147";
        if (is_file($Pe)) {
            goto zr;
        }
        echo "\x34\x30\x34\x20\x46\x69\x6c\x65\x20\x6e\x6f\164\x20\146\x6f\165\x6e\x64\41";
        exit;
        zr:
        file_put_contents($Pe, '');
        file_put_contents($Pe, "\x54\150\x69\x73\40\151\x73\40\164\150\145\x20\155\151\156\151\x4f\162\141\x6e\x67\x65\x20\x4f\x41\x75\164\x68\x20\x70\154\x75\x67\151\156\40\104\145\142\x75\x67\x20\x4c\157\x67\x20\146\x69\x6c\145");
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x44\x65\x62\x75\x67\x20\114\157\x67\163\40\143\154\145\x61\162\145\144\x20\163\165\x63\x63\x65\163\x73\146\165\x6c\154\171\x2e");
        $this->util->mo_oauth_show_success_message();
        ZU:
        I2:
        if (!(isset($_POST["\x6d\157\137\157\141\165\x74\x68\137\162\x65\147\151\x73\x74\x65\x72\x5f\143\x75\163\164\x6f\155\x65\162\x5f\156\x6f\156\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\157\x61\165\164\150\x5f\162\x65\147\x69\163\164\145\162\x5f\143\165\x73\x74\x6f\x6d\x65\x72\x5f\156\x6f\156\x63\145"])), "\155\157\x5f\157\141\x75\164\150\x5f\x72\x65\147\x69\x73\x74\145\162\x5f\x63\x75\x73\x74\157\155\x65\162") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\137\157\141\x75\164\150\x5f\162\x65\x67\151\x73\164\x65\x72\x5f\x63\165\x73\164\x6f\155\x65\x72" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto Ws;
        }
        if (!current_user_can("\x61\144\155\x69\156\x69\x73\164\x72\x61\x74\x6f\162")) {
            goto k6;
        }
        $Rd = '';
        $Cd = '';
        $Zu = '';
        $CH = '';
        $Zc = '';
        $qO = '';
        $t6 = '';
        if (!($this->util->mo_oauth_check_empty_or_null($_POST["\145\x6d\x61\151\x6c"]) || $this->util->mo_oauth_check_empty_or_null($_POST["\160\141\163\163\167\157\162\144"]) || $this->util->mo_oauth_check_empty_or_null($_POST["\143\x6f\x6e\146\151\x72\155\x50\x61\x73\163\167\157\x72\x64"]))) {
            goto jx;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x41\x6c\x6c\40\164\150\x65\x20\146\151\145\x6c\x64\x73\40\x61\162\145\x20\x72\x65\x71\165\x69\x72\x65\144\56\40\x50\x6c\x65\141\163\145\x20\145\x6e\164\145\162\40\166\141\154\x69\144\40\x65\x6e\x74\x72\x69\x65\x73\x2e");
        $this->util->mo_oauth_show_error_message();
        return;
        jx:
        if (strlen($_POST["\x70\141\163\x73\x77\157\x72\x64"]) < 8 || strlen($_POST["\143\157\156\x66\x69\162\155\x50\141\163\163\167\157\162\144"]) < 8) {
            goto ul;
        }
        $Rd = isset($_POST["\145\x6d\141\151\154"]) ? sanitize_email(wp_unslash($_POST["\145\x6d\141\151\x6c"])) : '';
        $Cd = isset($_POST["\160\x68\x6f\x6e\145"]) ? sanitize_text_field(wp_unslash($_POST["\x70\150\157\156\x65"])) : '';
        $Zu = isset($_POST["\x70\x61\163\163\x77\x6f\162\144"]) ? stripslashes($_POST["\160\x61\x73\163\x77\157\x72\x64"]) : '';
        $CH = isset($_POST["\x66\x6e\141\155\145"]) ? sanitize_text_field(wp_unslash($_POST["\146\156\x61\x6d\145"])) : '';
        $Zc = isset($_POST["\x6c\156\x61\155\x65"]) ? sanitize_text_field(wp_unslash($_POST["\154\156\141\155\145"])) : '';
        $qO = isset($_POST["\x63\x6f\155\160\x61\x6e\x79"]) ? sanitize_text_field(wp_unslash($_POST["\x63\157\155\160\x61\x6e\x79"])) : '';
        $t6 = isset($_POST["\143\157\156\x66\x69\x72\x6d\120\x61\x73\163\x77\x6f\x72\x64"]) ? stripslashes($_POST["\143\x6f\156\x66\x69\162\155\x50\141\x73\163\x77\x6f\x72\x64"]) : '';
        goto GU;
        ul:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x43\150\x6f\157\163\145\x20\141\40\160\141\x73\x73\x77\x6f\162\x64\x20\167\x69\x74\x68\x20\x6d\x69\x6e\151\x6d\165\155\x20\154\145\x6e\x67\164\x68\x20\70\56");
        $this->util->mo_oauth_show_error_message();
        return;
        GU:
        $this->util->mo_oauth_client_update_option("\x6d\157\x5f\x6f\141\165\x74\x68\137\141\144\155\x69\x6e\x5f\x65\x6d\141\151\x6c", $Rd);
        $this->util->mo_oauth_client_update_option("\155\157\137\157\141\x75\x74\150\x5f\x61\144\x6d\x69\x6e\x5f\160\x68\157\x6e\145", $Cd);
        $this->util->mo_oauth_client_update_option("\155\x6f\x5f\157\141\165\x74\150\137\141\x64\155\151\x6e\137\146\x6e\141\155\x65", $CH);
        $this->util->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\x61\x75\164\150\137\x61\144\155\x69\x6e\x5f\x6c\156\141\155\x65", $Zc);
        $this->util->mo_oauth_client_update_option("\155\157\x5f\157\141\x75\164\x68\x5f\141\144\155\x69\156\137\143\x6f\x6d\x70\141\x6e\x79", $qO);
        if (!($this->util->mo_oauth_is_curl_installed() === 0)) {
            goto jH;
        }
        return $this->util->mo_oauth_show_curl_error();
        jH:
        if (strcmp($Zu, $t6) === 0) {
            goto Ta;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\x61\x73\163\x77\x6f\162\x64\x73\x20\144\x6f\x20\x6e\157\164\x20\155\141\x74\143\150\x2e");
        $this->util->mo_oauth_client_delete_option("\x76\145\x72\x69\x66\x79\x5f\143\165\x73\x74\x6f\x6d\145\x72");
        $this->util->mo_oauth_show_error_message();
        goto Sh;
        Ta:
        $Bd = new Customer();
        $Rd = $this->util->mo_oauth_client_get_option("\x6d\x6f\137\157\141\165\x74\x68\x5f\x61\x64\x6d\x69\156\137\x65\155\141\x69\154");
        $HM = json_decode($Bd->check_customer($Zu), true);
        if (strcasecmp($HM["\x73\164\141\x74\x75\x73"], "\x43\125\x53\124\117\115\105\x52\x5f\x4e\x4f\x54\x5f\x46\x4f\125\x4e\x44") === 0) {
            goto Mb;
        }
        $this->mo_oauth_get_current_customer($Zu);
        goto WM;
        Mb:
        $this->create_customer($Zu);
        WM:
        Sh:
        k6:
        Ws:
        if (!(isset($_POST["\155\x6f\137\x6f\x61\x75\164\x68\137\x76\x65\x72\151\x66\171\x5f\143\165\x73\x74\x6f\x6d\x65\162\x5f\x6e\x6f\156\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\155\x6f\137\157\x61\165\x74\150\137\166\145\162\151\x66\x79\137\x63\165\x73\164\x6f\155\145\x72\137\x6e\x6f\156\x63\x65"])), "\x6d\157\x5f\x6f\x61\165\x74\150\x5f\x76\x65\x72\x69\146\x79\x5f\143\x75\163\164\157\x6d\145\x72") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\x6f\137\x6f\x61\165\x74\150\137\166\x65\x72\151\x66\x79\137\x63\x75\163\x74\157\155\145\162" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto xf;
        }
        if (!($this->util->mo_oauth_is_curl_installed() === 0)) {
            goto S1;
        }
        return $this->util->mo_oauth_show_curl_error();
        S1:
        if (!current_user_can("\141\x64\x6d\x69\x6e\x69\x73\x74\x72\x61\x74\157\x72")) {
            goto om;
        }
        $Rd = isset($_POST["\145\155\x61\x69\x6c"]) ? sanitize_email(wp_unslash($_POST["\145\x6d\x61\x69\x6c"])) : '';
        $Zu = isset($_POST["\160\141\163\x73\167\x6f\x72\x64"]) ? stripslashes($_POST["\x70\141\x73\163\167\157\162\x64"]) : '';
        if (!($this->util->mo_oauth_check_empty_or_null($Rd) || $this->util->mo_oauth_check_empty_or_null($Zu))) {
            goto CD;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x41\x6c\154\x20\164\x68\x65\40\x66\x69\145\x6c\x64\x73\x20\x61\162\x65\x20\x72\145\x71\x75\x69\162\145\144\x2e\40\x50\154\145\x61\163\145\x20\145\156\164\x65\x72\40\166\x61\x6c\151\x64\x20\x65\x6e\x74\162\x69\x65\x73\x2e");
        $this->util->mo_oauth_show_error_message();
        return;
        CD:
        $this->util->mo_oauth_client_update_option("\155\157\x5f\157\141\165\x74\150\137\141\x64\x6d\x69\x6e\x5f\145\155\x61\151\x6c", $Rd);
        $Bd = new Customer();
        $HM = $Bd->get_customer_key($Zu);
        $S9 = json_decode($HM, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            goto vC;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\111\x6e\x76\141\x6c\151\x64\40\x75\x73\145\x72\x6e\141\155\x65\40\157\x72\x20\x70\x61\163\163\167\157\x72\x64\x2e\x20\x50\154\x65\141\x73\x65\40\164\x72\171\40\141\x67\141\151\156\x2e");
        $this->util->mo_oauth_show_error_message();
        goto fc;
        vC:
        $this->util->mo_oauth_client_update_option("\155\157\x5f\x6f\141\165\164\150\137\x61\x64\155\x69\x6e\x5f\143\x75\163\x74\x6f\x6d\x65\162\x5f\153\145\x79", $S9["\151\x64"]);
        $this->util->mo_oauth_client_update_option("\x6d\x6f\137\157\141\x75\164\150\x5f\141\144\155\151\156\137\141\160\x69\x5f\153\x65\171", $S9["\x61\160\151\113\145\x79"]);
        $this->util->mo_oauth_client_update_option("\143\x75\x73\x74\x6f\155\x65\162\x5f\164\157\153\145\156", $S9["\164\x6f\x6b\x65\x6e"]);
        if (!isset($xh["\x70\150\x6f\156\x65"])) {
            goto NN;
        }
        $this->util->mo_oauth_client_update_option("\x6d\157\137\x6f\141\165\164\x68\x5f\141\144\155\x69\156\137\x70\150\x6f\156\x65", $S9["\160\150\x6f\x6e\x65"]);
        NN:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\103\165\163\x74\x6f\155\x65\162\x20\162\145\x74\162\x69\x65\x76\x65\x64\40\163\x75\143\x63\x65\x73\x73\146\x75\154\x6c\171");
        $this->util->mo_oauth_client_delete_option("\166\145\x72\x69\x66\171\x5f\x63\x75\x73\x74\x6f\x6d\145\x72");
        $this->util->mo_oauth_show_success_message();
        fc:
        om:
        xf:
        if (!(isset($_POST["\x6d\x6f\137\x6f\141\x75\164\x68\137\x63\150\141\156\x67\x65\x5f\145\155\141\151\x6c\x5f\156\157\x6e\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\137\x6f\141\x75\164\150\137\x63\150\141\156\x67\145\137\145\x6d\x61\151\x6c\137\x6e\x6f\x6e\x63\x65"])), "\155\x6f\x5f\157\x61\x75\164\150\x5f\143\150\x61\x6e\x67\x65\x5f\x65\x6d\x61\x69\x6c") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\157\137\157\141\165\164\150\x5f\143\x68\x61\x6e\x67\145\x5f\145\155\x61\x69\154" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto k7;
        }
        if (!current_user_can("\x61\144\155\151\156\151\x73\x74\x72\141\164\157\162")) {
            goto KH;
        }
        $this->util->mo_oauth_client_update_option("\166\x65\x72\x69\146\171\137\143\x75\163\164\x6f\155\x65\162", '');
        $this->util->mo_oauth_client_update_option("\x6d\x6f\x5f\157\x61\x75\164\150\137\162\x65\147\151\163\164\162\x61\x74\151\x6f\156\x5f\x73\164\x61\164\165\x73", '');
        $this->util->mo_oauth_client_update_option("\156\145\167\137\162\x65\x67\x69\x73\x74\x72\141\x74\x69\x6f\x6e", "\164\x72\x75\145");
        KH:
        k7:
        if (!(isset($_POST["\x6d\157\x5f\x6f\141\165\x74\150\x5f\x63\157\x6e\164\x61\x63\164\137\165\163\x5f\x71\x75\145\162\171\137\157\x70\164\151\157\x6e\x5f\x6e\157\x6e\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\157\141\x75\164\150\137\x63\x6f\x6e\x74\141\x63\x74\x5f\x75\163\137\161\165\145\x72\171\x5f\157\160\164\151\x6f\x6e\x5f\x6e\x6f\x6e\143\x65"])), "\x6d\157\137\x6f\x61\165\x74\150\137\143\157\156\164\141\143\164\137\x75\163\137\161\165\145\x72\171\137\157\x70\x74\x69\x6f\x6e") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\137\157\x61\x75\164\x68\x5f\x63\x6f\x6e\x74\x61\x63\164\x5f\x75\163\137\x71\x75\145\x72\171\x5f\x6f\x70\164\x69\x6f\156" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto Ra;
        }
        if (!($this->util->mo_oauth_is_curl_installed() === 0)) {
            goto dc;
        }
        return $this->util->mo_oauth_show_curl_error();
        dc:
        if (!current_user_can("\141\x64\155\151\156\x69\x73\164\162\141\x74\157\x72")) {
            goto Kx;
        }
        $Rd = isset($_POST["\x6d\x6f\137\x6f\x61\x75\164\x68\x5f\x63\157\x6e\x74\x61\x63\x74\137\165\x73\x5f\145\155\x61\151\154"]) ? sanitize_email(wp_unslash($_POST["\155\x6f\137\x6f\141\165\164\x68\x5f\x63\x6f\x6e\164\141\x63\x74\x5f\x75\x73\137\x65\155\141\x69\x6c"])) : '';
        $Cd = isset($_POST["\x6d\157\137\x6f\141\x75\164\150\x5f\x63\157\x6e\164\x61\x63\x74\137\165\x73\137\x70\x68\x6f\156\145"]) ? sanitize_text_field(wp_unslash($_POST["\155\157\x5f\157\x61\x75\164\x68\x5f\x63\157\x6e\164\141\x63\164\137\x75\x73\137\x70\150\157\x6e\x65"])) : '';
        $M8 = isset($_POST["\x6d\157\137\157\141\165\164\150\x5f\143\157\x6e\x74\141\x63\x74\137\165\x73\137\x71\x75\145\162\171"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\157\x61\165\x74\x68\x5f\143\x6f\x6e\164\141\x63\x74\x5f\x75\x73\x5f\161\165\145\x72\x79"])) : '';
        $oy = isset($_POST["\155\157\137\157\x61\165\164\150\x5f\x73\145\x6e\x64\137\x70\154\x75\x67\x69\x6e\x5f\x63\157\156\x66\151\x67"]);
        $Bd = new Customer();
        if ($this->util->mo_oauth_check_empty_or_null($Rd) || $this->util->mo_oauth_check_empty_or_null($M8)) {
            goto BF;
        }
        $Ml = $Bd->submit_contact_us($Rd, $Cd, $M8, $oy);
        if (false === $Ml) {
            goto pU;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x54\x68\x61\156\153\x73\40\x66\157\x72\40\x67\145\x74\164\151\x6e\147\40\x69\x6e\x20\x74\x6f\x75\143\x68\x21\x20\127\x65\40\x73\x68\141\154\x6c\40\147\145\x74\40\x62\141\143\x6b\x20\164\157\x20\171\x6f\x75\40\x73\150\x6f\x72\164\x6c\x79\56");
        $this->util->mo_oauth_show_success_message();
        goto yJ;
        pU:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\x6f\x75\x72\x20\161\165\145\162\171\x20\143\x6f\165\154\144\x20\x6e\x6f\x74\x20\x62\145\40\163\x75\142\x6d\151\x74\164\145\144\56\x20\x50\x6c\145\141\163\145\x20\164\x72\x79\x20\x61\x67\141\151\156\56");
        $this->util->mo_oauth_show_error_message();
        yJ:
        goto Iq;
        BF:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x50\154\x65\x61\163\x65\x20\x66\151\154\154\40\x75\x70\40\x45\x6d\141\151\154\40\141\156\144\40\x51\165\x65\162\x79\40\146\x69\145\154\144\163\40\x74\x6f\x20\x73\165\x62\x6d\x69\164\40\171\x6f\165\x72\x20\161\165\145\x72\x79\56");
        $this->util->mo_oauth_show_error_message();
        Iq:
        Kx:
        Ra:
        if (!(isset($_POST["\155\157\137\157\141\165\x74\150\x5f\x63\x6f\x6e\164\141\143\164\137\165\x73\137\x71\x75\x65\162\x79\137\x6f\160\164\x69\x6f\156\x5f\x75\160\147\x72\141\144\x65\137\x6e\157\156\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\x61\x75\x74\150\x5f\x63\x6f\x6e\164\141\x63\x74\x5f\165\163\x5f\x71\165\x65\162\171\137\157\160\x74\151\x6f\156\137\x75\x70\x67\x72\141\144\145\137\156\157\156\x63\145"])), "\155\157\x5f\x6f\141\165\x74\x68\137\x63\157\x6e\164\141\x63\x74\x5f\x75\x73\x5f\x71\165\x65\x72\x79\137\x6f\160\164\x69\157\x6e\137\165\160\x67\162\x61\144\145") && isset($_POST[\MoOAuthConstants::OPTION]) && "\155\157\x5f\157\x61\x75\164\x68\x5f\x63\x6f\x6e\164\x61\143\x74\x5f\165\x73\x5f\x71\x75\x65\x72\171\x5f\157\x70\164\x69\x6f\x6e\137\x75\x70\x67\162\141\x64\x65" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto kf;
        }
        if (!($this->util->mo_oauth_is_curl_installed() === 0)) {
            goto tI;
        }
        return $this->util->mo_oauth_show_curl_error();
        tI:
        if (!current_user_can("\x61\144\155\x69\156\x69\x73\x74\162\x61\164\x6f\x72")) {
            goto rc;
        }
        $Rd = isset($_POST["\x6d\x6f\137\x6f\x61\165\x74\150\137\143\x6f\x6e\x74\x61\x63\164\x5f\x75\x73\x5f\x65\x6d\141\151\154"]) ? sanitize_email(wp_unslash($_POST["\x6d\157\x5f\157\x61\x75\x74\150\137\143\x6f\x6e\164\x61\143\164\x5f\165\x73\x5f\145\x6d\141\x69\154"])) : '';
        $Tk = isset($_POST["\x6d\x6f\137\x6f\x61\165\164\150\137\x63\x75\162\162\x65\x6e\164\x5f\x76\145\162\163\151\x6f\156"]) ? sanitize_text_field(wp_unslash($_POST["\155\157\137\x6f\141\165\164\150\x5f\143\x75\x72\162\x65\156\x74\137\166\145\162\163\x69\x6f\156"])) : '';
        $XY = isset($_POST["\155\157\x5f\x6f\141\165\164\x68\x5f\x75\x70\147\x72\141\144\x69\156\x67\137\164\x6f\x5f\166\145\162\163\x69\x6f\x6e"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\x6f\137\x6f\141\x75\164\x68\137\165\x70\147\x72\x61\x64\x69\156\x67\137\x74\157\137\x76\145\x72\163\x69\157\x6e"])) : '';
        $HJ = isset($_POST["\155\x6f\x5f\146\145\141\164\165\x72\x65\x73\137\x72\145\x71\165\151\x72\145\144"]) ? sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\x66\145\141\164\165\x72\x65\x73\137\162\x65\x71\x75\151\x72\x65\x64"])) : '';
        $Bd = new Customer();
        if ($this->util->mo_oauth_check_empty_or_null($Rd)) {
            goto Wa;
        }
        $Ml = $Bd->submit_contact_us_upgrade($Rd, $Tk, $XY, $HJ);
        if (false === $Ml) {
            goto pV;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\124\150\x61\x6e\x6b\x73\x20\146\x6f\162\40\x67\x65\164\x74\x69\x6e\147\40\x69\156\x20\164\157\165\x63\150\x21\40\127\145\40\x73\x68\x61\154\154\40\x67\145\x74\40\x62\141\x63\x6b\40\x74\x6f\40\x79\x6f\165\40\163\150\157\162\164\154\x79\40\167\x69\164\150\40\x71\165\x6f\x74\x61\164\x69\x6f\x6e");
        $this->util->mo_oauth_show_success_message();
        goto bE;
        pV:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\131\157\165\162\x20\x71\165\145\162\171\40\143\157\x75\154\x64\x20\156\157\x74\40\x62\145\40\x73\165\x62\155\x69\164\164\x65\144\56\x20\x50\154\x65\x61\163\x65\40\164\x72\171\x20\141\x67\x61\151\x6e\56");
        $this->util->mo_oauth_show_error_message();
        bE:
        goto Q5;
        Wa:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\120\x6c\145\141\x73\x65\40\x66\x69\x6c\154\40\x75\160\40\105\155\x61\x69\154\x20\x66\x69\x65\x6c\x64\40\164\x6f\40\x73\165\142\x6d\x69\164\x20\171\x6f\165\162\x20\161\165\145\162\x79\56");
        $this->util->mo_oauth_show_error_message();
        Q5:
        rc:
        kf:
        if (!($br == "\x64\151\x73\141\x62\x6c\145\144")) {
            goto B_;
        }
        if (!(isset($_POST["\x6d\x6f\x5f\157\x61\165\164\150\x5f\x72\145\163\164\x6f\162\145\x5f\x62\x61\x63\x6b\x75\160\137\x6e\x6f\x6e\143\x65"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\157\x5f\x6f\x61\165\x74\150\137\162\145\163\x74\157\162\145\x5f\x62\x61\x63\153\165\160\x5f\x6e\x6f\156\143\x65"])), "\x6d\157\x5f\x6f\x61\165\164\150\137\x72\145\x73\164\157\162\x65\x5f\x62\141\x63\x6b\x75\160") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\157\x5f\x6f\141\x75\x74\x68\137\x72\x65\163\x74\x6f\162\145\x5f\142\141\x63\x6b\x75\160" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto Xo;
        }
        if (!current_user_can("\141\144\x6d\151\156\151\163\164\162\x61\164\x6f\162")) {
            goto Zn;
        }
        $mX = "\124\x68\x65\162\x65\40\167\x61\x73\x20\141\156\x20\x65\162\162\157\162\40\165\160\154\157\141\x64\151\156\x67\40\164\150\x65\x20\146\151\154\145";
        if (isset($_FILES["\x6d\x6f\x5f\x6f\x61\165\164\x68\x5f\x63\x6c\151\145\x6e\164\137\142\x61\x63\x6b\165\160"])) {
            goto Uz;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, $mX);
        $this->util->mo_oauth_show_error_message();
        return;
        Uz:
        if (!function_exists("\167\x70\x5f\x68\141\156\144\154\145\x5f\165\160\154\x6f\141\x64")) {
            require_once ABSPATH . "\167\160\x2d\141\144\155\151\156\x2f\x69\156\143\x6c\x75\144\x65\163\57\x66\151\154\x65\x2e\x70\x68\x70";
        }
        $Aj = $_FILES["\x6d\157\137\157\141\x75\164\x68\137\143\154\151\x65\x6e\164\137\142\x61\x63\153\165\x70"];
        if (!(!isset($Aj["\x65\162\162\x6f\162"]) || is_array($Aj["\145\162\x72\x6f\x72"]) || UPLOAD_ERR_OK !== $Aj["\x65\x72\x72\157\162"])) {
            goto ug;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, $mX . "\x3a\x20" . json_encode($Aj["\x65\x72\x72\157\x72"], JSON_UNESCAPED_SLASHES));
        $this->util->mo_oauth_show_error_message();
        return;
        ug:
        $d4 = new \finfo(FILEINFO_MIME_TYPE);
        $PR = array_search($d4->file($Aj["\164\x6d\160\137\156\141\155\145"]), array("\x74\145\170\164" => "\164\145\x78\x74\57\160\x6c\x61\x69\x6e", "\x6a\x73\157\x6e" => "\141\x70\x70\x6c\151\x63\x61\x74\x69\157\x6e\57\x6a\x73\x6f\x6e"), true);
        $yz = explode("\56", $Aj["\x6e\141\x6d\145"]);
        $yz = $yz[count($yz) - 1];
        if (!(false === $PR || $yz !== "\152\x73\x6f\156")) {
            goto ai;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, $mX . "\x3a\x20\x49\156\166\141\x6c\151\144\x20\x46\151\x6c\145\x20\106\x6f\162\x6d\x61\164\56");
        $this->util->mo_oauth_show_error_message();
        return;
        ai:
        $Dk = file_get_contents($Aj["\x74\x6d\x70\x5f\x6e\141\155\x65"]);
        $vV = json_decode($Dk, true);
        if (!(json_last_error() !== JSON_ERROR_NONE)) {
            goto OZ;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, $mX . "\x3a\40\111\x6e\x76\x61\154\x69\x64\x20\x46\151\154\145\x20\106\157\162\x6d\x61\x74\56");
        $this->util->mo_oauth_show_error_message();
        return;
        OZ:
        $BC = BackupHandler::restore_settings($vV);
        if (!$BC) {
            goto Mu;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x53\x65\164\x74\151\156\x67\163\x20\x72\145\x73\164\157\162\145\144\40\163\x75\x63\143\145\x73\163\x66\165\x6c\154\x79\x2e");
        $this->util->mo_oauth_show_success_message();
        return;
        Mu:
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\124\x68\x65\162\145\x20\x77\141\x73\40\141\156\40\151\163\x73\165\145\x20\x77\150\151\154\x65\x20\162\x65\163\x74\157\x72\151\156\147\x20\164\150\145\40\x63\157\156\146\151\147\x75\x72\141\x74\x69\157\156\x2e");
        $this->util->mo_oauth_show_error_message();
        return;
        Zn:
        Xo:
        if (!(isset($_POST["\155\x6f\x5f\157\141\x75\164\150\x5f\x64\157\167\156\x6c\x6f\141\x64\137\x62\141\x63\x6b\x75\x70\137\x6e\x6f\156\143\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\x6f\141\x75\x74\x68\137\144\157\167\156\154\x6f\x61\144\137\x62\141\x63\x6b\x75\x70\137\x6e\x6f\156\143\x65"])), "\155\x6f\137\x6f\x61\x75\164\150\x5f\144\x6f\x77\x6e\x6c\157\141\x64\137\x62\141\143\153\165\160") && isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\x6f\137\157\x61\x75\x74\150\137\x64\157\x77\x6e\x6c\157\x61\x64\x5f\x62\141\x63\x6b\x75\x70" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION])))) {
            goto o0;
        }
        if (!current_user_can("\x61\144\x6d\x69\x6e\151\x73\164\162\141\x74\157\x72")) {
            goto nR;
        }
        $UR = BackupHandler::get_backup_json();
        header("\103\x6f\156\x74\x65\156\x74\55\x54\171\160\145\x3a\40\141\160\160\154\x69\x63\141\164\151\157\x6e\57\152\x73\157\156");
        header("\103\x6f\x6e\x74\145\156\x74\x2d\104\x69\163\x70\157\163\151\164\151\157\156\72\40\141\164\x74\x61\x63\x68\x6d\145\x6e\x74\73\x20\146\151\154\x65\x6e\x61\155\145\x3d\x22\160\154\x75\x67\151\x6e\x5f\x62\x61\x63\x6b\165\x70\x2e\x6a\163\157\x6e\42");
        header("\x43\x6f\156\x74\x65\x6e\164\55\114\x65\156\147\164\x68\72\40" . strlen($UR));
        header("\x43\157\156\x6e\145\143\164\x69\157\156\x3a\x20\143\154\157\163\x65");
        echo $UR;
        $bk = isset($_POST["\155\157\137\x64\x65\x61\143\x74\151\x76\141\x74\x65\x5f\x75\x72\x6c"]) ? sanitize_text_field(wp_unslash($_POST["\155\157\x5f\x64\x65\x61\143\x74\151\x76\x61\164\x65\x5f\165\162\x6c"])) : '';
        exit;
        nR:
        o0:
        B_:
        do_action("\144\157\x5f\155\141\x69\x6e\x5f\x73\x65\164\x74\151\156\147\x73\137\151\156\x74\145\162\156\141\x6c", $_POST);
    }
    public function mo_oauth_get_current_customer($Zu)
    {
        if (!current_user_can("\x61\x64\155\x69\x6e\151\x73\164\162\141\x74\x6f\x72")) {
            goto Kq;
        }
        $Bd = new Customer();
        $HM = $Bd->get_customer_key($Zu);
        $S9 = json_decode($HM, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            goto fI;
        }
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\x59\x6f\165\40\141\x6c\162\145\x61\x64\x79\40\150\x61\166\145\40\141\156\40\141\143\x63\157\x75\156\x74\40\167\151\x74\150\40\155\x69\156\x69\x4f\162\141\156\x67\145\56\40\x50\x6c\x65\141\163\145\x20\x65\156\164\x65\162\x20\141\x20\x76\x61\x6c\x69\x64\40\x70\141\163\163\167\157\162\x64\56");
        $this->util->mo_oauth_client_update_option("\x76\145\x72\151\146\171\x5f\x63\165\163\164\x6f\155\145\162", "\164\162\x75\145");
        $this->util->mo_oauth_show_error_message();
        goto Em;
        fI:
        $this->util->mo_oauth_client_update_option("\155\157\x5f\157\141\x75\164\150\137\x61\x64\155\151\x6e\x5f\x63\165\163\x74\x6f\x6d\x65\x72\x5f\x6b\145\x79", $S9["\151\x64"]);
        $this->util->mo_oauth_client_update_option("\155\x6f\x5f\157\141\x75\x74\150\x5f\x61\144\155\x69\x6e\x5f\x61\160\151\137\153\145\171", $S9["\141\x70\x69\113\145\x79"]);
        $this->util->mo_oauth_client_update_option("\143\x75\163\x74\x6f\155\x65\x72\x5f\x74\x6f\x6b\x65\156", $S9["\164\157\153\x65\156"]);
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\103\x75\x73\164\x6f\155\145\162\x20\162\145\164\x72\151\x65\x76\x65\x64\40\x73\x75\143\143\x65\x73\163\146\165\154\154\x79");
        $this->util->mo_oauth_client_delete_option("\x76\145\162\x69\x66\171\137\143\165\x73\164\x6f\x6d\145\x72");
        $this->util->mo_oauth_client_delete_option("\x6e\x65\167\x5f\x72\145\147\x69\163\x74\x72\141\164\151\x6f\156");
        $this->util->mo_oauth_show_success_message();
        Em:
        Kq:
    }
    public function create_customer($Zu)
    {
        if (!current_user_can("\141\144\x6d\151\156\x69\163\x74\x72\x61\x74\x6f\162")) {
            goto Fg;
        }
        global $Qc;
        $Bd = new Customer();
        $S9 = json_decode($Bd->create_customer($Zu), true);
        if (strcasecmp($S9["\163\x74\x61\x74\165\x73"], "\x43\125\x53\124\x4f\115\105\x52\x5f\x55\x53\105\x52\116\101\115\105\x5f\101\x4c\122\105\x41\104\131\137\x45\130\111\123\x54\x53") === 0) {
            goto LC;
        }
        if (strcasecmp($S9["\x73\164\141\x74\x75\x73"], "\123\125\103\103\105\123\x53") === 0) {
            goto FS;
        }
        goto TO;
        LC:
        $this->mo_oauth_get_current_customer($Zu);
        $this->util->mo_oauth_client_delete_option("\155\x6f\137\157\x61\x75\164\x68\x5f\x6e\145\167\x5f\143\x75\x73\164\x6f\155\145\162");
        goto TO;
        FS:
        $this->util->mo_oauth_client_update_option("\x6d\157\x5f\157\141\165\x74\150\x5f\x61\144\x6d\x69\x6e\x5f\143\165\x73\164\157\x6d\x65\x72\137\x6b\x65\x79", $S9["\x69\x64"]);
        $this->util->mo_oauth_client_update_option("\155\157\137\157\x61\x75\164\150\x5f\141\144\x6d\x69\156\137\x61\160\151\x5f\153\145\x79", $S9["\x61\x70\151\113\145\171"]);
        $this->util->mo_oauth_client_update_option("\x63\165\163\x74\x6f\x6d\x65\x72\137\x74\x6f\x6b\x65\156", $S9["\164\x6f\153\145\156"]);
        $this->util->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\122\x65\147\x69\x73\164\x65\x72\145\144\40\x73\165\143\143\145\x73\163\146\165\x6c\x6c\171\x2e");
        $this->util->mo_oauth_client_update_option("\x6d\157\137\157\141\165\x74\x68\x5f\x72\145\x67\x69\163\x74\162\141\164\x69\x6f\156\x5f\163\164\x61\164\x75\163", "\115\117\x5f\117\x41\125\x54\x48\137\122\105\107\x49\123\124\122\101\x54\x49\x4f\x4e\137\x43\x4f\115\x50\114\105\x54\x45");
        $this->util->mo_oauth_client_update_option("\x6d\157\137\157\x61\x75\164\150\137\x6e\x65\167\x5f\143\x75\x73\x74\157\x6d\x65\162", 1);
        $this->util->mo_oauth_client_delete_option("\166\x65\x72\151\146\x79\137\143\x75\163\x74\157\x6d\145\162");
        $this->util->mo_oauth_client_delete_option("\x6e\145\x77\x5f\x72\145\x67\151\163\164\x72\141\164\x69\x6f\156");
        $this->util->mo_oauth_show_success_message();
        TO:
        Fg:
    }
}
