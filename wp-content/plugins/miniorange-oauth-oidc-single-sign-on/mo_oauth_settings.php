<?php
/**
 * Plugin Name: OAuth Single Sign On - SSO (OAuth client)
 * Plugin URI: http://miniorange.com
 * Description: This plugin enables login to your WordPress site using OAuth apps like Google, Facebook, EVE Online and other.
 * Version: 28.5.7
 * Author: miniOrange
 * Author URI: https://www.miniorange.com
 * License: miniOrange
 * License URI: https://miniorange.com/usecases/miniOrange_User_Agreement.pdf
 */


require "\137\141\x75\164\x6f\x6c\x6f\141\x64\56\160\150\x70";
require_once "\155\157\55\157\141\165\x74\150\x2d\x63\154\151\x65\156\x74\x2d\x70\154\x75\x67\151\156\55\166\145\x72\163\x69\x6f\156\55\x75\x70\144\x61\164\145\56\160\x68\160";
require_once \Mo_OAuth_Client_Files::LICENSE_AUTOLOADER;
define("\115\117\137\117\x41\x55\124\110\x5f\x50\122\x45\x4d\x49\x55\x4d\137\x43\x53\x53\x5f\112\x53\x5f\x56\x45\122\123\x49\x4f\x4e", mo_oauth_client_options_plugin_constants::Version);
use MoOauthClient\Base\BaseStructure;
use MoOauthClient\MOUtils;
use MoOauthClient\GrantTypes\JWTUtils;
use MoOauthClient\Base\InstanceHelper;
use MoOauthClient\MoOauthClientWidget;
use MoOauthClient\Free\MOCVisualTour;
use MoOauthClient\Free\CustomizationSettings;
use MoOauthClient\LoginHandler;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Library;
global $Qc;
$kk = new InstanceHelper();
$Qc = $kk->get_utils_instance();
$vV = $Qc->get_plugin_config()->get_current_config();
$Sp = $kk->get_settings_instance();
$bD = new BaseStructure();
$Ed = $kk->get_login_handler_instance();
$pTx = new CustomizationSettings();
$pTx = $pTx->mo_oauth_custom_icons_intiater();
$SNQ = new Mo_License_Library();
function register_mo_oauth_widget()
{
    register_widget("\134\x4d\157\117\141\165\164\x68\103\154\151\x65\156\x74\134\x4d\x6f\x4f\141\165\164\150\x43\154\151\145\156\x74\x57\151\144\147\145\x74");
}
function mo_oauth_shortcode_login($hxt)
{
    global $Qc;
    $uyK = new MoOauthClientWidget();
    if ($Qc->check_versi(4) && $Qc->mo_oauth_client_get_option("\x6d\157\x5f\x6f\x61\x75\x74\x68\137\x61\143\x74\x69\166\x61\164\145\137\163\151\156\x67\154\x65\137\x6c\x6f\x67\x69\x6e\137\146\x6c\157\x77")) {
        goto PFy;
    }
    if (!(!empty($hxt["\x72\x65\x64\x69\x72\x65\x63\x74\x5f\165\162\x6c"]) || !empty($hxt["\142\165\164\x74\157\156\x5f\164\x65\x78\164"]))) {
        goto joR;
    }
    $Br = isset($hxt["\162\x65\144\151\x72\x65\143\x74\x5f\x75\162\154"]) ? $hxt["\162\x65\144\x69\162\145\143\x74\137\165\162\154"] : '';
    $Pm = isset($hxt["\142\x75\x74\x74\157\x6e\x5f\164\x65\170\164"]) ? $hxt["\142\165\x74\x74\x6f\156\x5f\164\x65\x78\x74"] : '';
    return $hxt && isset($hxt["\x61\x70\x70\x6e\x61\x6d\x65"]) && !empty($hxt["\141\x70\x70\156\141\155\145"]) ? $uyK->mo_oauth_login_form($jK = true, $dO = $hxt["\141\x70\x70\x6e\x61\x6d\145"], $Br, $Pm) : $uyK->mo_oauth_login_form($jK = false, $dO = '', $Br, $Pm);
    joR:
    return $hxt && isset($hxt["\x61\x70\x70\156\x61\155\x65"]) && !empty($hxt["\x61\x70\160\x6e\141\x6d\145"]) ? $uyK->mo_oauth_login_form($jK = true, $dO = $hxt["\x61\160\x70\x6e\x61\155\x65"]) : $uyK->mo_oauth_login_form(false);
    goto bsZ;
    PFy:
    return $uyK->mo_activate_single_login_flow_form();
    bsZ:
}
add_action("\x69\x6e\x69\x74", "\155\x6f\137\147\145\164\x5f\x76\x65\162\x73\x69\x6f\156\137\x6e\165\x6d\x62\145\x72");
add_action("\x77\x69\144\x67\145\164\163\137\151\156\151\x74", "\162\x65\x67\151\163\x74\145\x72\x5f\x6d\157\137\157\x61\x75\x74\x68\137\167\151\144\147\145\164");
if (!($Qc->mo_oauth_aemoutcrahsaphtn() == "\x64\151\163\141\x62\x6c\145\x64")) {
    goto zbC;
}
add_shortcode("\x6d\157\137\x6f\x61\165\x74\150\137\x6c\157\x67\151\156", "\x6d\157\137\x6f\x61\165\164\x68\137\163\x68\157\x72\164\x63\x6f\144\x65\137\x6c\x6f\147\x69\156");
add_action("\151\x6e\151\164", "\155\157\x5f\157\141\x75\164\x68\137\x66\x72\157\x6e\x74\x73\x6c\x6f");
add_action("\x69\x6e\x69\x74", "\155\157\137\157\141\x75\164\x68\137\142\141\143\153\x73\154\x6f");
add_action("\x72\x65\x73\164\137\x61\x70\151\137\x69\156\x69\x74", function () {
    $oX = new LoginHandler();
    register_rest_route("\x6d\157\137\157\x61\165\x74\150\137\151\x64\160\x5f\x69\156\164\151\x61\164\145", "\57\x6d\x6f\x6f\x69\x64\143\143\x61\x6c\x6c\x62\141\143\x6b", array("\x6d\145\x74\150\157\x64\163" => "\x47\105\x54", "\143\x61\x6c\x6c\142\141\143\153" => array($oX, "\155\x6f\137\x6f\141\165\x74\150\137\144\145\143\x69\144\145\x5f\x66\x6c\x6f\x77"), "\160\x65\x72\155\151\x73\x73\151\x6f\x6e\x5f\143\141\x6c\x6c\x62\141\143\x6b" => "\137\137\162\145\164\x75\x72\156\x5f\x74\x72\x75\x65"));
});
zbC:
function mo_get_version_number()
{
    if (!(isset($_GET["\x61\x63\x74\x69\157\156"]) && $_GET["\x61\x63\164\x69\157\156"] === "\x6d\x6f\x5f\x76\145\162\x73\x69\157\x6e\137\156\x75\x6d\142\145\162" && isset($_GET["\141\x70\151\x4b\x65\171"]) && $_GET["\x61\160\151\x4b\145\x79"] === "\143\x32\x30\x61\67\x64\x66\70\x36\142\63\144\64\x64\61\x61\x62\x65\x32\144\x34\x37\x64\60\145\x31\x62\61\146\70\x34\67")) {
        goto VWU;
    }
    echo esc_attr(mo_oauth_client_options_plugin_constants::Version);
    exit;
    VWU:
}
function mo_oauth_frontslo()
{
    $Qc = new MOUtils();
    if (!($Qc->check_versi(4) && isset($_SERVER["\122\x45\x51\x55\x45\123\124\137\x55\122\x49"]) && sanitize_text_field(wp_unslash($_SERVER["\x52\x45\x51\125\105\x53\124\137\x55\x52\x49"])) != NULL && strpos(sanitize_text_field(wp_unslash($_SERVER["\122\105\x51\x55\105\123\x54\137\x55\122\x49"])), "\146\x72\157\156\164\143\150\x61\x6e\x6e\x65\x6c\137\x6c\x6f\147\x6f\x75\x74") != false)) {
        goto Zco;
    }
    $Ec = get_current_user_id();
    $GI = get_user_meta($Ec, "\x6d\x6f\x5f\157\141\x75\164\150\x5f\143\154\151\145\156\x74\137\x6c\x61\x73\164\137\151\x64\x5f\x74\x6f\153\145\156", true);
    $Jj = new JWTUtils($GI);
    $HVK = $Jj->get_decoded_payload();
    $QU = sanitize_text_field(wp_unslash($_SERVER["\x52\x45\x51\125\105\123\124\x5f\125\122\x49"]));
    $YC = parse_url($QU);
    parse_str($YC["\161\x75\x65\162\171"], $j0);
    $OR4 = $HVK["\163\151\144"];
    $UZ1 = $j0["\x73\151\x64"];
    if ($OR4 === $UZ1) {
        goto KAY;
    }
    $om = array("\143\x6f\144\145" => 400, "\144\145\x73\x63\162\x69\160\164\x69\x6f\156" => "\x55\163\145\162\40\x49\144\40\x6e\x6f\164\x20\146\x6f\x75\x6e\144");
    wp_send_json($om, 400);
    goto XBw;
    KAY:
    $JIQ = '';
    if (!isset($HVK["\x69\x61\164"])) {
        goto AzF;
    }
    $JIQ = $HVK["\x69\141\x74"];
    AzF:
    if (!is_user_logged_in()) {
        goto RU7;
    }
    mo_slo_logout_user($Ec);
    RU7:
    XBw:
    Zco:
}
function mo_oauth_backslo()
{
    $Qc = new MOUtils();
    if (!($Qc->check_versi(4) && isset($_SERVER["\x52\105\121\125\x45\x53\x54\137\125\x52\x49"]) && sanitize_text_field(wp_unslash($_SERVER["\x52\x45\121\x55\105\x53\124\x5f\125\122\x49"])) != NULL && strpos(sanitize_text_field(wp_unslash($_SERVER["\x52\x45\121\x55\x45\123\124\137\x55\122\111"])), "\x62\141\x63\153\x63\x68\141\x6e\x6e\145\x6c\137\x6c\157\x67\x6f\165\x74") != false)) {
        goto Kwa;
    }
    $Jy_ = file_get_contents('php://input');
    $nD0 = explode("\75", $Jy_);
    if (!(json_last_error() !== JSON_ERROR_NONE)) {
        goto czm;
    }
    $Jy_ = array_map("\x65\x73\x63\x5f\141\x74\164\x72", sanitize_post($_POST));
    czm:
    if ($nD0[0] == "\154\157\x67\157\165\x74\137\x74\x6f\153\145\156") {
        goto Jxh;
    }
    $om = array("\143\x6f\x64\x65" => 400, "\144\145\163\143\x72\x69\160\164\x69\157\x6e" => "\x54\x68\145\x20\114\157\147\157\x75\x74\40\164\157\x6b\145\x6e\40\151\163\40\x65\x69\x74\150\145\x72\40\156\157\x74\x20\x73\x65\x6e\164\x20\157\162\40\x73\145\x6e\164\x20\151\156\x63\x6f\x72\162\x65\143\164\x6c\x79\56");
    wp_send_json($om, 400);
    goto T_n;
    Jxh:
    $wpA = $nD0[1];
    $Jj = new JWTUtils($wpA);
    $ua = isset($_REQUEST["\141\x70\160\x6e\x61\x6d\x65"]) && sanitize_text_field(wp_unslash($_REQUEST["\141\160\160\156\x61\155\145"])) != NULL ? sanitize_text_field(wp_unslash($_REQUEST["\141\x70\160\x6e\x61\x6d\x65"])) : '';
    $BL5 = false;
    $ec = $Qc->get_app_by_name($ua);
    $BL5 = $ec->get_app_config("\x6a\x77\x6b\163\165\162\154");
    $Qg = $ec->get_app_config("\x75\163\x65\x72\156\x61\x6d\145\137\x61\164\164\162");
    $HVK = $Jj->get_decoded_payload();
    $GLQ = '';
    $OR4 = '';
    if (!isset($HVK["\163\165\x62"])) {
        goto kpH;
    }
    $GLQ = $HVK["\163\165\x62"];
    kpH:
    if (!isset($HVK["\x73\x69\144"])) {
        goto Hcy;
    }
    $OR4 = $HVK["\x73\151\144"];
    Hcy:
    $JIQ = '';
    if (!isset($HVK["\151\x61\x74"])) {
        goto L6V;
    }
    $JIQ = $HVK["\x69\141\164"];
    L6V:
    global $wpdb;
    if (isset($HVK[$Qg])) {
        goto KkB;
    }
    if ($GLQ) {
        goto BuL;
    }
    if ($OR4) {
        goto KCt;
    }
    $om = array("\143\157\x64\x65" => 400, "\x64\x65\163\143\162\x69\160\164\x69\x6f\x6e" => "\124\150\145\40\154\157\x67\157\x75\x74\x20\x74\x6f\x6b\x65\156\x20\x69\x73\x20\x76\141\154\151\x64\40\142\x75\164\x20\165\163\x65\162\x20\156\x6f\164\40\x69\x64\145\x6e\164\x69\x66\x69\x65\x64\56");
    wp_send_json($om, 400);
    goto Lc9;
    KCt:
    $M8 = "\x53\x45\x4c\105\x43\124\x20\165\x73\145\x72\137\x69\x64\x20\106\x52\117\x4d\x20\140\x77\160\137\165\x73\145\x72\x6d\145\x74\141\x60\40\127\110\x45\122\105\x20\x6d\x65\164\141\x5f\x76\141\x6c\x75\x65\75\x27{$OR4}\x27\x20\x61\x6e\x64\40\155\145\164\x61\x5f\153\145\171\x3d\47\x6d\x6f\137\142\141\143\x6b\x63\150\x61\x6e\x6e\x65\x6c\x5f\141\164\164\162\137\163\x69\144\47\73";
    $sa = $wpdb->get_results($M8);
    $Ec = $sa[0]->{"\x75\x73\x65\x72\137\151\144"};
    Lc9:
    goto yMU;
    BuL:
    $M8 = "\x53\105\x4c\x45\x43\x54\x20\x75\163\145\x72\137\x69\144\40\x46\x52\117\115\x20\140\x77\x70\x5f\x75\163\145\x72\155\145\x74\141\140\40\x57\110\x45\122\105\x20\155\145\164\x61\x5f\166\x61\x6c\x75\x65\x3d\47{$GLQ}\47\40\x61\156\144\x20\x6d\x65\x74\x61\x5f\153\x65\171\75\47\155\x6f\x5f\142\141\143\153\x63\x68\141\x6e\x6e\145\x6c\x5f\141\x74\164\162\x5f\x73\165\x62\x27\x3b";
    $sa = $wpdb->get_results($M8);
    $Ec = $sa[0]->{"\x75\163\x65\162\137\x69\144"};
    yMU:
    goto qTu;
    KkB:
    $Ec = get_user_by("\x6c\157\x67\151\x6e", $U_)->ID;
    qTu:
    if ($Ec) {
        goto jHA;
    }
    $om = array("\x63\x6f\144\x65" => 400, "\144\145\163\143\162\x69\x70\164\151\x6f\x6e" => "\124\150\145\x20\x6c\157\147\x6f\x75\164\40\164\157\x6b\x65\x6e\40\x69\163\40\x76\x61\154\151\144\x20\142\165\x74\40\165\163\x65\162\40\x6e\157\x74\x20\151\144\x65\156\x74\x69\x66\x69\145\x64\56");
    wp_send_json($om, 400);
    goto lv5;
    jHA:
    mo_slo_logout_user($Ec);
    lv5:
    T_n:
    Kwa:
}
function mo_slo_logout_user($Ec)
{
    $gA3 = WP_Session_Tokens::get_instance($Ec);
    $gA3->destroy_all();
    $om = array("\143\x6f\144\145" => 200, "\144\145\163\143\162\x69\160\164\x69\157\x6e" => "\x54\x68\x65\40\125\x73\x65\162\40\x68\141\x73\x20\142\145\x65\156\40\x6c\157\147\x67\145\x64\40\157\x75\164\x20\x73\165\143\x63\x65\x73\163\x66\x75\x6c\x79\x2e");
    wp_send_json($om, 200);
}
function miniorange_oauth_visual_tour()
{
    $JqV = new MOCVisualTour();
}
if (!($Qc->get_versi() === 0)) {
    goto h51;
}
add_action("\x61\x64\155\151\156\x5f\x69\x6e\151\x74", "\x6d\x69\x6e\x69\157\x72\141\x6e\147\x65\x5f\x6f\141\x75\164\150\x5f\x76\151\x73\165\141\x6c\137\x74\157\165\162");
h51:
function mo_oauth_deactivate()
{
    global $Qc;
    do_action("\x6d\x6f\137\143\x6c\x65\141\x72\137\160\154\x75\147\x5f\143\x61\x63\150\145");
    $Qc->deactivate_plugin();
}
function mo_oauth_deactivate_backup()
{
    if (current_user_can("\x61\x64\x6d\x69\x6e\151\x73\164\x72\x61\x74\157\x72")) {
        goto F6d;
    }
    return;
    F6d:
    require_once __DIR__ . "\57\143\x6c\141\x73\x73\145\x73\57\x63\x6f\x6d\155\157\156\57\123\165\x70\160\x6f\x72\164\57\x63\154\x61\x73\163\x2d\142\x61\143\153\165\160\x2e\160\x68\x70";
    if (!class_exists("\115\x6f\x4f\x61\165\x74\150\103\x6c\151\x65\156\164\134\x53\165\x70\x70\x6f\x72\x74\134\155\x6f\x5f\102\141\x63\153\x75\x70\x5f\163\x65\164\164\151\x6e\147")) {
        goto R1S;
    }
    new MoOauthClient\Support\mo_Backup_setting();
    R1S:
}
register_deactivation_hook(__FILE__, "\x6d\157\x5f\157\x61\165\164\x68\137\144\x65\141\x63\164\151\166\141\164\145");
add_action("\x70\x6c\165\147\151\x6e\163\137\154\x6f\141\x64\x65\x64", "\155\157\x5f\157\x61\165\x74\150\137\144\145\141\143\164\x69\x76\x61\164\x65\x5f\x62\x61\x63\153\x75\160");
