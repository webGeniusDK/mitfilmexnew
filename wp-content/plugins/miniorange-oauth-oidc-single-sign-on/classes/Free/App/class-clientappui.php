<?php


namespace MoOauthClient\Free;

use MoOauthClient\AppUI;
use MoOauthClient\App\UpdateAppUI;
use MoOauthClient\AppGuider;
use MoOauthClient\Base\InstanceHelper;
class ClientAppUI
{
    private $common_app_ui;
    public function __construct()
    {
        $kk = new InstanceHelper();
        $this->common_app_ui = $kk->get_appui_instance();
    }
    public function render_free_ui()
    {
        global $Qc;
        $vV = $Qc->get_plugin_config()->get_current_config();
        $br = "\144\151\x73\x61\x62\154\145\144";
        $br = $Qc->mo_oauth_aemoutcrahsaphtn();
        $kA = $this->common_app_ui->get_apps_list();
        if (!($br == "\x64\x69\163\x61\142\154\145\x64")) {
            goto Zk;
        }
        if (!(isset($_GET["\141\143\164\x69\x6f\x6e"]) && "\x64\145\154\145\x74\x65" === sanitize_text_field(wp_unslash($_GET["\x61\143\x74\x69\x6f\156"])))) {
            goto GZ;
        }
        if (!(isset($_GET["\141\160\160"]) && check_admin_referer("\x6d\x6f\137\157\141\x75\164\150\x5f\144\x65\x6c\x65\164\145\x5f" . sanitize_text_field(wp_unslash($_GET["\141\x70\x70"]))))) {
            goto pX;
        }
        $this->common_app_ui->delete_app(sanitize_text_field(wp_unslash($_GET["\141\x70\160"])));
        return;
        pX:
        GZ:
        Zk:
        if (!(isset($_GET["\141\x63\x74\151\x6f\156"]) && "\151\156\163\164\162\165\x63\x74\151\x6f\156\163" === $_GET["\x61\143\x74\151\x6f\x6e"] || isset($_GET["\x73\150\157\x77"]) && "\x69\x6e\x73\x74\162\x75\143\x74\x69\157\156\x73" === $_GET["\x73\150\157\167"])) {
            goto ks;
        }
        if (!(isset($_GET["\x61\160\x70\x49\144"]) && isset($_GET["\146\x6f\162"]))) {
            goto He;
        }
        $mA = new AppGuider($_GET["\x61\x70\x70\x49\144"], $_GET["\146\x6f\x72"]);
        $mA->show_guide();
        He:
        if (!(isset($_GET["\163\150\x6f\167"]) && "\x69\x6e\x73\164\162\165\143\x74\x69\157\x6e\x73" === $_GET["\163\x68\157\x77"])) {
            goto cF;
        }
        $mA = new AppGuider($_GET["\x61\x70\x70\x49\x64"]);
        $mA->show_guide();
        $this->common_app_ui->add_app_ui();
        return;
        cF:
        ks:
        if (!(isset($_GET["\x61\143\x74\x69\x6f\x6e"]) && "\141\144\x64" === $_GET["\x61\x63\164\151\157\x6e"])) {
            goto vJ;
        }
        $this->common_app_ui->add_app_ui();
        return;
        vJ:
        if (!(isset($_GET["\141\x63\x74\151\x6f\x6e"]) && "\165\x70\x64\141\164\x65" === $_GET["\x61\x63\x74\151\157\156"])) {
            goto YY;
        }
        if (!isset($_GET["\141\x70\160"])) {
            goto Al;
        }
        $ec = $this->common_app_ui->get_app_by_name($_GET["\x61\x70\160"]);
        new UpdateAppUI($_GET["\x61\x70\x70"], $ec);
        return;
        Al:
        YY:
        if (!(isset($_GET["\141\143\x74\x69\x6f\156"]) && "\x61\144\x64\137\156\145\167" === $_GET["\x61\143\164\x69\157\x6e"])) {
            goto vh;
        }
        $this->common_app_ui->add_app_ui();
        return;
        vh:
        if (!(is_array($kA) && count($kA) > 0)) {
            goto pK;
        }
        $this->common_app_ui->show_apps_list_page();
        return;
        pK:
        $this->common_app_ui->add_app_ui();
    }
}
