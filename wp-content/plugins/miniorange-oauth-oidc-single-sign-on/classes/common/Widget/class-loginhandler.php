<?php


namespace MoOauthClient;

use MoOauthClient\Base\InstanceHelper;
use MoOauthClient\MO_Custom_OAuth1;
use MoOauthClient\OauthHandler;
use MoOauthClient\StorageManager;
use MoOauthClient\OAuthHandler\PremiumApplications\NeonCRM;
use MoOauthClient\OAuthHandler\PremiumApplications\iMIS;
class LoginHandler
{
    public $oauth_handler;
    public function __construct()
    {
        $this->oauth_handler = new OauthHandler();
        add_action("\151\156\x69\164", array($this, "\x6d\x6f\x5f\157\x61\165\164\x68\x5f\144\x65\143\x69\144\145\x5f\x66\x6c\x6f\167"));
        add_action("\x6d\x6f\137\157\141\165\x74\150\137\x63\154\x69\x65\x6e\164\137\164\x69\147\150\164\137\x6c\157\x67\x69\156\137\151\156\164\x65\162\x6e\141\x6c", array($this, "\x68\141\156\144\154\x65\137\x73\163\x6f"), 10, 4);
    }
    public function mo_oauth_decide_flow()
    {
        global $Qc;
        if (!(isset($_REQUEST[\MoOAuthConstants::OPTION]) && "\164\145\x73\x74\141\x74\164\162\x6d\x61\160\x70\151\x6e\147\x63\157\156\146\151\x67" === $_REQUEST[\MoOAuthConstants::OPTION])) {
            goto uk;
        }
        $Zw = isset($_REQUEST["\x61\160\x70"]) ? sanitize_text_field(wp_unslash($_REQUEST["\141\x70\x70"])) : '';
        wp_safe_redirect(site_url() . "\x3f\x6f\x70\164\x69\x6f\156\x3d\x6f\x61\165\164\150\x72\145\x64\151\x72\145\x63\164\x26\x61\x70\x70\x5f\156\x61\x6d\x65\x3d" . rawurlencode($Zw) . "\46\164\145\163\164\x3d\164\x72\165\145");
        exit;
        uk:
        if (!(current_user_can("\141\144\x6d\x69\156\x69\163\x74\x72\141\x74\x6f\x72") && isset($_GET["\141\143\164\151\157\156"]) && $_GET["\141\x63\x74\151\x6f\x6e"] === "\141\143\164\x69\x76\141\x74\145" || isset($_GET["\x70\x6c\x75\147\x69\156"]) && $_GET["\160\x6c\x75\147\x69\x6e"] === "\x6c\x65\x61\162\156\x64\141\x73\150\x2d\x68\165\x62\57\x6c\x65\x61\162\156\x64\x61\x73\150\x2d\150\165\142\56\x70\150\160")) {
            goto ZA;
        }
        return;
        ZA:
        $this->mo_oauth_login_validate();
    }
    public function mo_oauth_login_validate()
    {
        global $Qc;
        $vV = $Qc->get_plugin_config()->get_current_config();
        $Ui = true;
        $Ui = $Qc->mo_oauth_aemoutcrahsaphtn() == "\x65\x6e\141\142\x6c\145\144" ? false : true;
        $ww = new StorageManager();
        if (!(isset($_REQUEST[\MoOAuthConstants::OPTION]) && !is_array($_REQUEST["\x6f\160\x74\x69\x6f\156"]) && strpos(sanitize_text_field(wp_unslash($_REQUEST[\MoOAuthConstants::OPTION])), "\x6f\x61\165\164\150\x72\145\144\x69\x72\x65\x63\x74") !== false)) {
            goto lR;
        }
        if ($Ui) {
            goto K9;
        }
        wp_safe_redirect(site_url() . "\57\167\160\55\141\144\155\151\x6e");
        exit;
        K9:
        if (isset($_REQUEST["\x6d\x6f\137\x6c\157\147\151\x6e\x5f\x70\x6f\160\165\x70"])) {
            goto ta;
        }
        if (!(isset($_REQUEST["\x72\x65\x73\157\x75\x72\x63\x65"]) && !empty($_REQUEST["\162\x65\163\x6f\x75\x72\143\145"]))) {
            goto Hi;
        }
        if (!empty($_REQUEST["\162\145\x73\157\x75\x72\x63\x65"])) {
            goto Wp;
        }
        $Qc->handle_error("\124\x68\145\40\x72\x65\163\160\x6f\x6e\x73\145\40\x66\162\x6f\155\x20\165\163\x65\x72\151\156\x66\x6f\40\167\141\163\x20\x65\155\160\x74\171\56");
        MO_Oauth_Debug::mo_oauth_log("\124\x68\145\40\162\x65\x73\x70\x6f\x6e\163\145\40\x66\x72\x6f\155\x20\x75\x73\x65\x72\x69\x6e\146\x6f\x20\x77\141\x73\40\x65\155\160\x74\x79\56");
        wp_die(wp_kses("\x54\x68\x65\40\x72\x65\x73\x70\157\156\163\145\x20\x66\x72\157\x6d\40\x75\x73\x65\162\151\156\x66\x6f\x20\x77\141\x73\40\145\155\160\x74\171\x2e", \mo_oauth_get_valid_html()));
        Wp:
        $ww = new StorageManager(isset($_REQUEST["\x72\x65\x73\x6f\165\x72\143\145"]) ? sanitize_text_field(wp_unslash(urldecode($_REQUEST["\162\x65\x73\x6f\x75\162\x63\x65"]))) : '');
        $Lc = $ww->get_value("\162\145\163\157\165\x72\143\x65");
        $mu = $ww->get_value("\x61\x70\160\156\141\x6d\145");
        $F7 = $ww->get_value("\x72\145\144\151\162\145\x63\164\x5f\165\162\x69");
        $HS = $ww->get_value("\x61\x63\x63\x65\163\x73\x5f\164\157\x6b\145\156");
        $Eu = $Qc->get_app_by_name($mu)->get_app_config();
        $VE = isset($_REQUEST["\164\145\163\164"]) && !empty($_REQUEST["\x74\145\x73\x74"]);
        if (!($VE && '' !== $VE)) {
            goto lJ;
        }
        $this->handle_group_test_conf($Lc, $Eu, $HS, false, $VE);
        exit;
        lJ:
        $ww->remove_key("\x72\145\163\x6f\165\162\x63\x65");
        $ww->add_replace_entry("\x70\x6f\x70\165\x70", "\x69\x67\x6e\157\x72\145");
        if (!has_filter("\x77\157\x6f\143\157\x6d\155\x65\162\x63\145\137\143\150\x65\143\153\x6f\165\x74\137\147\145\x74\137\166\141\154\x75\145")) {
            goto N5;
        }
        $Lc["\x61\x70\x70\156\x61\155\145"] = $mu;
        N5:
        do_action("\x6d\x6f\137\141\142\x72\137\x66\151\x6c\x74\145\x72\137\x6c\x6f\147\151\156", $Lc);
        $this->handle_sso($mu, $Eu, $Lc, $ww->get_state(), ["\141\143\143\x65\x73\163\137\x74\157\153\x65\x6e" => $HS]);
        Hi:
        if (isset($_REQUEST["\x61\x70\x70\x5f\156\x61\155\145"])) {
            goto x3;
        }
        $mX = "\120\x6c\x65\141\x73\145\x20\x63\150\x65\x63\x6b\x20\151\146\x20\x79\x6f\x75\x20\x61\162\145\x20\163\x65\156\x64\x69\156\x67\x20\x74\150\145\40\x27\x61\160\160\137\x6e\141\x6d\x65\x27\40\x70\141\162\x61\155\145\164\x65\x72";
        $Qc->handle_error($mX);
        MO_Oauth_Debug::mo_oauth_log($mX);
        wp_die(wp_kses($mX, \mo_oauth_get_valid_html()));
        exit;
        x3:
        $ua = isset($_REQUEST["\141\160\x70\137\x6e\141\155\145"]) && !empty($_REQUEST["\x61\160\x70\x5f\x6e\141\x6d\145"]) ? sanitize_text_field(wp_unslash($_REQUEST["\141\x70\160\137\156\x61\x6d\x65"])) : '';
        if (!($ua == '')) {
            goto vk;
        }
        $mX = "\x4e\157\x20\x73\165\x63\x68\40\x61\x70\x70\x20\146\x6f\x75\156\144\x20\143\x6f\156\x66\x69\x67\165\x72\145\144\x2e\40\x50\154\x65\141\163\x65\x20\x63\x68\145\x63\153\x20\151\x66\x20\171\x6f\x75\40\141\x72\145\x20\163\145\x6e\x64\x69\156\147\x20\x74\x68\145\x20\143\157\x72\x72\145\x63\164\x20\141\160\x70\x5f\x6e\x61\x6d\145";
        MO_Oauth_Debug::mo_oauth_log($mX);
        $Qc->handle_error($mX);
        wp_die(wp_kses($mX, \mo_oauth_get_valid_html()));
        exit;
        vk:
        $qM = $Qc->mo_oauth_client_get_option("\x6d\x6f\x5f\157\141\165\164\x68\137\x61\160\x70\x73\137\154\151\x73\164");
        if (is_array($qM) && isset($qM[$ua])) {
            goto hw;
        }
        $mX = "\116\157\x20\163\165\143\x68\x20\x61\160\x70\40\146\157\165\156\x64\40\143\x6f\156\146\x69\147\x75\x72\x65\144\56\40\x50\154\145\x61\163\x65\x20\143\x68\145\143\153\x20\151\x66\x20\x79\x6f\x75\40\x61\162\x65\x20\163\145\156\x64\151\x6e\x67\40\164\150\145\x20\143\x6f\162\x72\x65\x63\x74\40\x61\160\x70\x5f\x6e\141\155\145";
        MO_Oauth_Debug::mo_oauth_log($mX);
        $Qc->handle_error($mX);
        wp_die(wp_kses($mX, \mo_oauth_get_valid_html()));
        exit;
        hw:
        $F2 = "\57\x2f" . $_SERVER["\110\124\124\120\137\x48\x4f\x53\124"] . $_SERVER["\122\x45\x51\x55\105\x53\124\x5f\x55\122\111"];
        $F2 = strtok($F2, "\x3f");
        $Br = isset($_REQUEST["\x72\145\144\x69\x72\x65\x63\164\x5f\165\162\x6c"]) ? sanitize_text_field(wp_unslash(urldecode($_REQUEST["\x72\145\144\151\x72\145\143\x74\x5f\165\x72\x6c"]))) : $F2;
        $VE = isset($_REQUEST["\x74\145\163\164"]) ? sanitize_text_field(wp_unslash(urldecode($_REQUEST["\164\145\163\x74"]))) : false;
        $PK = isset($_REQUEST["\162\x65\x73\164\162\x69\143\x74\x72\x65\x64\151\x72\145\x63\164"]) ? sanitize_text_field(wp_unslash(urldecode($_REQUEST["\162\x65\163\164\x72\x69\x63\x74\162\145\144\151\162\145\x63\164"]))) : false;
        $ec = $Qc->get_app_by_name($ua);
        $S_ = $ec->get_app_config("\147\x72\141\x6e\x74\137\164\x79\160\145");
        if (!is_multisite()) {
            goto xa;
        }
        $blog_id = get_current_blog_id();
        $Za = $Qc->mo_oauth_client_get_option("\155\x6f\137\157\x61\165\x74\150\137\x63\63\126\151\x63\62\154\x30\132\130\x4e\172\x5a\x57\x78\154\131\63\122\x6c\x5a\x41");
        $EI = array();
        if (!isset($Za)) {
            goto Ip;
        }
        $EI = json_decode($Qc->mooauthdecrypt($Za), true);
        Ip:
        $gn = false;
        $a5 = $Qc->mo_oauth_client_get_option("\155\157\x5f\x6f\x61\165\164\150\137\x69\163\x4d\x75\x6c\x74\x69\x53\151\x74\145\x50\x6c\x75\x67\x69\156\x52\x65\x71\165\x65\x73\164\x65\x64");
        if (!(is_array($EI) && in_array($blog_id, $EI))) {
            goto MZ;
        }
        $gn = true;
        MZ:
        if (!(is_multisite() && $a5 && ($a5 && !$gn) && !$VE && $Qc->mo_oauth_client_get_option("\156\157\117\x66\x53\x75\142\x53\151\164\145\163") < 1000)) {
            goto cO;
        }
        $Qc->handle_error("\x4c\x6f\x67\151\156\x20\x69\163\40\x64\151\163\141\142\154\145\144\x20\146\157\162\x20\164\x68\151\163\x20\163\151\164\x65\56\40\120\154\145\x61\x73\x65\40\x63\157\156\164\x61\x63\x74\x20\171\157\165\162\x20\x61\144\155\151\156\151\x73\x74\x72\x61\164\157\162\x2e");
        MO_Oauth_Debug::mo_oauth_log("\114\x6f\x67\x69\156\40\151\163\40\x64\x69\x73\141\x62\154\145\x64\x20\146\x6f\162\40\164\150\x69\x73\40\x73\x69\x74\145\x2e\x20\x50\154\145\141\x73\145\40\x63\x6f\156\164\141\143\164\x20\x79\157\x75\162\40\x61\144\x6d\151\156\151\163\x74\x72\141\164\x6f\162\x2e");
        wp_die("\114\x6f\x67\151\156\40\x69\163\40\144\x69\163\x61\x62\154\145\x64\x20\x66\157\x72\40\x74\150\151\163\x20\163\151\164\145\56\40\x50\x6c\x65\141\x73\x65\40\x63\157\x6e\x74\x61\x63\164\x20\171\157\165\x72\40\141\x64\x6d\x69\156\x69\163\164\162\141\164\x6f\162\x2e");
        cO:
        $ww->add_replace_entry("\x62\x6c\157\147\x5f\151\144", $blog_id);
        xa:
        MO_Oauth_Debug::mo_oauth_log("\x47\162\141\x6e\164\72\40" . $S_);
        if ($S_ && "\120\141\163\163\167\x6f\162\x64\40\107\162\x61\156\164" === $S_) {
            goto xL;
        }
        if (!($S_ && "\103\x6c\151\x65\x6e\164\x20\103\x72\145\x64\145\x6e\x74\151\141\154\163\40\x47\162\x61\x6e\x74" === $S_)) {
            goto fE;
        }
        do_action("\155\x6f\137\x6f\x61\x75\164\x68\x5f\143\x6c\151\145\156\164\137\143\162\x65\x64\145\x6e\164\x69\141\x6c\x73\x5f\147\x72\x61\x6e\x74\x5f\x69\x6e\151\164\x69\141\164\145", $ua, $VE);
        exit;
        fE:
        goto Ic;
        xL:
        do_action("\x70\167\x64\137\145\163\x73\x65\x6e\164\x69\x61\x6c\163\x5f\x69\156\x74\145\162\156\141\x6c");
        do_action("\x6d\x6f\x5f\157\141\165\x74\150\137\x63\x6c\x69\145\156\164\x5f\141\144\144\x5f\x70\x77\x64\x5f\x6a\163");
        echo "\11\11\11\11\x3c\x73\x63\162\151\x70\164\x3e\12\11\x9\11\x9\x9\166\141\162\40\155\157\137\157\141\x75\164\150\x5f\141\160\x70\x5f\156\141\x6d\145\x20\x3d\40\42";
        echo wp_kses($ua, \mo_oauth_get_valid_html());
        echo "\x22\x3b\12\11\11\x9\11\11\144\157\143\165\155\x65\x6e\x74\x2e\141\144\x64\105\166\x65\x6e\x74\x4c\151\x73\164\145\x6e\145\x72\x28\x27\x44\x4f\x4d\103\x6f\156\164\145\156\164\114\157\141\x64\x65\144\47\54\x20\146\x75\156\x63\x74\151\157\156\x28\x29\40\x7b\xa\11\x9\x9\11\11\x9";
        if ($VE) {
            goto Kl;
        }
        echo "\11\11\11\11\x9\11\11\x6d\157\117\101\x75\164\x68\x4c\157\147\151\x6e\x50\x77\x64\50\x6d\157\137\x6f\141\x75\x74\150\x5f\141\x70\160\137\x6e\x61\x6d\145\x2c\40\146\141\154\163\145\x2c\x20\47";
        echo esc_url($Br);
        echo "\x27\x29\73\xa\x9\x9\11\x9\11\11";
        goto os;
        Kl:
        echo "\x9\11\x9\x9\x9\x9\11\x6d\157\117\x41\x75\164\150\114\x6f\x67\x69\x6e\x50\167\144\50\155\x6f\x5f\157\141\x75\164\x68\x5f\x61\x70\160\137\x6e\x61\155\145\54\40\164\x72\x75\145\54\40\x27";
        echo esc_url($Br);
        echo "\47\51\x3b\12\x9\x9\11\x9\11\x9";
        os:
        echo "\x9\11\x9\11\11\x7d\x2c\x20\x66\x61\154\x73\x65\x29\73\12\x9\x9\11\x9\x3c\x2f\x73\x63\x72\151\x70\164\x3e\xa\11\x9\11\11";
        exit;
        Ic:
        if (!($ec->get_app_config("\x61\160\x70\111\x64") === "\x74\167\x69\164\164\x65\162" || $ec->get_app_config("\x61\x70\160\x49\144") === "\157\x61\165\x74\150\61")) {
            goto G6;
        }
        MO_Oauth_Debug::mo_oauth_log("\117\141\165\164\150\61\40\146\154\157\167");
        $VE = isset($_REQUEST["\164\x65\163\164"]) && !empty($_REQUEST["\x74\145\163\x74"]);
        if (!($VE && '' !== $VE)) {
            goto zm;
        }
        setcookie("\x6f\141\165\164\150\x31\137\164\x65\163\164", "\61", time() + 20);
        zm:
        setcookie("\157\141\165\x74\150\x31\141\x70\160\156\x61\x6d\x65", $ua, time() + 60);
        $_COOKIE["\x6f\141\x75\164\x68\x31\141\160\160\156\x61\155\145"] = $ua;
        MO_Custom_OAuth1::mo_oauth1_auth_request($ua);
        exit;
        G6:
        $Sr = md5(rand(0, 15));
        $ww->add_replace_entry("\x61\160\x70\156\141\155\145", $ua);
        $ww->add_replace_entry("\x72\x65\144\x69\162\x65\x63\x74\137\x75\x72\x69", $Br);
        $ww->add_replace_entry("\164\145\163\x74\137\143\x6f\156\x66\x69\147", $VE);
        $ww->add_replace_entry("\x72\145\163\x74\162\151\x63\x74\162\x65\144\x69\162\145\x63\x74", $PK);
        $ww->add_replace_entry("\x73\164\x61\x74\145\x5f\x6e\157\x6e\x63\x65", $Sr);
        $ww = apply_filters("\155\157\x5f\x6f\141\x75\x74\x68\137\163\145\x74\x5f\143\x75\163\x74\157\155\x5f\x73\164\x6f\x72\141\147\145", $ww);
        $P2 = $ww->get_state();
        $P2 = apply_filters("\x73\164\141\164\145\137\151\156\164\145\x72\x6e\x61\154", $P2);
        $J9 = $ec->get_app_config("\x61\165\164\150\157\162\x69\x7a\x65\x75\x72\154");
        $Qc->mo_oauth_client_update_option("\x6d\157\x5f\163\150\x6f\x72\x74\143\157\x64\145\x5f\162\145\x64\x69\x72\145\x63\164\x69\x6f\x6e", $Br);
        if (!($ec->get_app_config("\x73\x65\156\x64\137\163\164\141\x74\x65") === false || $ec->get_app_config("\163\x65\156\144\137\x73\164\x61\164\145") === '')) {
            goto a3;
        }
        $ec->update_app_config("\x73\145\x6e\144\137\x73\164\141\x74\x65", 1);
        $Qc->set_app_by_name($ua, $ec->get_app_config('', false));
        a3:
        if ($ec->get_app_config("\163\145\x6e\x64\x5f\x73\164\141\164\145")) {
            goto hM;
        }
        setcookie("\x73\x74\141\x74\145\x5f\160\141\x72\x61\x6d", $P2, time() + 300);
        hM:
        $P5 = $ec->get_app_config("\x70\153\143\x65\137\x66\154\x6f\167");
        $F7 = $ec->get_app_config("\x72\x65\x64\x69\162\x65\143\164\x5f\x75\x72\x69");
        $Sy = urlencode($ec->get_app_config("\143\x6c\151\145\156\164\x5f\151\144"));
        $F7 = empty($F7) ? \site_url() : $F7;
        if ($P5 && 1 === $P5) {
            goto Ml;
        }
        $w0 = $ec->get_app_config("\x73\x65\x6e\144\x5f\163\x74\x61\x74\x65") ? "\x26\163\x74\x61\x74\x65\x3d" . $P2 : '';
        if ($ec->get_app_config("\163\x65\x6e\x64\137\x73\x74\141\164\x65")) {
            goto KA;
        }
        setcookie("\163\x74\x61\164\x65\137\160\141\162\x61\x6d", $P2, time() + 300);
        MO_Oauth_Debug::mo_oauth_log("\x73\x74\141\x74\x65\40\160\141\162\x61\x6d\145\164\x65\162\x20\156\x6f\x74\40\x73\145\x6e\x74");
        goto xn;
        KA:
        MO_Oauth_Debug::mo_oauth_log("\x73\164\141\x74\145\x20\x70\141\x72\x61\155\145\x74\145\162\x20\163\x65\156\164");
        xn:
        if (strpos($J9, "\77") !== false) {
            goto Yo;
        }
        $J9 = $J9 . "\77\x63\x6c\x69\x65\156\x74\137\x69\x64\x3d" . $Sy . "\x26\163\143\x6f\160\x65\75" . $ec->get_app_config("\x73\x63\x6f\160\145") . "\46\162\x65\x64\151\x72\145\143\164\x5f\x75\162\x69\x3d" . urlencode($F7) . "\x26\162\x65\x73\160\x6f\x6e\163\145\137\x74\x79\160\x65\x3d\143\157\x64\x65" . $w0;
        goto Nj;
        Yo:
        $J9 = $J9 . "\x26\143\x6c\x69\x65\156\164\x5f\x69\x64\x3d" . $Sy . "\x26\x73\143\x6f\x70\x65\75" . $ec->get_app_config("\x73\x63\157\x70\145") . "\x26\x72\145\144\x69\162\145\x63\164\137\x75\x72\x69\75" . urlencode($F7) . "\x26\x72\145\163\x70\157\156\x73\x65\137\164\x79\x70\145\x3d\x63\157\144\x65" . $w0;
        Nj:
        goto XN;
        Ml:
        MO_Oauth_Debug::mo_oauth_log("\120\113\x43\x45\40\146\x6c\157\167");
        $YR = bin2hex(openssl_random_pseudo_bytes(32));
        $jH = $Qc->base64url_encode(pack("\x48\52", $YR));
        $st = $Qc->base64url_encode(pack("\x48\x2a", hash("\163\150\141\x32\x35\x36", $jH)));
        $ww->add_replace_entry("\143\x6f\x64\x65\137\x76\145\162\151\x66\151\x65\x72", $jH);
        $P2 = $ww->get_state();
        $w0 = $ec->get_app_config("\163\x65\156\x64\x5f\x73\164\x61\x74\x65") ? "\x26\163\164\141\164\145\75" . $P2 : '';
        if ($ec->get_app_config("\163\145\156\x64\x5f\x73\164\141\x74\145")) {
            goto x2;
        }
        MO_Oauth_Debug::mo_oauth_log("\163\164\141\164\x65\x20\x70\x61\162\x61\155\145\164\x65\x72\x20\156\x6f\164\x20\163\145\x6e\164");
        goto ZC;
        x2:
        MO_Oauth_Debug::mo_oauth_log("\163\x74\141\164\x65\x20\x70\x61\162\141\x6d\x65\x74\145\162\40\163\145\156\x74");
        ZC:
        if (strpos($J9, "\77") !== false) {
            goto fe;
        }
        $J9 = $J9 . "\x3f\x63\154\x69\x65\156\x74\137\x69\144\x3d" . $Sy . "\x26\163\143\x6f\x70\x65\75" . $ec->get_app_config("\163\x63\157\160\145") . "\x26\x72\x65\x64\151\x72\x65\x63\164\x5f\165\162\151\x3d" . urlencode($F7) . "\46\162\145\x73\x70\x6f\156\163\145\137\x74\171\x70\145\75\x63\157\x64\145" . $w0 . "\46\x63\157\144\145\x5f\143\x68\141\x6c\x6c\x65\156\147\145\75" . $st . "\46\x63\157\x64\x65\137\143\150\141\154\154\145\156\147\145\137\155\145\164\150\x6f\x64\75\123\x32\65\x36";
        goto Ld;
        fe:
        $J9 = $J9 . "\46\143\154\x69\145\x6e\x74\137\x69\x64\x3d" . $Sy . "\x26\x73\x63\157\160\145\x3d" . $ec->get_app_config("\163\143\157\x70\145") . "\46\x72\145\144\151\162\x65\x63\164\137\165\x72\151\x3d" . urlencode($F7) . "\x26\162\145\x73\160\x6f\x6e\163\145\137\x74\x79\x70\145\x3d\143\x6f\144\x65" . $w0 . "\46\x63\x6f\x64\x65\137\143\150\x61\154\x6c\x65\x6e\147\145\x3d" . $st . "\x26\143\x6f\144\145\x5f\143\150\141\154\154\x65\156\147\x65\x5f\x6d\x65\164\150\x6f\x64\x3d\123\62\x35\66";
        Ld:
        XN:
        if (!(null !== $ec->get_app_config("\x73\x65\156\x64\x5f\x6e\x6f\156\143\x65") && $ec->get_app_config("\163\145\156\x64\x5f\x6e\x6f\x6e\143\x65"))) {
            goto oL;
        }
        $wg = md5(rand());
        $Qc->set_transient("\155\x6f\x5f\157\141\165\164\150\x5f\156\157\156\x63\x65\x5f" . $wg, $wg, 120);
        $J9 = $J9 . "\46\x6e\x6f\x6e\143\145\75" . $wg;
        MO_Oauth_Debug::mo_oauth_log("\x6e\x6f\x6e\x63\145\40\160\x61\162\x61\x6d\x65\164\145\x72\40\x73\145\x6e\164");
        oL:
        if (!(strpos($J9, "\x61\x70\x70\x6c\x65") !== false)) {
            goto Uf;
        }
        $J9 = $J9 . "\x26\x72\x65\x73\x70\x6f\x6e\163\145\137\x6d\157\x64\x65\x3d\146\x6f\x72\x6d\x5f\x70\x6f\x73\x74";
        Uf:
        if (!(isset($_SERVER["\122\x45\x51\125\x45\x53\124\137\125\122\111"]) and strpos($_SERVER["\x52\x45\121\125\105\x53\x54\137\125\x52\x49"], "\x6d\157\x6f\x69\144\143\143\x61\154\x6c\x62\141\x63\153") !== false)) {
            goto IK;
        }
        if (!($ec->get_app_config("\141\x70\160\111\144") == "\126\145\156\x64\141\163\x74\141" && isset($_REQUEST["\x61\143\143\x6f\x75\156\x74\137\151\144"]))) {
            goto Kw;
        }
        $J9 .= "\x26\x61\x63\x63\x6f\165\x6e\164\137\151\144\x3d" . $_REQUEST["\141\x63\143\157\165\156\x74\137\151\144"];
        Kw:
        IK:
        $J9 = apply_filters("\x6d\157\137\141\x75\164\150\137\x75\x72\x6c\x5f\x69\156\164\x65\x72\x6e\x61\x6c", $J9, $ua);
        MO_Oauth_Debug::mo_oauth_log("\101\165\164\150\x6f\162\151\x7a\x61\151\157\156\40\x45\156\x64\x70\157\x69\156\164\40\x3d\76\x20" . $J9);
        header("\114\x6f\143\x61\164\x69\x6f\156\x3a\40" . $J9);
        exit;
        ta:
        lR:
        if (isset($_GET["\145\x72\x72\x6f\162\137\x64\x65\163\x63\162\151\x70\164\x69\x6f\x6e"])) {
            goto bg;
        }
        if (!isset($_GET["\145\162\x72\x6f\x72"])) {
            goto e4;
        }
        if (!empty($_GET["\x65\x72\162\x6f\x72"])) {
            goto rH;
        }
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\x63\145\151\166\145\x64\54\40\105\155\x70\x74\171\x20\105\x72\162\157\x72\40\x66\x72\157\155\x20\101\165\164\150\157\162\151\x7a\x65\40\x45\156\144\160\x6f\151\x6e\x74");
        return;
        rH:
        do_action("\x6d\157\137\x72\x65\144\x69\x72\145\x63\164\x5f\164\157\137\x63\x75\x73\x74\157\155\x5f\145\162\162\x6f\x72\x5f\160\x61\x67\145");
        $cJ = "\x45\162\x72\x6f\x72\40\x66\x72\157\x6d\x20\x41\165\x74\150\157\x72\151\x7a\145\x20\105\x6e\x64\x70\157\151\x6e\164\x3a\x20" . sanitize_text_field(wp_unslash($_GET["\145\162\x72\157\162"]));
        MO_Oauth_Debug::mo_oauth_log($cJ);
        $Qc->handle_error($cJ);
        wp_die($cJ);
        e4:
        goto oZ;
        bg:
        if (!(strpos($_GET["\x73\164\141\164\x65"], "\x64\157\x6b\141\156\x2d\163\164\162\x69\x70\145\x2d\x63\x6f\x6e\156\x65\x63\164") !== false)) {
            goto lC;
        }
        return;
        lC:
        do_action("\x6d\157\137\x72\145\144\x69\x72\x65\143\x74\137\x74\157\x5f\x63\x75\163\x74\x6f\155\x5f\x65\162\162\x6f\x72\137\x70\141\147\145");
        $j1 = "\x45\162\x72\x6f\162\x20\x64\145\x73\143\162\151\160\x74\x69\x6f\x6e\x20\x66\162\x6f\155\x20\101\x75\164\x68\x6f\x72\151\172\x65\x20\x45\x6e\144\160\157\151\156\164\x3a\40" . sanitize_text_field($_GET["\145\x72\x72\x6f\162\137\x64\x65\x73\143\x72\x69\x70\x74\151\157\156"]);
        MO_Oauth_Debug::mo_oauth_log($j1);
        $Qc->handle_error($j1);
        wp_die($j1);
        oZ:
        if (!(strpos($_SERVER["\x52\x45\x51\125\x45\123\124\x5f\x55\x52\111"], "\157\x70\145\x6e\151\x64\x63\141\x6c\x6c\x62\x61\x63\153") !== false || strpos($_SERVER["\122\x45\121\x55\105\x53\124\137\125\122\111"], "\x6f\141\165\164\150\137\x74\157\153\145\x6e") !== false && strpos($_SERVER["\122\x45\x51\125\x45\123\x54\x5f\x55\x52\111"], "\x6f\141\x75\164\x68\137\166\x65\162\x69\x66\x69\x65\x72"))) {
            goto qG;
        }
        MO_Oauth_Debug::mo_oauth_log("\117\141\x75\x74\x68\61\x20\x63\x61\154\154\x62\141\x63\x6b\x20\146\x6c\157\167");
        if (!empty($_COOKIE["\157\141\x75\x74\x68\x31\x61\x70\160\x6e\141\x6d\x65"])) {
            goto N7;
        }
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\x74\x75\162\156\x69\156\x67\40\146\x72\x6f\x6d\40\x4f\x41\165\164\150\x31");
        return;
        N7:
        MO_Oauth_Debug::mo_oauth_log("\117\101\165\164\150\61\x20\141\x70\160\x20\146\x6f\x75\156\144");
        $ua = $_COOKIE["\x6f\141\165\x74\150\x31\141\x70\160\x6e\x61\155\145"];
        $Lc = MO_Custom_OAuth1::mo_oidc1_get_access_token($_COOKIE["\x6f\141\x75\164\150\x31\141\160\160\156\x61\155\145"]);
        $rZ = apply_filters("\x6d\x6f\137\x74\162\x5f\x61\x66\x74\145\162\137\160\162\x6f\x66\x69\154\145\137\151\x6e\x66\157\x5f\145\170\x74\162\141\x63\164\151\157\156\137\146\162\x6f\155\137\x74\157\153\x65\156", $Lc);
        $ZZ = [];
        $Kh = $this->dropdownattrmapping('', $Lc, $ZZ);
        $Qc->mo_oauth_client_update_option("\x6d\157\x5f\157\x61\165\164\x68\x5f\141\x74\164\162\x5f\x6e\x61\155\145\137\x6c\151\x73\x74" . $ua, $Kh);
        $Qc->update_test_config_result($ua, $Lc);
        if (!(isset($_COOKIE["\157\x61\165\x74\x68\x31\x5f\164\145\x73\x74"]) && $_COOKIE["\157\141\165\x74\150\61\x5f\164\145\x73\164"] == "\61")) {
            goto V6;
        }
        $ec = $Qc->get_app_by_name($ua);
        $Ep = $ec->get_app_config();
        $this->render_test_config_output($Lc, false, $Ep, $ua);
        exit;
        V6:
        $ec = $Qc->get_app_by_name($ua);
        $iY = $ec->get_app_config("\165\x73\145\x72\x6e\x61\155\x65\137\x61\x74\x74\x72");
        $up = isset($Eu["\145\x6d\141\151\x6c\137\x61\x74\164\x72"]) ? $Eu["\145\x6d\141\x69\154\x5f\141\x74\164\x72"] : '';
        $Rd = $Qc->getnestedattribute($Lc, $up);
        $ee = $Qc->getnestedattribute($Lc, $iY);
        if (!empty($ee)) {
            goto fH;
        }
        MO_Oauth_Debug::mo_oauth_log("\125\x73\x65\162\x6e\141\x6d\145\x20\156\157\x74\40\x72\x65\143\x65\151\x76\x65\x64\56\120\x6c\145\x61\x73\145\x20\x63\x6f\x6e\146\x69\x67\x75\x72\x65\x20\x41\x74\164\x72\151\x62\165\164\145\40\115\x61\x70\x70\151\156\x67");
        $Qc->handle_error("\125\x73\x65\x72\x6e\x61\x6d\145\x20\156\x6f\164\x20\162\x65\x63\145\x69\x76\x65\144\56\120\x6c\x65\x61\x73\x65\40\x63\x6f\156\146\x69\x67\x75\x72\x65\x20\x41\x74\164\x72\151\142\165\x74\x65\x20\115\x61\160\x70\x69\x6e\x67");
        wp_die("\x55\x73\145\x72\x6e\x61\x6d\145\40\156\157\x74\x20\162\145\143\145\151\166\145\144\56\x50\x6c\x65\x61\163\145\40\x63\157\156\146\151\147\x75\x72\145\x20\101\164\x74\x72\151\x62\165\164\x65\x20\115\x61\x70\160\151\156\x67");
        fH:
        if (!empty($Rd)) {
            goto WE;
        }
        $user = get_user_by("\154\157\147\x69\x6e", $ee);
        goto Xs;
        WE:
        $Rd = $Qc->getnestedattribute($Lc, $up);
        if (!(false === strpos($Rd, "\x40"))) {
            goto fb;
        }
        MO_Oauth_Debug::mo_oauth_log("\115\x61\160\160\x65\x64\x20\x45\x6d\x61\151\154\x20\x61\164\x74\162\151\x62\165\x74\145\x20\144\x6f\145\x73\40\156\x6f\164\x20\x63\157\x6e\164\x61\151\x6e\40\x76\x61\x6c\151\x64\x20\145\155\141\x69\x6c\56");
        $Qc->handle_error("\x4d\141\160\160\x65\x64\x20\105\155\x61\x69\x6c\x20\141\x74\164\x72\151\x62\x75\164\x65\40\x64\157\x65\163\40\x6e\x6f\x74\x20\143\157\x6e\x74\x61\x69\156\x20\166\141\x6c\x69\x64\40\145\155\x61\151\154\56");
        wp_die("\115\141\160\x70\x65\144\40\x45\155\x61\x69\x6c\40\141\x74\x74\162\x69\142\x75\164\145\x20\x64\157\145\163\40\x6e\x6f\x74\x20\x63\157\x6e\x74\x61\151\156\x20\166\141\x6c\x69\x64\x20\x65\x6d\x61\151\154\56");
        fb:
        Xs:
        if ($user) {
            goto NE;
        }
        $Ec = 0;
        if ($Qc->mo_oauth_hbca_xyake()) {
            goto S6;
        }
        $user = $Qc->mo_oauth_hjsguh_kiishuyauh878gs($Rd, $ee);
        goto Ka;
        S6:
        if ($Qc->mo_oauth_client_get_option("\155\x6f\x5f\x6f\141\165\164\150\x5f\146\x6c\x61\x67") !== true) {
            goto ZG;
        }
        $si = base64_decode("\x50\107\x52\160\x64\151\102\172\x64\110\x6c\163\132\x54\x30\156\144\107\x56\x34\x64\x43\x31\x68\142\x47\154\x6e\142\152\160\152\x5a\x57\x35\x30\x5a\x58\111\67\112\172\64\70\131\152\65\126\143\x32\x56\x79\111\x45\x46\152\131\x32\71\61\x62\156\121\147\x5a\x47\x39\154\x63\x79\102\165\142\63\121\x67\132\x58\x68\x70\x63\x33\121\x75\120\x43\71\x69\x50\x6a\x77\x76\132\x47\x6c\x32\x50\x6a\170\151\143\152\x34\70\143\62\x31\150\x62\107\x77\x2b\x56\107\x68\160\x63\171\102\62\132\x58\x4a\x7a\141\127\x39\x75\111\x48\116\61\143\x48\102\166\143\x6e\x52\172\111\105\x46\x31\144\x47\70\147\121\x33\x4a\154\131\130\x52\x6c\111\106\x56\172\132\x58\x49\x67\132\155\126\x68\x64\x48\x56\171\132\x53\102\x31\143\x48\122\x76\111\x44\105\167\x49\106\126\x7a\132\130\x4a\172\114\151\102\x51\x62\x47\126\x68\143\62\125\x67\x64\x58\x42\156\x63\x6d\106\153\x5a\x53\102\x30\142\171\x42\x30\141\107\x55\x67\141\107\154\156\141\107\126\171\x49\110\x5a\154\x63\156\116\x70\x62\62\64\147\142\x32\131\x67\x64\107\150\x6c\x49\110\x42\x73\144\x57\x64\x70\x62\151\102\x30\x62\171\x42\x6c\x62\155\x46\151\142\x47\x55\147\x59\x58\x56\x30\142\x79\x42\152\x63\155\126\x68\x64\x47\125\x67\144\x58\x4e\x6c\x63\151\102\x6d\142\x33\111\147\x64\x57\x35\163\141\127\x31\160\x64\107\x56\x6b\x49\110\126\x7a\x5a\130\112\x7a\x49\x47\71\x79\x49\x47\x46\153\x5a\103\x42\x31\x63\62\126\171\111\x47\x31\150\x62\156\126\150\x62\x47\x78\x35\x4c\152\167\x76\x63\62\61\150\142\107\x77\x2b");
        $Qc->handle_error($si);
        MO_Oauth_Debug::mo_oauth_log($si);
        wp_die($si);
        goto ay;
        ZG:
        if (!empty($Rd)) {
            goto O4;
        }
        $user = $Qc->mo_oauth_jhuyn_jgsukaj($ee, $ee);
        goto az;
        O4:
        $user = $Qc->mo_oauth_jhuyn_jgsukaj($Rd, $ee);
        az:
        ay:
        Ka:
        goto cd;
        NE:
        $Ec = $user->ID;
        cd:
        if (!$user) {
            goto zR;
        }
        wp_set_current_user($user->ID);
        $lE = false;
        $lE = apply_filters("\x6d\157\137\162\145\155\x65\x6d\142\x65\162\137\155\x65", $lE);
        wp_set_auth_cookie($user->ID, $lE);
        $user = get_user_by("\111\104", $user->ID);
        do_action("\167\x70\x5f\x6c\x6f\147\x69\x6e", $user->user_login, $user);
        wp_safe_redirect(home_url());
        exit;
        zR:
        qG:
        if (!isset($_SERVER["\110\124\124\x50\x5f\x58\137\x52\x45\121\x55\105\123\x54\x45\x44\x5f\127\111\124\x48"]) && (strpos($_SERVER["\x52\x45\121\125\105\123\124\x5f\125\x52\111"], "\x2f\157\x61\165\164\150\x63\x61\x6c\x6c\x62\141\x63\153") !== false || isset($_REQUEST["\x63\x6f\144\145"]) && !empty($_REQUEST["\143\x6f\x64\145"]) && !isset($_REQUEST["\151\144\137\164\x6f\153\145\x6e"]))) {
            goto FL;
        }
        if (!empty($_POST["\x72\x65\146\162\x65\163\150\x5f\x74\x6f\x6b\145\x6e"])) {
            goto cf;
        }
        goto ZV;
        FL:
        MO_Oauth_Debug::mo_oauth_log("\106\154\157\167\40\162\x65\x64\x69\x72\145\x63\164\x65\144\x20\x62\x61\x63\x6b\40\164\157\40\x4f\x41\x75\x74\x68\x20\x70\154\165\147\x69\x6e\56");
        MO_Oauth_Debug::mo_oauth_log($_REQUEST);
        if (!(isset($_REQUEST["\x70\x6f\163\x74\x5f\x49\104"]) || isset($_REQUEST["\x65\144\144\x2d\141\x63\164\x69\x6f\156"]))) {
            goto TW;
        }
        return;
        TW:
        if (!(isset($_REQUEST["\160\141\147\145"]) && strcmp($_REQUEST["\x70\x61\147\x65"], "\160\155\160\162\157\55\x64\x69\163\143\x6f\x75\x6e\164\143\x6f\x64\145\x73") !== false)) {
            goto wY;
        }
        return;
        wY:
        if (!(strpos($_SERVER["\x52\x45\x51\x55\105\123\x54\137\125\122\x49"], "\57\167\160\x2d\152\x73\x6f\156\x2f\x6d\157\x73\x65\162\166\x65\x72\57\x74\157\153\145\x6e") !== false)) {
            goto gh;
        }
        return;
        gh:
        if (!($Qc->mo_oauth_aemoutcrahsaphtn() == "\145\x6e\141\x62\154\145\x64")) {
            goto uO;
        }
        MO_Oauth_Debug::mo_oauth_log("\x53\123\x4f\x20\x44\x69\163\x61\142\154\x65\x64\56\40\120\154\145\x61\x73\x65\40\143\x6f\x6e\164\x61\x63\164\x20\164\x68\x65\40\141\144\x6d\151\x6e\151\x73\164\x72\x61\164\x6f\x72");
        wp_die("\123\x53\x4f\40\x44\x69\x73\141\142\154\x65\x64\x2e\x20\x50\x6c\145\141\163\x65\40\x63\157\156\x74\141\143\x74\40\164\150\x65\x20\141\144\x6d\151\156\x69\163\164\162\141\x74\157\162");
        return;
        uO:
        try {
            if (isset($_GET["\163\164\x61\x74\145"]) && !empty($_GET["\163\164\x61\164\x65"])) {
                goto mO;
            }
            if (isset($_COOKIE["\x73\x74\x61\164\145\137\160\141\162\141\x6d"])) {
                goto kc;
            }
            $VQ = new StorageManager();
            if (!is_multisite()) {
                goto zQ;
            }
            $VQ->add_replace_entry("\x62\x6c\x6f\147\137\151\144", 1);
            zQ:
            $IN = $Qc->get_app_by_name();
            if (isset($_GET["\141\160\x70\137\x6e\x61\155\x65"])) {
                goto nP;
            }
            $VQ->add_replace_entry("\x61\x70\x70\x6e\141\155\145", $IN->get_app_name());
            goto Ix;
            nP:
            $VQ->add_replace_entry("\x61\160\160\x6e\141\155\x65", sanitize_text_field(wp_unslash($_GET["\141\160\160\x5f\x6e\x61\x6d\x65"])));
            Ix:
            $VQ->add_replace_entry("\164\145\x73\164\137\x63\157\x6e\146\x69\147", false);
            $VQ->add_replace_entry("\x72\145\144\x69\162\145\x63\x74\137\165\162\x69", site_url());
            $P2 = $VQ->get_state();
            goto eV;
            mO:
            $P2 = sanitize_text_field(wp_unslash($_GET["\x73\164\141\x74\x65"]));
            goto eV;
            kc:
            MO_Oauth_Debug::mo_oauth_log("\106\145\x74\x63\150\x65\144\40\x73\164\x61\x74\145\40\x70\x61\x72\x61\x6d\145\x74\145\x72\40\146\162\157\155\x20\x63\x6f\157\153\x69\145");
            $P2 = $_COOKIE["\163\164\x61\164\145\137\x70\x61\x72\x61\155"];
            eV:
            $ww = new StorageManager($P2);
            MO_Oauth_Debug::mo_oauth_log("\123\x65\x74\40\163\164\157\x72\141\147\145\x20\x6d\141\x6e\x61\147\145\x72\x20\x66\162\x6f\x6d\40\163\164\141\164\x65");
            if (!empty($ww->get_value("\x61\160\160\156\x61\x6d\145"))) {
                goto HH;
            }
            return;
            HH:
            $ua = $ww->get_value("\x61\160\x70\156\141\155\x65");
            MO_Oauth_Debug::mo_oauth_log("\x41\x70\160\154\151\143\141\x74\x69\157\x6e\x20\x43\x6f\x6e\146\x69\147\x75\162\145\x64\72\40" . $ua);
            $VE = $ww->get_value("\164\145\163\x74\x5f\x63\157\156\x66\x69\147");
            if (!(is_multisite() && $Qc->is_multisite_versi())) {
                goto NP;
            }
            if (!(empty($ww->get_value("\x72\145\x64\x69\162\145\143\164\x65\144\137\x74\157\x5f\163\x75\142\163\151\x74\x65")) || $ww->get_value("\x72\x65\144\151\162\x65\x63\164\145\144\x5f\x74\x6f\x5f\163\x75\x62\163\151\164\x65") !== "\x72\145\144\151\162\x65\x63\164")) {
                goto pW;
            }
            MO_Oauth_Debug::mo_oauth_log("\x52\145\144\x69\x72\145\143\164\151\157\156\40\146\157\x72\x20\155\165\154\164\x69\x73\x69\164\x65\40\x65\156\x76\151\162\x6f\x6e\x6d\x65\156\x74\x2e");
            $blog_id = $ww->get_value("\x62\154\157\x67\x5f\x69\144");
            $a1 = get_site_url($blog_id);
            $ww->add_replace_entry("\162\145\x64\x69\x72\145\x63\x74\145\144\x5f\164\157\137\x73\x75\142\x73\x69\x74\145", "\x72\x65\x64\x69\x72\x65\143\x74");
            $vb = $ww->get_state();
            $a1 = $a1 . "\x3f\x63\157\144\145\75" . $_REQUEST["\x63\x6f\x64\145"] . "\46\163\164\141\164\x65\75" . $vb;
            MO_Oauth_Debug::mo_oauth_log("\x52\145\x64\151\162\145\x63\x74\x69\x6e\147\40\164\157\x20\163\165\x62\163\151\x74\x65\40\x3d\76" . $a1);
            wp_redirect($a1);
            exit;
            pW:
            NP:
            $mu = $ua ? $ua : '';
            $qM = $Qc->mo_oauth_client_get_option("\x6d\157\x5f\x6f\141\165\x74\x68\137\141\160\x70\x73\x5f\154\151\163\x74");
            $iY = '';
            $up = '';
            $Xp = $Qc->get_app_by_name($mu);
            if ($Xp) {
                goto mN;
            }
            $Qc->handle_error("\x41\160\160\154\x69\x63\141\x74\151\x6f\x6e\x20\x6e\157\164\40\143\x6f\x6e\146\151\147\165\162\x65\144\x2e");
            MO_Oauth_Debug::mo_oauth_log("\x41\160\160\x6c\151\x63\x61\164\151\x6f\x6e\40\x6e\x6f\x74\x20\x63\x6f\156\146\151\147\165\x72\145\144\56");
            exit("\101\160\x70\154\151\143\141\x74\151\157\x6e\x20\x6e\157\x74\x20\143\157\156\x66\x69\147\165\162\145\144\x2e");
            mN:
            if (empty($Xp)) {
                goto ho;
            }
            $Qc->mo_oauth_client_update_option("\155\x6f\x5f\x6f\141\165\164\150\137\143\x75\162\162\x65\x6e\x74\137\141\160\160\x6c\151\143\141\164\151\x6f\156", $Xp);
            ho:
            $Eu = $Xp->get_app_config();
            if (!(isset($Eu["\163\x65\x6e\144\137\156\157\x6e\x63\145"]) && $Eu["\163\x65\156\144\x5f\x6e\x6f\x6e\143\x65"] === 1)) {
                goto VC;
            }
            if (!(isset($_REQUEST["\156\157\156\143\x65"]) && !$Qc->get_transient("\155\x6f\x5f\x6f\141\165\x74\x68\x5f\156\x6f\x6e\143\145\x5f" . $_REQUEST["\156\157\156\x63\145"]))) {
                goto EF;
            }
            $cJ = "\x4e\x6f\x6e\143\x65\x20\x76\145\162\x69\x66\x69\143\x61\164\151\x6f\156\x20\x69\x73\40\146\x61\x69\x6c\x65\144\x2e\40\x50\x6c\x65\x61\163\x65\40\x63\x6f\x6e\x74\x61\143\164\x20\164\157\40\x79\x6f\165\x72\x20\x61\x64\155\151\156\151\163\164\x72\141\164\x6f\162\56";
            $Qc->handle_error($cJ);
            MO_Oauth_Debug::mo_oauth_log($cJ);
            wp_die($cJ);
            EF:
            VC:
            $P5 = $Xp->get_app_config("\160\x6b\143\x65\137\146\154\x6f\x77");
            $y8 = $Xp->get_app_config("\160\x6b\143\x65\x5f\143\154\151\145\156\164\x5f\x73\x65\143\162\145\164");
            $Kl = array("\x67\162\141\x6e\164\x5f\164\x79\x70\145" => "\x61\x75\164\x68\x6f\162\151\x7a\x61\x74\151\x6f\156\137\x63\x6f\144\x65", "\x63\x6c\151\145\x6e\164\x5f\151\144" => $Eu["\x63\x6c\x69\x65\x6e\164\x5f\x69\x64"], "\162\x65\x64\151\162\145\x63\x74\x5f\165\x72\x69" => $Eu["\162\x65\x64\x69\162\145\x63\164\x5f\x75\x72\x69"], "\x63\157\144\x65" => $_REQUEST["\x63\157\144\x65"]);
            $Bn = isset($Eu["\163\145\x6e\144\137\163\x63\157\x70\x65"]) ? $Eu["\163\x65\x6e\x64\137\163\x63\x6f\x70\145"] : 0;
            if (!(strpos($Eu["\x61\143\x63\x65\x73\x73\164\x6f\153\145\x6e\165\x72\x6c"], "\163\x65\x72\x76\x69\143\145\x73\57\157\141\x75\x74\x68\62\57\164\x6f\153\145\x6e") === false && strpos($Eu["\141\143\143\145\163\163\164\157\153\x65\156\165\162\x6c"], "\x73\x61\x6c\x65\163\146\157\162\143\x65") === false && strpos($Eu["\x61\143\x63\x65\163\x73\x74\x6f\x6b\x65\156\165\162\x6c"], "\x2f\157\x61\x6d\57\157\x61\x75\164\x68\x32\57\x61\x63\143\x65\x73\x73\x5f\164\157\153\145\156") === false)) {
                goto mh;
            }
            if ($Bn == 1) {
                goto Ac;
            }
            unset($Kl["\x73\x63\157\160\145"]);
            goto Y0;
            Ac:
            $Kl["\163\143\157\160\x65"] = $Xp->get_app_config("\163\x63\x6f\x70\x65");
            Y0:
            mh:
            if ($P5 && 1 === $P5) {
                goto LH;
            }
            $Kl["\143\154\x69\145\x6e\x74\137\163\145\x63\162\x65\164"] = $Eu["\143\154\x69\x65\x6e\164\x5f\163\x65\x63\162\145\164"];
            goto W_;
            LH:
            if (!($y8 && 1 === $y8)) {
                goto CX;
            }
            $Kl["\x63\154\x69\145\x6e\164\137\163\x65\x63\162\x65\x74"] = $Eu["\x63\x6c\x69\145\156\164\137\163\145\x63\x72\x65\x74"];
            CX:
            $Kl = apply_filters("\155\x6f\x5f\157\141\x75\164\x68\137\x61\144\x64\x5f\143\x6c\151\145\x6e\x74\137\x73\145\x63\x72\x65\x74\x5f\160\x6b\x63\145\x5f\146\154\157\167", $Kl, $Eu);
            $Kl["\x63\x6f\x64\145\x5f\x76\x65\x72\x69\x66\x69\x65\162"] = $ww->get_value("\143\x6f\144\145\137\x76\145\162\151\x66\151\x65\x72");
            W_:
            $th = isset($Eu["\163\x65\x6e\144\137\x68\x65\x61\x64\145\x72\163"]) ? $Eu["\x73\x65\156\144\137\x68\145\141\144\x65\162\x73"] : 0;
            $ui = isset($Eu["\x73\145\156\144\x5f\142\x6f\x64\x79"]) ? $Eu["\163\x65\x6e\144\137\142\157\144\171"] : 0;
            if ("\157\160\x65\x6e\x69\144\143\x6f\x6e\156\145\143\164" === $Xp->get_app_config("\141\x70\160\x5f\x74\x79\160\145")) {
                goto GP;
            }
            $vu = $Eu["\x61\143\143\145\163\163\164\x6f\153\145\156\x75\x72\154"];
            MO_Oauth_Debug::mo_oauth_log("\x4f\x41\165\164\150\40\146\154\x6f\x77");
            if (strpos($Eu["\141\x75\164\x68\x6f\x72\151\x7a\145\165\x72\154"], "\x63\154\x65\x76\x65\x72\x2e\143\x6f\x6d\x2f\x6f\x61\165\164\150") != false || strpos($Eu["\x61\x63\x63\x65\163\x73\164\157\x6b\x65\x6e\165\162\154"], "\142\x69\x74\162\151\x78") != false) {
                goto il;
            }
            $q_ = json_decode($this->oauth_handler->get_token($vu, $Kl, $th, $ui), true);
            goto Ry;
            il:
            $q_ = json_decode($this->oauth_handler->get_atoken($vu, $Kl, $_GET["\x63\x6f\144\x65"], $th, $ui), true);
            Ry:
            if (!(get_current_user_id() && $VE != 1)) {
                goto ow;
            }
            if (has_filter("\155\157\137\x6f\141\165\x74\150\137\142\x72\x65\141\153\137\x73\163\157\137\146\154\x6f\167")) {
                goto NW;
            }
            wp_clear_auth_cookie();
            wp_set_current_user(0);
            NW:
            ow:
            $_SESSION["\x70\162\157\x63\x6f\162\145\137\x61\x63\x63\x65\163\x73\x5f\164\x6f\153\x65\156"] = isset($q_["\x61\143\143\x65\x73\x73\x5f\x74\x6f\153\x65\156"]) ? $q_["\x61\x63\143\145\163\x73\x5f\x74\x6f\153\x65\x6e"] : false;
            if (isset($q_["\141\x63\143\x65\x73\163\x5f\x74\157\153\x65\x6e"])) {
                goto un;
            }
            do_action("\155\157\x5f\x72\x65\x64\x69\x72\x65\x63\164\x5f\x74\157\137\x63\x75\x73\164\x6f\155\137\x65\x72\x72\x6f\x72\137\160\x61\x67\145");
            $Qc->handle_error("\x49\156\166\141\x6c\x69\144\40\x74\157\153\x65\x6e\x20\x72\x65\x63\145\x69\166\145\144\x2e");
            MO_Oauth_Debug::mo_oauth_log("\x49\156\x76\141\x6c\151\144\40\x74\157\153\x65\156\x20\x72\x65\x63\x65\151\166\145\x64\56");
            exit("\x49\x6e\x76\x61\154\x69\x64\40\x74\x6f\153\x65\x6e\40\162\145\x63\x65\x69\x76\145\144\56");
            un:
            MO_Oauth_Debug::mo_oauth_log("\124\x6f\x6b\x65\156\40\122\x65\x73\160\x6f\156\163\145\40\75\x3e\40");
            MO_Oauth_Debug::mo_oauth_log($q_);
            $e7 = $Eu["\x72\x65\163\157\165\x72\143\x65\x6f\167\x6e\145\162\144\x65\x74\x61\151\x6c\x73\165\162\x6c"];
            if (!(substr($e7, -1) === "\x3d")) {
                goto M_;
            }
            $e7 .= $q_["\x61\143\143\145\x73\163\x5f\164\157\x6b\145\x6e"];
            M_:
            if (!(strpos($Xp->get_app_config("\x61\165\164\150\x6f\x72\x69\172\x65\x75\162\x6c"), "\x6e\x65\157\x6e\x63\x72\x6d") !== false)) {
                goto Rk;
            }
            $Lh = $Xp->get_app_config("\x6e\x65\x6f\156\137\157\x72\x67\137\151\x64");
            $zX = $Xp->get_app_config("\156\x65\157\156\x5f\141\160\151\137\x6b\145\x79");
            $a9 = new NeonCRM($e7, $Lh, $zX);
            $e7 = $a9->append_session_id_to_userinfo_url();
            Rk:
            MO_Oauth_Debug::mo_oauth_log("\x41\143\x63\x65\163\163\x20\x74\x6f\153\145\x6e\x20\x72\145\x63\x65\x69\x76\x65\144\x2e");
            MO_Oauth_Debug::mo_oauth_log("\x41\143\143\145\163\x73\40\x54\157\153\x65\x6e\40\x3d\x3e\40" . $q_["\x61\x63\x63\145\163\163\137\x74\157\153\x65\x6e"]);
            $Lc = false;
            MO_Oauth_Debug::mo_oauth_log("\122\x65\163\157\165\x72\143\145\40\x4f\167\x6e\145\162\40\75\76\x20");
            if (!has_filter("\x6d\157\x5f\x75\x73\145\162\x69\x6e\x66\157\x5f\146\x6c\157\x77\x5f\146\157\x72\137\x77\x61\x6c\x6d\x61\x72\x74")) {
                goto uN;
            }
            $Lc = apply_filters("\x6d\157\137\165\163\145\162\x69\156\146\x6f\137\x66\154\x6f\x77\137\x66\x6f\x72\137\x77\141\x6c\155\x61\x72\x74", $e7, $q_, $Kl, $mu, $Eu);
            uN:
            if (!($Lc === false)) {
                goto Un;
            }
            $o6 = null;
            $o6 = apply_filters("\x6d\157\x5f\160\157\x6c\141\x72\137\x72\145\147\x69\163\x74\145\x72\x5f\x75\163\145\162", $q_);
            if (!(!empty($o6) && !empty($q_["\170\x5f\165\163\x65\162\137\x69\x64"]))) {
                goto Es;
            }
            $e7 .= "\x2f" . $q_["\x78\x5f\165\163\x65\x72\x5f\x69\x64"];
            Es:
            $Lc = $this->oauth_handler->get_resource_owner($e7, $q_["\x61\143\x63\145\x73\163\x5f\x74\x6f\153\x65\x6e"]);
            $js = array();
            if (!(strpos($Xp->get_app_config("\x61\165\164\150\157\162\x69\172\145\165\162\x6c"), "\154\151\156\x6b\145\144\151\x6e") !== false && strpos($Eu["\x73\143\157\160\x65"], "\162\137\x65\155\x61\151\x6c\141\144\x64\162\x65\163\x73") != false)) {
                goto YW;
            }
            $Ck = "\x68\x74\164\x70\163\72\x2f\57\x61\160\x69\56\154\x69\x6e\x6b\145\144\x69\156\56\143\x6f\x6d\x2f\x76\x32\x2f\145\155\x61\151\x6c\x41\x64\144\162\145\x73\x73\77\x71\x3d\x6d\x65\x6d\142\x65\x72\163\46\160\162\x6f\152\145\143\164\x69\x6f\156\x3d\x28\145\154\x65\x6d\x65\156\x74\163\x2a\50\x68\x61\x6e\144\154\145\176\51\x29";
            $js = $this->oauth_handler->get_resource_owner($Ck, $q_["\x61\x63\143\x65\x73\x73\137\x74\157\153\x65\x6e"]);
            YW:
            $Lc = array_merge($Lc, $js);
            Un:
            if (!has_filter("\155\157\137\x63\150\x65\x63\153\137\x74\157\x5f\145\x78\145\143\165\x74\x65\137\x70\x6f\163\x74\137\165\163\145\162\x69\x6e\146\157\137\x66\154\x6f\x77\137\x66\157\162\x5f\x77\x61\154\155\x61\x72\x74")) {
                goto th;
            }
            $Lc = apply_filters("\x6d\x6f\x5f\143\x68\145\143\x6b\137\164\157\137\145\x78\x65\x63\x75\x74\145\x5f\160\157\x73\164\x5f\x75\x73\145\162\x69\156\x66\157\x5f\x66\x6c\157\x77\137\x66\x6f\162\137\x77\x61\x6c\155\x61\x72\164", $Lc, $mu, $Eu);
            th:
            MO_Oauth_Debug::mo_oauth_log($Lc);
            if (has_filter("\155\x6f\x5f\x67\x65\x74\x5f\164\157\x6b\x65\156\x5f\x66\157\162\137\x6e\145\157\156\137\x6d\145\155\142\x65\x72\163\150\x69\160")) {
                goto kk;
            }
            $rZ = apply_filters("\155\x6f\x5f\164\162\x5f\x61\146\164\x65\x72\x5f\160\x72\157\146\x69\154\x65\x5f\151\x6e\x66\157\x5f\x65\170\x74\162\141\143\164\151\x6f\156\x5f\146\x72\x6f\155\137\164\x6f\153\x65\x6e", $Lc);
            goto L3;
            kk:
            $rZ = apply_filters("\x6d\157\137\147\x65\164\137\x74\x6f\153\145\x6e\x5f\x66\157\x72\137\x6e\x65\157\156\137\x6d\x65\155\142\145\162\x73\x68\151\x70", $Lc, $q_["\141\143\x63\145\163\x73\137\x74\x6f\x6b\145\156"]);
            L3:
            if (!($rZ != '' && is_array($rZ))) {
                goto Zh;
            }
            $Lc = array_merge($Lc, $rZ);
            Zh:
            $qW = apply_filters("\x61\143\x63\162\145\x64\x69\x74\x69\157\x6e\163\137\x65\156\144\x70\x6f\151\x6e\164", $q_["\x61\143\143\x65\163\163\137\x74\x6f\x6b\145\x6e"]);
            if (!($qW !== '' && is_array($qW))) {
                goto et;
            }
            $Lc = array_merge($Lc, $qW);
            et:
            if (!has_filter("\155\x6f\x5f\160\157\x6c\141\x72\137\162\x65\x67\151\163\164\x65\x72\x5f\165\163\145\x72")) {
                goto cb;
            }
            $JW = array();
            $JW["\x74\x6f\153\145\156"] = $q_["\141\x63\x63\145\163\163\x5f\164\x6f\x6b\145\x6e"];
            $Lc = array_merge($Lc, $JW);
            cb:
            if (!(strpos($Xp->get_app_config("\x61\x75\x74\x68\x6f\x72\151\x7a\145\165\x72\154"), "\144\x69\x73\143\x6f\162\144") !== false)) {
                goto i8;
            }
            apply_filters("\x6d\x6f\x5f\x64\151\x73\137\165\x73\x65\x72\x5f\x61\x74\164\145\x6e\144\x61\156\x63\145", $Lc["\x69\x64"]);
            $mU = apply_filters("\x6d\157\x5f\x64\x72\x6d\x5f\x67\145\164\x5f\x75\163\145\162\x5f\x72\157\x6c\x65\x73", array_key_exists("\151\x64", $Lc) ? $Lc["\x69\x64"] : '');
            if (!(false !== $mU)) {
                goto Z0;
            }
            MO_Oauth_Debug::mo_oauth_log("\104\151\163\x63\x6f\x72\x64\40\122\x6f\154\x65\x73\x20\x3d\x3e\x20");
            MO_Oauth_Debug::mo_oauth_log($mU);
            $Lc["\162\x6f\154\x65\x73"] = $mU;
            Z0:
            if (!(!$VE && '' == $VE)) {
                goto bK;
            }
            do_action("\155\157\x5f\x6f\141\165\x74\150\x5f\141\x64\144\137\144\x69\163\137\x75\163\145\162\137\x73\x65\162\x76\x65\x72", get_current_user_id(), $q_, $Lc);
            bK:
            i8:
            if (!(isset($Eu["\163\145\156\144\137\x6e\x6f\156\x63\x65"]) && $Eu["\x73\x65\x6e\x64\137\x6e\x6f\156\x63\145"] === 1)) {
                goto d6;
            }
            if (!(isset($Lc["\x6e\x6f\156\143\145"]) && $Lc["\156\157\x6e\x63\x65"] != NULL)) {
                goto Pe;
            }
            if ($Qc->get_transient("\x6d\x6f\137\157\141\x75\164\x68\x5f\x6e\x6f\x6e\143\145\137" . $Lc["\x6e\157\x6e\143\145"])) {
                goto Ln;
            }
            $cJ = "\116\x6f\x6e\x63\145\40\x76\x65\162\151\146\x69\143\141\x74\x69\157\x6e\x20\151\163\x20\146\x61\151\154\145\x64\x2e\40\x50\154\145\141\163\x65\40\x63\x6f\156\164\x61\143\164\40\164\157\x20\171\157\x75\x72\x20\x61\144\x6d\x69\x6e\x69\163\164\162\141\164\x6f\162\56";
            $Qc->handle_error($cJ);
            MO_Oauth_Debug::mo_oauth_log($cJ);
            wp_die($cJ);
            goto xI;
            Ln:
            $Qc->delete_transient("\x6d\x6f\x5f\157\x61\x75\164\150\x5f\156\157\x6e\143\x65\x5f" . $Lc["\156\157\x6e\143\x65"]);
            xI:
            Pe:
            d6:
            $ZZ = [];
            $Lc = apply_filters("\155\x6f\x5f\157\141\x75\164\150\x5f\x66\x69\x6c\164\x65\x72\x5f\162\145\x73\157\x75\x72\143\x65\x5f\x6f\x77\x6e\x65\x72", $Lc);
            $Kh = $this->dropdownattrmapping('', $Lc, $ZZ);
            $Qc->mo_oauth_client_update_option("\155\x6f\x5f\157\x61\x75\x74\150\x5f\x61\x74\x74\x72\137\156\141\x6d\x65\x5f\x6c\x69\x73\x74" . $mu, $Kh);
            if (!($VE && '' !== $VE)) {
                goto uU;
            }
            $this->handle_group_test_conf($Lc, $Eu, $q_["\141\143\143\145\163\x73\x5f\164\x6f\x6b\145\x6e"], false, $VE);
            exit;
            uU:
            goto sd;
            GP:
            MO_Oauth_Debug::mo_oauth_log("\117\x70\145\x6e\111\x44\x20\x43\x6f\156\x6e\145\143\x74\40\146\154\x6f\167");
            $q_ = json_decode($this->oauth_handler->get_token($Eu["\141\143\143\145\163\x73\x74\157\x6b\x65\x6e\165\x72\154"], $Kl, $th, $ui), true);
            MO_Oauth_Debug::mo_oauth_log("\124\x6f\x6b\145\x6e\x20\x52\145\x73\x70\x6f\x6e\x73\x65\40\x3d\76\40");
            MO_Oauth_Debug::mo_oauth_log($q_);
            $cP = [];
            try {
                $gJ = apply_filters("\x6d\157\x5f\x6f\x61\165\164\150\137\160\162\145\x66\x65\162\137\151\144\137\x74\x6f\x6b\145\156", true);
                $cP = $this->resolve_and_get_oidc_response($q_, $gJ);
            } catch (\Exception $mG) {
                $Qc->handle_error($mG->getMessage());
                MO_Oauth_Debug::mo_oauth_log("\x49\x6e\x76\x61\154\x69\x64\x20\122\x65\163\x70\157\156\x73\x65\40\x72\145\x63\145\151\166\x65\x64\x2e");
                do_action("\155\x6f\137\x72\x65\x64\x69\x72\x65\x63\x74\x5f\x74\157\137\x63\x75\163\x74\157\x6d\x5f\145\162\x72\157\x72\x5f\x70\x61\x67\x65");
                wp_die("\111\x6e\x76\x61\x6c\x69\144\40\x52\145\163\160\157\156\163\145\x20\162\x65\143\x65\x69\166\145\144\56");
                exit;
            }
            if (!has_action("\155\157\x5f\x6f\x61\165\x74\150\137\163\141\x76\145\x5f\141\143\143\145\163\163\137\164\x6f\x6b\x65\156\x5f\151\x6e\x5f\x63\x6f\x6f\153\x69\145")) {
                goto ix;
            }
            do_action("\155\x6f\137\x6f\141\x75\164\x68\x5f\163\141\166\x65\x5f\141\143\143\145\x73\x73\x5f\164\x6f\153\145\x6e\x5f\151\x6e\x5f\x63\x6f\x6f\153\x69\x65", $q_["\141\x63\x63\145\x73\x73\137\164\x6f\x6b\x65\156"]);
            ix:
            MO_Oauth_Debug::mo_oauth_log("\111\x44\x20\124\x6f\x6b\145\x6e\40\162\145\143\x65\151\166\x65\x64\x20\123\x75\x63\143\145\x73\163\x66\x75\154\154\171");
            MO_Oauth_Debug::mo_oauth_log("\111\104\x20\x54\x6f\x6b\x65\156\40\x3d\76\x20");
            MO_Oauth_Debug::mo_oauth_log($cP);
            $Lc = $this->get_resource_owner_from_app($cP, $mu);
            MO_Oauth_Debug::mo_oauth_log("\x52\145\x73\157\x75\162\143\x65\x20\x4f\167\x6e\x65\x72\40\75\x3e\x20");
            MO_Oauth_Debug::mo_oauth_log($Lc);
            if (!(strpos($Xp->get_app_config("\x61\x75\164\x68\157\162\151\x7a\145\165\x72\154"), "\x74\167\151\164\143\150") !== false)) {
                goto SN;
            }
            $qt = apply_filters("\x6d\157\x5f\164\163\x6d\137\x67\145\x74\x5f\165\x73\145\162\137\163\x75\142\163\x63\x72\x69\160\x74\151\157\x6e", $Lc["\163\165\142"], $Eu["\x63\154\151\x65\x6e\164\x5f\151\x64"], $q_["\x61\143\143\145\x73\x73\137\164\x6f\x6b\145\156"]);
            if (!(false !== $qt)) {
                goto KV;
            }
            MO_Oauth_Debug::mo_oauth_log("\x54\167\151\x74\x63\150\40\x53\x75\x62\163\143\x72\x69\x70\164\x69\x6f\x6e\40\x3d\76\x20");
            MO_Oauth_Debug::mo_oauth_log($qt);
            $Lc["\x73\165\142\x73\143\162\151\x70\164\151\157\156"] = $qt;
            KV:
            SN:
            if (!($Xp->get_app_config("\141\x70\160\x49\x64") === "\x6b\x65\171\143\154\x6f\x61\x6b")) {
                goto V0;
            }
            $mS = apply_filters("\x6d\157\137\x6b\162\x6d\137\x67\x65\164\137\x75\x73\x65\x72\137\x72\157\x6c\145\x73", $Lc, $q_);
            if (!(false !== $mS)) {
                goto Zg;
            }
            $Lc["\x72\x6f\x6c\x65\163"] = $mS;
            Zg:
            V0:
            $Lc = apply_filters("\155\x6f\137\141\172\x75\x72\145\142\x32\x63\137\147\145\164\x5f\x75\x73\145\162\137\x67\162\x6f\165\160\x5f\x69\x64\x73", $Lc, $Eu);
            $rZ = apply_filters("\x6d\x6f\137\x74\x72\137\x61\146\x74\145\x72\x5f\x70\x72\157\146\151\x6c\x65\x5f\151\x6e\x66\x6f\x5f\x65\x78\x74\162\x61\143\x74\151\x6f\156\137\146\162\x6f\155\x5f\x74\x6f\153\145\156", $Lc);
            if (!($rZ != '' && is_array($rZ))) {
                goto LO;
            }
            $Lc = array_merge($Lc, $rZ);
            LO:
            if (!(isset($Eu["\x73\145\156\144\x5f\x6e\157\x6e\143\145"]) && $Eu["\x73\145\156\x64\x5f\x6e\x6f\x6e\143\145"] === 1)) {
                goto X2;
            }
            if (!(isset($Lc["\x6e\157\156\x63\x65"]) && $Lc["\x6e\x6f\x6e\143\145"] != NULL)) {
                goto fM;
            }
            if ($Qc->get_transient("\155\x6f\x5f\157\x61\165\x74\150\x5f\x6e\x6f\x6e\x63\x65\137" . $Lc["\156\157\x6e\143\145"])) {
                goto a0;
            }
            $cJ = "\116\x6f\156\143\x65\x20\166\x65\x72\x69\146\151\x63\x61\164\x69\x6f\156\x20\151\x73\40\146\141\151\x6c\x65\144\x2e\x20\120\154\x65\141\163\x65\40\x63\x6f\x6e\x74\x61\x63\164\x20\164\157\x20\x79\157\x75\162\x20\141\144\x6d\x69\x6e\151\163\x74\162\x61\x74\157\x72\56";
            $Qc->handle_error($cJ);
            MO_Oauth_Debug::mo_oauth_log($cJ);
            wp_die($cJ);
            goto rl;
            a0:
            $Qc->delete_transient("\x6d\x6f\x5f\157\x61\165\x74\150\137\x6e\157\156\143\145\x5f" . $Lc["\x6e\x6f\156\143\145"]);
            rl:
            fM:
            X2:
            $ZZ = [];
            $Lc = apply_filters("\155\x6f\137\157\141\165\164\150\x5f\146\x69\154\x74\145\x72\137\x72\145\163\157\165\x72\x63\x65\x5f\x6f\167\156\145\162", $Lc);
            $Kh = $this->dropdownattrmapping('', $Lc, $ZZ);
            $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\x6f\x61\165\164\x68\137\141\x74\164\x72\137\x6e\141\x6d\x65\x5f\154\151\163\x74" . $mu, $Kh);
            if (!($VE && '' !== $VE)) {
                goto me;
            }
            $q_["\162\145\146\x72\x65\x73\150\137\x74\x6f\153\x65\156"] = isset($q_["\x72\145\146\162\145\163\x68\x5f\164\157\x6b\x65\156"]) ? $q_["\x72\145\146\x72\x65\x73\x68\137\164\157\x6b\145\x6e"] : '';
            $_SESSION["\x70\162\157\x63\x6f\x72\145\137\162\145\146\162\145\163\150\137\x74\157\x6b\x65\x6e"] = $q_["\162\x65\x66\x72\x65\163\150\x5f\164\x6f\x6b\x65\156"];
            $IT = isset($q_["\x61\143\x63\x65\163\x73\x5f\x74\x6f\x6b\145\156"]) ? $q_["\x61\143\x63\145\163\163\x5f\164\157\153\x65\x6e"] : '';
            $this->handle_group_test_conf($Lc, $Eu, $IT, false, $VE);
            MO_Oauth_Debug::mo_oauth_log("\x41\164\x74\162\x69\x62\x75\x74\x65\40\x52\145\143\145\x69\166\x65\x64\40\x53\165\143\x63\x65\163\163\x66\165\154\154\171");
            exit;
            me:
            sd:
            if (!(isset($Eu["\147\x72\x6f\165\160\144\x65\164\x61\151\154\163\x75\x72\x6c"]) && !empty($Eu["\x67\x72\157\165\160\x64\x65\164\141\151\x6c\x73\165\162\x6c"]))) {
                goto Il;
            }
            $WM = true;
            if (!(isset($Lc["\x64\x61\164\x61"]["\162\157\x6c\x65\x73"]["\144\x69\x73\x74\162\151\143\164\x5f\141\144\155\151\156"]) && isset($Lc["\144\141\164\x61"]["\x72\157\x6c\145\163"]["\163\x63\150\157\x6f\x6c\137\141\x64\x6d\x69\156"]) && isset($Lc["\x64\141\164\x61"]["\x72\x6f\x6c\145\x73"]["\163\x74\141\146\146"]) && $Lc["\x52\157\x6c\145"] == "\123\x63\150\x6f\157\x6c\40\101\144\x6d\151\x6e\151\163\x74\162\141\x74\157\x72")) {
                goto qX;
            }
            MO_Oauth_Debug::mo_oauth_log("\125\x73\145\162\40\151\x73\x20\141\144\x6d\151\156\x20\x64\157\40\x6e\157\x74\x20\146\x65\x74\x63\x68\40\x74\150\x65\40\x67\162\x6f\x75\x70\x20\x75\x73\x65\162\x69\156\146\157\56");
            $WM = false;
            qX:
            $WM = apply_filters("\146\145\164\143\x68\x5f\x67\x72\157\x75\x70\x5f\x75\163\145\162\151\x6e\x66\157", $WM);
            if (!$WM) {
                goto qr;
            }
            $Lc = $this->handle_group_user_info($Lc, $Eu, $q_["\141\143\143\145\163\x73\137\x74\157\x6b\145\156"]);
            $Kh = $this->dropdownattrmapping('', $Lc, $ZZ);
            $Qc->mo_oauth_client_update_option("\x6d\x6f\137\157\x61\x75\x74\150\x5f\141\164\x74\x72\137\x6e\141\155\145\137\154\x69\163\164" . $mu, $Kh);
            MO_Oauth_Debug::mo_oauth_log("\x47\162\157\165\x70\x20\104\x65\x74\141\x69\x6c\163\x20\117\142\x74\141\x69\x6e\x65\144\x20\x3d\76\40");
            MO_Oauth_Debug::mo_oauth_log($Lc);
            qr:
            Il:
            MO_Oauth_Debug::mo_oauth_log("\106\145\x74\x63\x68\145\x64\x20\x72\145\x73\x6f\x75\x72\143\145\40\157\x77\156\x65\162\40\72\40" . json_encode($Lc));
            if (!has_filter("\x77\157\157\x63\x6f\155\155\x65\162\143\x65\137\143\150\145\143\x6b\157\165\x74\x5f\147\x65\x74\137\166\141\x6c\165\x65")) {
                goto Ql;
            }
            $Lc["\x61\x70\x70\x6e\141\x6d\145"] = $mu;
            Ql:
            do_action("\x6d\157\x5f\141\142\x72\137\x66\x69\154\164\145\162\x5f\154\157\147\x69\156", $Lc);
            $this->handle_sso($mu, $Eu, $Lc, $P2, $q_);
        } catch (Exception $mG) {
            $Qc->handle_error($mG->getMessage());
            MO_Oauth_Debug::mo_oauth_log($mG->getMessage());
            do_action("\x6d\x6f\137\x72\x65\144\151\162\145\x63\164\137\164\x6f\x5f\x63\x75\163\x74\x6f\155\x5f\x65\162\x72\157\x72\137\160\141\x67\145");
            exit(esc_html($mG->getMessage()));
        }
        goto ZV;
        cf:
        $PJ = new iMIS($this->oauth_handler, $this);
        $PJ->handle_refresh_token_flow();
        ZV:
    }
    public function dropdownattrmapping($N6, $Ww, $ZZ)
    {
        global $Qc;
        foreach ($Ww as $Rf => $OV) {
            if (is_array($OV)) {
                goto g8;
            }
            if (!empty($N6)) {
                goto re;
            }
            array_push($ZZ, $Rf);
            goto SB;
            re:
            array_push($ZZ, $N6 . "\56" . $Rf);
            SB:
            goto TC;
            g8:
            if (empty($N6)) {
                goto Fp;
            }
            $N6 .= "\56";
            Fp:
            $ZZ = $this->dropdownattrmapping($N6 . $Rf, $OV, $ZZ);
            $N6 = rtrim($N6, "\56");
            TC:
            dL:
        }
        ma:
        return $ZZ;
    }
    public function resolve_and_get_oidc_response($q_ = array(), $gJ = true)
    {
        if (!empty($q_)) {
            goto Kr;
        }
        throw new \Exception("\124\157\153\x65\x6e\40\x72\145\163\160\x6f\x6e\163\x65\x20\x69\163\40\145\155\x70\164\x79", "\151\156\x76\141\154\x69\144\x5f\x72\x65\x73\160\157\156\x73\x65");
        Kr:
        global $Qc;
        $GI = isset($q_["\151\x64\137\164\x6f\x6b\145\156"]) ? $q_["\151\x64\137\x74\157\x6b\145\x6e"] : false;
        $HS = isset($q_["\x61\x63\x63\145\x73\163\x5f\164\x6f\x6b\x65\x6e"]) ? $q_["\141\143\143\145\x73\x73\137\x74\157\153\145\156"] : false;
        $_SESSION["\x70\x72\157\x63\157\162\x65\137\x61\x63\x63\145\x73\x73\x5f\164\157\x6b\145\156"] = $HS;
        $ah = $gJ ? [$GI, $HS] : [$HS, $GI];
        foreach ($ah as $cP) {
            if (!$Qc->is_valid_jwt($cP)) {
                goto k_;
            }
            return $cP;
            k_:
            ih:
        }
        HC:
        MO_Oauth_Debug::mo_oauth_log("\116\145\x69\164\150\x65\162\x20\151\144\x5f\x74\x6f\x6b\x65\156\40\156\157\x72\40\x61\x63\x63\145\x73\x73\137\x74\157\x6b\145\156\x20\151\x73\x20\x61\x20\x76\x61\x6c\151\144\x20\x4a\x57\x54\56");
        throw new \Exception("\124\x6f\153\x65\x6e\x20\151\x73\x20\156\157\x74\x20\x61\40\x76\141\x6c\151\x64\x20\112\x57\x54\x2e");
    }
    public function handle_group_test_conf($Lc = array(), $Eu = array(), $HS = '', $t7 = false, $VE = false)
    {
        $this->render_test_config_output($Lc, false);
    }
    public function testattrmappingconfig($N6, $Ww)
    {
        foreach ($Ww as $Rf => $OV) {
            if (is_array($OV) || is_object($OV)) {
                goto ud;
            }
            echo "\x3c\164\162\x3e\x3c\x74\144\x3e";
            if (empty($N6)) {
                goto eJ;
            }
            echo esc_attr($N6) . "\x2e";
            eJ:
            echo esc_attr($Rf) . "\74\x2f\x74\144\76\x3c\x74\144\x3e" . esc_attr($OV) . "\74\x2f\x74\144\76\x3c\57\x74\162\x3e";
            goto ej;
            ud:
            if (empty($N6)) {
                goto xG;
            }
            $N6 .= "\56";
            xG:
            $this->testattrmappingconfig($N6 . $Rf, $OV);
            $N6 = rtrim($N6, "\x2e");
            ej:
            pD:
        }
        IH:
    }
    public function render_test_config_output($Lc, $t7 = false)
    {
        MO_Oauth_Debug::mo_oauth_log("\124\x68\151\x73\40\151\163\x20\164\145\x73\164\x20\143\x6f\156\146\151\147\165\162\x61\164\x69\157\x6e\x20\x66\x6c\x6f\167\40\x3d\x3e\40");
        echo "\x3c\x64\x69\x76\40\163\164\171\154\145\75\x22\146\x6f\x6e\164\x2d\146\x61\x6d\x69\x6c\x79\x3a\x43\141\154\x69\142\162\151\x3b\x70\141\144\144\x69\x6e\x67\x3a\60\x20\63\x25\x3b\42\x3e";
        echo "\74\163\164\171\x6c\x65\x3e\40\56\x6d\x6f\x2d\157\x61\165\x74\x68\x2d\x74\x65\163\x74\55\143\157\x6e\x66\151\x67\x2d\x74\141\x62\x6c\x65\173\x62\157\x72\x64\145\x72\x2d\x63\x6f\154\154\x61\160\163\145\x3a\143\157\x6c\x6c\x61\x70\163\145\73\175\x20\x2e\x6d\x6f\55\157\141\165\x74\150\55\164\x65\163\x74\55\x63\x6f\156\x66\151\147\55\x74\141\x62\154\x65\x20\164\150\x20\173\142\141\143\x6b\147\x72\157\x75\x6e\144\x2d\143\x6f\154\x6f\162\x3a\40\x23\145\145\145\x3b\40\164\145\x78\x74\55\141\x6c\x69\147\x6e\72\x20\x63\145\156\x74\x65\x72\x3b\x20\160\141\144\x64\x69\156\x67\x3a\x20\x38\160\170\73\40\142\157\162\x64\145\x72\55\x77\151\x64\x74\150\x3a\x31\160\170\73\40\x62\x6f\162\144\145\162\55\x73\164\171\x6c\x65\x3a\163\157\x6c\x69\144\73\40\x62\x6f\x72\x64\145\x72\x2d\x63\157\x6c\157\162\72\43\62\x31\x32\61\62\61\73\175\x20\56\x6d\x6f\55\x6f\x61\x75\164\x68\55\x74\x65\163\164\x2d\x63\157\156\146\x69\x67\x2d\164\x61\142\154\x65\40\x74\162\72\x6e\x74\150\55\x63\150\x69\154\x64\x28\x6f\144\144\51\x20\173\x62\x61\x63\x6b\147\x72\157\165\x6e\x64\x2d\x63\157\154\157\x72\72\x20\x23\146\62\146\62\146\62\73\x7d\40\56\155\157\x2d\157\x61\x75\164\150\55\164\145\163\x74\x2d\x63\157\x6e\x66\x69\x67\55\164\x61\x62\x6c\x65\x20\x74\x64\x7b\x70\x61\144\x64\x69\156\147\x3a\70\x70\170\73\142\x6f\162\144\145\x72\x2d\167\151\x64\164\x68\72\x31\160\170\73\x20\x62\157\162\144\x65\162\55\x73\x74\x79\x6c\x65\72\163\157\x6c\151\144\x3b\x20\x62\x6f\162\144\x65\162\55\x63\x6f\x6c\157\162\x3a\x23\62\61\x32\x31\62\x31\73\x7d\74\57\163\x74\x79\154\x65\x3e";
        echo "\74\150\62\76";
        echo $t7 ? "\107\162\157\x75\160\40\111\156\146\x6f" : "\124\145\163\x74\40\103\157\156\146\x69\x67\x75\x72\x61\164\x69\x6f\156";
        echo "\x3c\x2f\150\62\76\74\164\x61\x62\154\145\x20\143\154\141\163\x73\75\x22\155\157\x2d\x6f\141\165\x74\x68\x2d\x74\145\163\x74\x2d\x63\157\156\146\x69\147\x2d\x74\x61\142\154\x65\x22\x3e\x3c\x74\x72\76\74\x74\150\x3e\x41\164\164\162\151\142\165\x74\145\x20\x4e\x61\155\x65\74\x2f\164\x68\76\x3c\x74\150\x3e\101\164\x74\x72\x69\142\x75\x74\x65\x20\x56\x61\x6c\x75\145\x3c\57\164\x68\76\x3c\57\x74\162\76";
        $this->testattrmappingconfig('', $Lc);
        echo "\74\57\x74\141\x62\x6c\x65\x3e";
        if ($t7) {
            goto tP;
        }
        echo "\74\x64\151\166\40\x73\164\171\154\x65\x3d\x22\x70\x61\x64\x64\x69\x6e\x67\72\x20\x31\x30\160\x78\73\42\76\74\57\144\x69\x76\76\74\x69\x6e\160\x75\x74\x20\x73\164\171\154\x65\75\42\x70\141\x64\x64\151\x6e\147\72\x31\45\73\x77\x69\x64\164\150\72\x31\x30\x30\x70\x78\x3b\142\x61\143\x6b\147\162\x6f\x75\x6e\144\x3a\40\43\x30\60\71\x31\x43\104\40\156\157\156\x65\40\x72\x65\160\145\141\x74\x20\163\x63\x72\x6f\x6c\x6c\x20\60\x25\40\60\x25\x3b\143\x75\162\x73\157\162\x3a\x20\160\x6f\x69\x6e\x74\x65\x72\73\146\x6f\x6e\x74\55\x73\x69\x7a\x65\x3a\x31\x35\160\170\73\x62\157\162\x64\145\162\55\167\x69\144\x74\150\72\40\61\160\x78\x3b\142\x6f\x72\x64\145\x72\x2d\x73\x74\171\154\145\72\40\163\x6f\x6c\151\x64\x3b\x62\x6f\162\x64\145\162\x2d\162\x61\x64\151\165\x73\72\x20\x33\x70\x78\73\x77\150\151\x74\145\x2d\163\160\141\143\x65\72\x20\x6e\x6f\x77\x72\141\160\x3b\x62\x6f\x78\55\x73\x69\172\151\156\x67\72\x20\x62\157\162\144\x65\x72\x2d\142\x6f\x78\73\142\x6f\x72\x64\145\162\x2d\143\x6f\x6c\x6f\x72\72\x20\43\60\x30\x37\63\x41\x41\x3b\142\x6f\170\55\163\x68\141\144\x6f\x77\x3a\x20\60\160\x78\x20\x31\x70\170\x20\x30\160\170\x20\x72\x67\x62\141\50\61\62\60\x2c\x20\x32\x30\60\54\x20\62\63\60\54\x20\60\56\x36\51\x20\x69\156\x73\x65\x74\x3b\143\157\154\x6f\x72\72\40\43\106\x46\x46\x3b\42\164\171\160\x65\75\42\x62\165\164\164\157\156\x22\x20\166\x61\x6c\165\x65\75\42\x44\x6f\x6e\x65\42\40\x6f\156\103\x6c\151\x63\x6b\75\42\x73\x65\154\146\x2e\x63\x6c\x6f\163\145\x28\x29\73\42\x3e\x3c\x2f\x64\151\x76\76";
        tP:
    }
    public function handle_sso($mu, $Eu, $Lc, $P2, $q_, $aB = false)
    {
        MO_Oauth_Debug::mo_oauth_log("\123\123\x4f\40\x68\141\x6e\x64\x6c\151\156\147\x20\x66\x6c\157\x77");
        global $Qc;
        if (!(get_class($this) === "\115\157\117\141\x75\164\150\103\154\151\145\156\164\x5c\x4c\x6f\x67\x69\156\x48\x61\156\144\154\x65\162" && $Qc->check_versi(1))) {
            goto Gc;
        }
        $kk = new InstanceHelper();
        $Ed = $kk->get_login_handler_instance();
        $Ed->handle_sso($mu, $Eu, $Lc, $P2, $q_, $aB);
        Gc:
        $iY = isset($Eu["\x6e\141\155\x65\x5f\141\x74\164\162"]) ? $Eu["\156\x61\155\145\x5f\x61\164\x74\162"] : '';
        $up = isset($Eu["\145\155\x61\x69\x6c\137\x61\164\164\x72"]) ? $Eu["\145\x6d\x61\151\x6c\x5f\x61\x74\164\x72"] : '';
        $Rd = $Qc->getnestedattribute($Lc, $up);
        $ee = $Qc->getnestedattribute($Lc, $iY);
        if (!empty($Rd)) {
            goto Ak;
        }
        MO_Oauth_Debug::mo_oauth_log("\105\155\x61\151\x6c\x20\141\144\144\162\x65\x73\x73\x20\156\x6f\164\40\162\x65\x63\145\151\166\145\144\56\x20\x43\150\145\143\153\40\171\x6f\165\162\40\101\x74\164\x72\x69\142\165\x74\145\40\x4d\x61\x70\160\x69\156\x67\x20\143\x6f\x6e\x66\x69\147\165\x72\141\164\151\157\x6e\x2e");
        $Qc->handle_error("\x45\x6d\141\151\154\40\141\x64\144\x72\145\163\x73\x20\156\157\x74\x20\x72\145\143\145\151\166\x65\144\56\x20\x43\x68\x65\143\153\40\171\157\165\162\x20\74\163\164\162\157\156\x67\76\x41\164\x74\162\x69\x62\165\164\x65\40\x4d\141\160\x70\x69\156\x67\74\57\x73\164\x72\157\x6e\x67\76\x20\x63\x6f\x6e\x66\151\x67\x75\x72\x61\x74\x69\x6f\x6e\x2e");
        wp_die("\105\x6d\x61\x69\x6c\x20\141\x64\144\162\x65\x73\163\40\x6e\x6f\164\40\x72\145\x63\x65\151\166\145\x64\56\x20\103\150\x65\143\153\x20\171\x6f\x75\162\x20\74\163\x74\x72\x6f\x6e\x67\76\x41\164\x74\162\151\x62\x75\x74\x65\40\115\x61\x70\160\x69\156\147\74\x2f\163\164\x72\157\156\x67\76\x20\143\157\156\146\x69\x67\x75\x72\141\164\151\157\x6e\56");
        Ak:
        if (!(false === strpos($Rd, "\100"))) {
            goto n1;
        }
        MO_Oauth_Debug::mo_oauth_log("\115\x61\160\160\145\x64\x20\x45\x6d\141\151\154\40\x61\164\x74\162\151\142\165\x74\145\x20\x64\x6f\145\x73\40\x6e\157\164\40\x63\x6f\156\164\141\151\x6e\40\166\141\x6c\x69\x64\40\145\x6d\x61\151\154\56");
        $Qc->handle_error("\x4d\x61\160\160\x65\x64\40\105\155\141\x69\154\x20\x61\164\x74\162\x69\142\165\164\145\x20\x64\x6f\x65\163\x20\156\x6f\164\40\x63\157\156\x74\x61\151\x6e\x20\x76\141\x6c\x69\144\x20\x65\155\x61\x69\154\x2e");
        wp_die("\115\x61\160\x70\x65\144\40\x45\155\141\151\154\x20\x61\164\x74\x72\x69\142\165\x74\145\x20\x64\x6f\x65\163\x20\156\x6f\164\x20\143\157\x6e\164\x61\x69\156\40\x76\141\x6c\151\x64\x20\x65\155\141\x69\154\56");
        n1:
        $user = get_user_by("\154\157\x67\151\156", $Rd);
        if ($user) {
            goto f4;
        }
        $user = get_user_by("\145\155\x61\x69\x6c", $Rd);
        f4:
        if ($user) {
            goto SI;
        }
        $Ec = 0;
        if ($Qc->mo_oauth_hbca_xyake()) {
            goto bz;
        }
        $user = $Qc->mo_oauth_hjsguh_kiishuyauh878gs($Rd, $ee);
        goto eK;
        bz:
        if ($Qc->mo_oauth_client_get_option("\x6d\157\137\x6f\x61\165\x74\150\137\146\x6c\x61\x67") !== true) {
            goto p9;
        }
        $si = base64_decode("\120\x47\x52\160\144\151\x42\172\x64\110\x6c\163\132\124\x30\x6e\144\x47\x56\x34\144\103\x31\x68\142\x47\154\156\142\x6a\160\152\x5a\127\65\60\132\x58\x49\x37\112\172\64\x38\131\152\x35\x56\143\62\x56\171\x49\105\106\x6a\x59\62\71\61\142\x6e\121\x67\x5a\107\x39\154\x63\171\x42\165\x62\x33\121\x67\x5a\x58\x68\x70\x63\x33\x51\165\120\103\x39\x69\x50\x6a\x77\x76\132\x47\154\x32\x50\152\170\x69\143\x6a\64\70\143\x32\61\150\142\107\x77\53\x56\107\x68\x70\143\171\x42\x32\x5a\x58\112\x7a\141\x57\71\x75\x49\x48\x4e\x31\x63\x48\x42\166\x63\x6e\122\172\x49\105\x46\61\x64\x47\x38\x67\121\63\112\x6c\131\x58\x52\x6c\111\106\126\172\x5a\130\x49\x67\132\x6d\x56\x68\144\110\126\x79\x5a\123\x42\61\x63\x48\122\x76\111\104\x45\167\111\x46\126\172\x5a\x58\x4a\172\114\x69\102\x51\x62\x47\126\150\143\62\x55\x67\x64\x58\102\x6e\x63\x6d\x46\153\132\x53\102\60\142\171\102\x30\141\107\125\x67\141\107\x6c\156\141\x47\x56\171\x49\110\x5a\x6c\143\x6e\116\x70\x62\62\64\147\142\x32\131\147\x64\x47\150\x6c\111\110\x42\163\x64\127\144\160\x62\x69\x42\60\142\171\x42\154\x62\x6d\x46\151\x62\x47\x55\147\x59\130\126\x30\142\x79\102\152\143\x6d\126\150\x64\x47\125\147\144\x58\116\154\143\151\x42\x6d\x62\x33\111\x67\144\127\65\163\x61\127\x31\x70\144\107\x56\x6b\x49\x48\126\x7a\x5a\130\x4a\172\111\107\x39\171\111\107\x46\153\x5a\103\x42\x31\x63\x32\x56\171\111\107\61\150\x62\x6e\x56\x68\x62\x47\170\x35\x4c\152\x77\166\143\62\61\150\x62\x47\167\x2b");
        $Qc->handle_error($si);
        MO_Oauth_Debug::mo_oauth_log($si);
        wp_die($si);
        goto gU;
        p9:
        $user = $Qc->mo_oauth_jhuyn_jgsukaj($Rd, $ee);
        gU:
        eK:
        goto e2;
        SI:
        $Ec = $user->ID;
        e2:
        if (!$user) {
            goto ja;
        }
        wp_set_current_user($user->ID);
        MO_Oauth_Debug::mo_oauth_log("\125\x73\145\x72\40\106\x6f\165\156\x64");
        $lE = false;
        $lE = apply_filters("\x6d\x6f\137\x72\x65\155\145\x6d\x62\145\162\x5f\155\x65", $lE);
        if (!$lE) {
            goto Eu;
        }
        MO_Oauth_Debug::mo_oauth_log("\x52\x65\155\145\155\142\145\x72\x20\101\144\x64\157\156\x20\x61\143\x74\x69\166\141\164\145\144");
        Eu:
        wp_set_auth_cookie($user->ID, $lE);
        MO_Oauth_Debug::mo_oauth_log("\125\x73\x65\x72\x20\143\x6f\x6f\153\151\145\40\x73\x65\x74");
        $user = get_user_by("\111\104", $user->ID);
        do_action("\167\x70\137\x6c\157\x67\151\x6e", $user->user_login, $user);
        wp_safe_redirect(home_url());
        MO_Oauth_Debug::mo_oauth_log("\x55\163\x65\x72\40\122\145\x64\x69\162\145\143\164\x65\144\x20\164\x6f\40\x68\x6f\155\145\40\165\x72\x6c");
        exit;
        ja:
    }
    public function get_resource_owner_from_app($GI, $wc)
    {
        return $this->oauth_handler->get_resource_owner_from_id_token($GI);
    }
}
