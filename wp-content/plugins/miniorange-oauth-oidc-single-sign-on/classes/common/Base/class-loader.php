<?php


namespace MoOauthClient\Base;

use MoOauthClient\Licensing;
use MoOauthClient\MoAddons;
use MoOauthClient\Base\InstanceHelper;
class Loader
{
    private $instance_helper;
    public function __construct()
    {
        add_action("\141\144\x6d\151\x6e\137\145\156\161\165\145\165\145\137\x73\143\x72\151\x70\164\x73", array($this, "\160\x6c\x75\147\151\x6e\x5f\x73\145\164\x74\151\x6e\147\x73\x5f\163\x74\x79\x6c\145"));
        add_action("\141\144\x6d\x69\x6e\x5f\x65\x6e\161\x75\x65\165\x65\137\x73\143\x72\x69\x70\x74\163", array($this, "\160\x6c\165\147\151\156\137\x73\x65\164\164\151\156\147\163\x5f\x73\x63\x72\x69\x70\164"));
        $this->instance_helper = new InstanceHelper();
    }
    public function plugin_settings_style()
    {
        wp_enqueue_style("\155\157\x5f\x6f\141\165\164\150\x5f\x61\x64\155\x69\156\x5f\x73\145\164\x74\x69\156\147\x73\137\x73\164\171\154\145", MOC_URL . "\162\145\163\157\165\x72\143\145\x73\57\143\163\163\57\163\164\171\x6c\x65\x5f\x73\x65\x74\164\x69\156\147\x73\56\143\x73\x73", array(), $s3 = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $We = false);
        wp_enqueue_style("\x6d\x6f\137\157\141\x75\164\x68\x5f\141\144\x6d\x69\156\x5f\163\x65\x74\164\x69\156\x67\163\137\x70\150\x6f\156\x65\137\x73\x74\x79\154\x65", MOC_URL . "\162\x65\163\157\165\162\x63\145\163\x2f\x63\163\x73\x2f\x70\x68\x6f\x6e\x65\56\143\x73\x73", array(), $s3 = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $We = false);
        wp_enqueue_style("\155\157\137\x6f\x61\165\x74\x68\x5f\x61\144\x6d\x69\x6e\x5f\163\145\164\164\x69\156\147\163\137\144\141\164\141\x74\141\x62\154\145", MOC_URL . "\x72\145\x73\x6f\165\162\143\x65\x73\57\x63\163\163\x2f\x6a\161\165\145\162\x79\56\144\141\164\141\x54\141\x62\x6c\x65\x73\56\155\x69\x6e\x2e\143\163\x73", array(), $s3 = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $We = false);
        wp_enqueue_style("\x6d\x6f\x2d\167\160\x2d\142\x6f\157\x74\x73\164\162\141\160\55\163\x6f\x63\x69\x61\x6c", MOC_URL . "\162\145\x73\157\165\x72\x63\x65\x73\57\143\x73\163\57\x62\157\x6f\164\x73\164\x72\x61\x70\55\x73\x6f\x63\x69\x61\154\56\143\163\163", array(), $s3 = null, $We = false);
        wp_enqueue_style("\x6d\x6f\x2d\167\160\55\142\157\157\x74\163\x74\x72\141\x70\x2d\155\x61\x69\156", MOC_URL . "\162\x65\x73\157\x75\162\x63\145\x73\57\143\163\x73\57\142\x6f\x6f\164\x73\x74\x72\141\160\x2e\155\x69\x6e\x2d\160\162\145\x76\151\145\x77\x2e\143\163\163", array(), $s3 = null, $We = false);
        wp_enqueue_style("\x6d\157\x2d\x77\x70\55\146\157\156\164\55\141\167\145\x73\x6f\x6d\x65", MOC_URL . "\x72\145\x73\x6f\x75\x72\x63\x65\163\x2f\143\x73\x73\x2f\146\157\156\164\55\141\167\145\163\157\155\145\56\x6d\151\156\56\143\163\163", array(), $s3 = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $We = false);
        if (!(isset($_REQUEST["\164\x61\142"]) && "\154\151\143\145\x6e\x73\151\156\147" === $_REQUEST["\164\141\x62"])) {
            goto Ag;
        }
        wp_enqueue_style("\155\x6f\137\x6f\141\165\x74\150\137\x62\x6f\157\164\163\164\x72\x61\x70\x5f\x63\x73\x73", MOC_URL . "\x72\145\x73\x6f\x75\x72\x63\x65\163\x2f\x63\163\x73\57\142\x6f\x6f\164\x73\164\162\x61\160\57\x62\157\x6f\164\163\x74\x72\x61\160\56\155\151\x6e\x2e\143\163\163", array(), $s3 = null, $We = false);
        wp_enqueue_style("\155\x6f\x5f\x6f\141\165\164\150\x5f\154\x69\143\x65\156\163\x65\137\160\x61\x67\145\137\x73\x74\171\154\145", MOC_URL . "\x72\x65\x73\x6f\x75\162\143\145\163\x2f\x63\163\x73\x2f\x6d\157\55\157\141\165\x74\x68\x2d\x6c\151\x63\145\156\x73\151\156\147\56\143\x73\x73", array(), $s3 = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $We = false);
        Ag:
    }
    public function plugin_settings_script()
    {
        wp_enqueue_script("\x6d\157\137\157\141\165\164\150\x5f\x61\x64\155\x69\156\137\163\145\x74\164\151\156\x67\x73\x5f\x73\143\162\151\160\164", MOC_URL . "\x72\x65\x73\157\x75\x72\x63\145\x73\x2f\x6a\x73\57\x73\145\x74\164\x69\156\x67\x73\56\152\163", array(), $s3 = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $We = false);
        wp_enqueue_script("\155\x6f\x5f\157\141\165\x74\150\137\141\x64\155\x69\156\x5f\163\x65\164\164\151\x6e\x67\163\137\160\x68\x6f\156\145\137\163\x63\162\151\x70\x74", MOC_URL . "\162\145\x73\157\165\x72\x63\x65\x73\x2f\152\x73\57\160\x68\x6f\156\145\x2e\x6a\163", array(), $s3 = null, $We = false);
        wp_enqueue_script("\x6d\x6f\x5f\x6f\x61\165\x74\x68\137\141\144\x6d\151\156\x5f\163\145\x74\x74\151\156\147\x73\137\144\x61\164\141\164\x61\142\154\145", MOC_URL . "\162\145\163\157\165\162\x63\x65\163\57\x6a\x73\57\x6a\161\165\145\x72\x79\56\x64\x61\164\x61\x54\x61\x62\154\x65\163\x2e\155\x69\x6e\56\x6a\x73", array(), $s3 = MO_OAUTH_PREMIUM_CSS_JS_VERSION, $We = false);
        if (!(isset($_REQUEST["\164\141\x62"]) && "\154\x69\143\x65\x6e\163\x69\x6e\x67" === $_REQUEST["\164\x61\x62"])) {
            goto WB;
        }
        wp_enqueue_script("\155\x6f\x5f\x6f\x61\x75\x74\x68\x5f\155\x6f\x64\x65\162\x6e\151\172\162\x5f\163\x63\x72\x69\160\164", MOC_URL . "\x72\x65\163\157\x75\x72\x63\x65\x73\x2f\x6a\x73\x2f\x6d\157\x64\x65\162\x6e\151\x7a\x72\x2e\152\x73", array(), $s3 = null, $We = true);
        wp_enqueue_script("\155\157\x5f\x6f\141\x75\164\150\137\160\x6f\160\x6f\166\x65\x72\x5f\163\x63\x72\151\x70\164", MOC_URL . "\x72\145\163\157\x75\162\x63\145\163\57\152\x73\57\142\157\157\164\x73\x74\x72\141\x70\57\160\157\x70\x70\x65\162\x2e\155\x69\156\x2e\x6a\x73", array(), $s3 = null, $We = true);
        wp_enqueue_script("\x6d\157\x5f\157\x61\x75\x74\150\x5f\x62\157\157\x74\x73\x74\x72\141\x70\137\163\x63\162\x69\x70\164", MOC_URL . "\162\x65\163\x6f\165\162\143\145\x73\x2f\x6a\163\x2f\142\x6f\157\x74\x73\164\162\x61\x70\x2f\x62\x6f\157\164\x73\164\x72\141\160\56\155\151\156\x2e\x6a\x73", array(), $s3 = null, $We = true);
        WB:
    }
    public function load_current_tab($CY)
    {
        global $Qc;
        $FZ = 0 === $Qc->get_versi();
        $f8 = false;
        if (!($CY == '' && $Qc->mo_oauth_aemoutcrahsaphtn() == "\x65\x6e\x61\142\x6c\x65\x64")) {
            goto zM;
        }
        $CY = "\x61\x63\143\157\165\156\164";
        zM:
        if ($FZ) {
            goto up;
        }
        $f8 = $Qc->mo_oauth_client_get_option("\155\157\x5f\157\141\165\x74\150\x5f\x63\x6c\151\x65\x6e\164\x5f\154\157\141\x64\137\x61\156\x61\x6c\x79\164\151\x63\163");
        $f8 = boolval($f8) ? boolval($f8) : false;
        $FZ = $Qc->check_versi(1) && $Qc->mo_oauth_is_clv();
        up:
        if ("\x61\143\143\x6f\165\x6e\x74" === $CY || !$FZ) {
            goto c1;
        }
        if ("\x63\165\x73\x74\157\x6d\151\172\x61\x74\x69\x6f\x6e" === $CY && $FZ) {
            goto bM;
        }
        if ("\x73\151\x67\x6e\x69\x6e\x73\145\x74\x74\x69\x6e\x67\163" === $CY && $FZ) {
            goto D3;
        }
        if ("\163\x75\x62\163\151\164\x65\163\x65\164\164\151\156\x67\163" === $CY && $FZ) {
            goto MH;
        }
        if ($f8 && "\141\x6e\141\154\x79\164\151\143\163" === $CY && $FZ) {
            goto WR;
        }
        if ("\154\x69\143\145\156\x73\x69\x6e\147" === $CY) {
            goto t3;
        }
        if ("\162\x65\161\165\145\x73\164\x66\x6f\162\x64\145\x6d\x6f" === $CY && $FZ) {
            goto XB;
        }
        if ("\141\144\x64\157\156\x73" === $CY) {
            goto YD;
        }
        $this->instance_helper->get_clientappui_instance()->render_free_ui();
        goto YQ;
        c1:
        $bV = $this->instance_helper->get_accounts_instance();
        if ($Qc->mo_oauth_client_get_option("\166\145\162\x69\146\171\x5f\x63\x75\163\x74\x6f\x6d\145\162") === "\x74\x72\165\x65") {
            goto Q9;
        }
        if (trim($Qc->mo_oauth_client_get_option("\155\157\x5f\157\x61\165\x74\x68\x5f\x61\144\x6d\x69\x6e\x5f\x65\155\141\151\x6c")) !== '' && trim($Qc->mo_oauth_client_get_option("\155\157\137\x6f\141\165\164\150\x5f\x61\144\x6d\x69\156\x5f\x61\x70\151\137\x6b\145\171")) === '' && $Qc->mo_oauth_client_get_option("\156\145\x77\137\x72\145\147\151\163\x74\162\141\164\x69\157\x6e") !== "\164\x72\165\x65") {
            goto sN;
        }
        if (!$Qc->mo_oauth_is_clv() && $Qc->check_versi(1) && $Qc->mo_oauth_is_customer_registered()) {
            goto Sw;
        }
        $bV->register();
        goto q2;
        Q9:
        $bV->verify_password_ui();
        goto q2;
        sN:
        $bV->verify_password_ui();
        goto q2;
        Sw:
        $bV->mo_oauth_lp();
        q2:
        goto YQ;
        bM:
        $this->instance_helper->get_customization_instance()->render_free_ui();
        goto YQ;
        D3:
        $this->instance_helper->get_sign_in_settings_instance()->render_free_ui();
        goto YQ;
        MH:
        $this->instance_helper->get_subsite_settings()->render_ui();
        goto YQ;
        WR:
        $this->instance_helper->get_user_analytics()->render_ui();
        goto YQ;
        t3:
        (new Licensing())->show_licensing_page();
        goto YQ;
        XB:
        $this->instance_helper->get_requestdemo_instance()->render_free_ui();
        goto YQ;
        YD:
        (new MoAddons())->addons_page();
        YQ:
    }
}
