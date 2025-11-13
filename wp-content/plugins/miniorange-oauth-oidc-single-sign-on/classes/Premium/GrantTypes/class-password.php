<?php


namespace MoOauthClient\GrantTypes;

use MoOauthClient\GrantTypes\Implicit;
use MoOauthClient\OauthHandler;
use MoOauthClient\StorageManager;
use MoOauthClient\Base\InstanceHelper;
use MoOauthClient\LoginHandler;
use MoOauthClient\MO_Oauth_Debug;
class Password
{
    const CSS_URL = MOC_URL . "\143\154\x61\x73\163\x65\163\x2f\120\x72\145\x6d\x69\165\x6d\57\x72\145\163\157\165\162\x63\x65\x73\57\x70\167\144\163\164\171\x6c\145\56\143\163\163";
    const JS_URL = MOC_URL . "\143\154\141\163\163\145\163\x2f\x50\x72\x65\155\x69\x75\155\x2f\x72\145\163\157\x75\162\x63\x65\163\57\x70\x77\144\56\x6a\163";
    public function __construct($aB = false)
    {
        if (!$aB) {
            goto bjU;
        }
        return;
        bjU:
        add_action("\x69\156\151\x74", array($this, "\x62\x65\x68\x61\x76\145"));
    }
    public function inject_ui()
    {
        global $Qc;
        wp_enqueue_style("\167\160\55\x6d\x6f\55\157\x63\x2d\160\x77\x64\55\x63\163\x73", self::CSS_URL, array(), $s3 = null, $We = false);
        $Al = $Qc->parse_url($Qc->get_current_url());
        $Dz = "\142\x75\164\164\157\x6e";
        if (!isset($Al["\161\165\145\x72\x79"]["\154\157\x67\151\156"])) {
            goto pGt;
        }
        return;
        pGt:
        echo "\x9\11\74\x64\x69\x76\40\x69\144\x3d\x22\x70\x61\x73\163\x77\x6f\162\144\x2d\x67\162\x61\156\164\55\x6d\x6f\x64\x61\154\x22\40\143\x6c\x61\163\x73\75\42\x70\x61\163\x73\167\x6f\162\x64\x2d\155\157\144\141\x6c\40\x6d\x6f\x5f\164\x61\x62\x6c\145\x5f\x6c\x61\171\157\165\x74\42\x3e\xa\11\x9\11\x3c\x64\151\x76\40\x63\154\x61\163\x73\75\x22\x70\x61\163\163\167\157\x72\144\x2d\x6d\x6f\x64\141\154\x2d\x63\x6f\156\164\x65\156\164\x22\76\xa\11\x9\x9\x9\x3c\x64\151\166\40\143\x6c\x61\x73\163\x3d\42\160\x61\x73\x73\167\157\x72\144\55\x6d\x6f\x64\x61\x6c\55\x68\145\141\144\145\162\42\x3e\xa\x9\11\x9\x9\x9\x3c\x64\x69\166\40\x63\x6c\x61\163\x73\75\42\x70\141\x73\163\x77\157\x72\x64\55\x6d\157\144\x61\x6c\x2d\x68\145\141\144\x65\x72\x2d\164\x69\164\x6c\x65\x22\76\12\x9\x9\11\11\x9\x9\74\163\x70\x61\156\40\143\x6c\141\163\x73\75\x22\160\x61\163\163\x77\x6f\162\144\x2d\x6d\157\x64\141\x6c\x2d\143\x6c\157\163\x65\42\76\x26\164\x69\155\x65\x73\x3b\74\57\163\160\141\x6e\76\12\x9\11\x9\11\x9\x9\74\163\x70\x61\x6e\40\151\x64\75\42\160\141\x73\163\x77\157\x72\x64\55\x6d\x6f\x64\x61\154\x2d\x68\x65\141\x64\x65\x72\x2d\x74\x69\x74\154\x65\x2d\x74\x65\170\x74\x22\76\x3c\57\x73\x70\141\x6e\x3e\12\x9\x9\x9\11\11\74\x2f\144\x69\x76\76\12\11\11\x9\11\x3c\57\x64\x69\166\x3e\xa\x9\11\11\x9\74\x66\x6f\162\155\40\x69\144\x3d\x22\160\167\x64\x67\162\156\164\x66\x72\155\x22\76\xa\11\11\x9\11\x9\x3c\x69\156\160\165\164\40\x74\171\160\145\75\x22\x68\x69\144\144\x65\156\42\x20\156\x61\155\145\x3d\42\154\x6f\x67\x69\x6e\x22\x20\166\141\x6c\x75\x65\75\x22\x70\167\x64\147\x72\x6e\x74\x66\x72\x6d\x22\x3e\xa\x9\11\11\x9\11\74\151\156\x70\165\x74\40\x74\x79\x70\145\75\42\164\x65\170\x74\42\40\x63\154\141\163\x73\75\x22\x6d\157\137\x74\x61\142\x6c\145\137\x74\145\170\164\x62\x6f\x78\x22\40\x69\x64\75\42\160\167\144\147\162\x6e\164\146\162\155\55\x75\x6e\155\x66\x6c\x64\x22\40\x6e\141\x6d\145\75\x22\x63\x61\x6c\154\x65\162\42\40\160\154\141\143\145\x68\x6f\154\x64\x65\x72\x3d\42\x55\x73\145\162\x6e\141\155\145\x22\x3e\12\x9\x9\11\11\11\74\151\156\x70\165\164\40\164\x79\160\x65\75\42\x70\x61\x73\163\167\x6f\x72\x64\x22\40\143\x6c\141\163\x73\75\42\x6d\x6f\137\x74\141\x62\x6c\x65\x5f\164\145\x78\164\142\x6f\170\x22\x20\x69\144\x3d\42\160\167\x64\147\162\x6e\164\146\x72\155\55\160\x66\x6c\x64\42\40\x6e\x61\x6d\x65\75\42\164\x6f\x6f\154\42\40\160\154\x61\143\145\150\157\x6c\x64\145\162\x3d\x22\x50\x61\163\x73\167\157\x72\144\42\x3e\12\x9\x9\11\x9\11\x3c\x69\x6e\x70\x75\x74\x20\164\171\x70\x65\x3d\42";
        echo esc_attr($Dz);
        echo "\42\40\143\x6c\141\163\163\75\42\x62\165\164\x74\x6f\156\40\142\165\164\164\x6f\156\x2d\160\x72\151\x6d\x61\x72\x79\x20\x62\x75\x74\x74\x6f\x6e\x2d\x6c\141\162\147\x65\x22\40\x69\x64\75\x22\x70\167\x64\147\162\156\x74\146\x72\x6d\x2d\154\157\147\151\x6e\x22\40\x76\141\154\x75\145\75\x22\114\x6f\147\x69\156\42\76\12\11\x9\11\11\x3c\57\x66\x6f\x72\155\76\xa\x9\x9\11\x3c\x2f\x64\151\166\x3e\12\x9\x9\74\57\144\x69\166\x3e\xa\x9\11";
    }
    public function inject_behaviour()
    {
        wp_enqueue_script("\x77\160\x2d\x6d\157\x2d\157\143\55\x70\167\144\55\152\163", self::JS_URL, ["\x6a\x71\165\145\162\171"], $s3 = null, $We = true);
    }
    public function behave($Sl = '', $T_ = '', $wc = '', $ip = '', $vs = false, $aB = false, $s0 = false)
    {
        global $Qc;
        $Sl = !empty($Sl) && ctype_xdigit($Sl) && strlen($Sl) % 2 == 0 ? hex2bin($Sl) : false;
        $T_ = !empty($T_) && ctype_xdigit($T_) && strlen($T_) % 2 == 0 ? hex2bin($T_) : false;
        $wc = !empty($wc) ? $wc : false;
        $ip = !empty($ip) ? $ip : site_url();
        if (!($T_ && !$vs)) {
            goto c1R;
        }
        $T_ = wp_unslash($T_);
        c1R:
        if (!(!$Sl || !$T_ || !$wc)) {
            goto nSI;
        }
        $Qc->redirect_user(urldecode($ip));
        exit;
        nSI:
        $ec = $Qc->get_app_by_name($wc);
        if ($ec) {
            goto fb4;
        }
        $Xs = $Qc->parse_url(urldecode(site_url()));
        $Xs["\161\x75\x65\162\171"]["\x65\x72\162\x6f\162"] = "\124\150\x65\162\x65\x20\151\163\40\x6e\157\x20\x61\160\160\154\151\x63\141\164\x69\157\156\x20\x63\157\x6e\146\151\x67\165\162\145\144\40\146\157\162\40\x74\150\x69\x73\x20\162\x65\x71\165\145\x73\x74";
        $Qc->redirect_user($Qc->generate_url($Xs));
        fb4:
        $Eu = $ec->get_app_config();
        $Kl = array("\147\162\141\156\x74\137\164\x79\160\145" => "\160\x61\163\x73\x77\x6f\162\144", "\x63\x6c\x69\145\x6e\x74\137\x69\x64" => $Eu["\143\x6c\x69\145\156\x74\x5f\x69\x64"], "\143\x6c\x69\145\x6e\164\x5f\x73\145\x63\x72\x65\x74" => $Eu["\143\154\151\145\156\x74\137\x73\x65\x63\x72\x65\164"], "\x75\x73\145\x72\x6e\x61\155\145" => $Sl, "\x70\141\x73\163\167\157\162\144" => $T_, "\151\163\137\x77\x70\137\154\x6f\x67\151\156" => $aB);
        $lZ = new OauthHandler();
        $vu = $Eu["\141\x63\143\145\x73\x73\x74\x6f\x6b\145\x6e\x75\x72\x6c"];
        if (!(strpos($vu, "\x67\x6f\157\x67\x6c\x65") !== false)) {
            goto l9r;
        }
        $vu = "\x68\x74\164\160\163\x3a\x2f\x2f\x77\167\167\x2e\147\157\x6f\147\154\x65\141\160\151\x73\x2e\143\157\x6d\57\x6f\141\165\164\x68\62\x2f\166\x34\x2f\x74\x6f\x6b\145\x6e";
        l9r:
        if (!(strpos($vu, "\163\x65\x72\x76\151\143\x65\x73\57\157\x61\x75\x74\x68\x32\x2f\164\157\153\145\x6e") === false && strpos($vu, "\x73\141\x6c\145\163\x66\x6f\162\x63\145") === false && strpos($Eu["\x61\x63\143\145\163\x73\x74\x6f\153\145\156\165\162\x6c"], "\57\157\x61\x6d\57\157\x61\x75\164\x68\x32\57\x61\143\x63\x65\x73\x73\x5f\164\x6f\x6b\x65\156") === false)) {
            goto Jia;
        }
        $Kl["\163\143\x6f\160\x65"] = $ec->get_app_config("\x73\x63\x6f\160\145");
        Jia:
        $th = isset($Eu["\163\x65\156\144\137\x68\x65\x61\x64\x65\162\x73"]) ? $Eu["\163\x65\156\144\137\x68\145\x61\x64\x65\162\x73"] : 0;
        $ui = isset($Eu["\163\x65\x6e\144\137\142\157\144\171"]) ? $Eu["\x73\x65\156\144\137\x62\157\144\x79"] : 0;
        do_action("\155\x6f\x5f\x67\145\163\143\157\154\137\x68\141\156\x64\154\145\162", $Sl, $T_, $wc);
        $q_ = $lZ->get_access_token($vu, $Kl, $th, $ui);
        if (!is_wp_error($q_)) {
            goto HSg;
        }
        return $q_;
        HSg:
        MO_Oauth_Debug::mo_oauth_log("\124\x6f\153\x65\156\40\x52\x65\x73\160\x6f\156\x73\145\x20\122\x65\143\145\151\x76\x65\144\40\x3d\76\40");
        MO_Oauth_Debug::mo_oauth_log($q_);
        if ($q_) {
            goto He0;
        }
        $cJ = new \WP_Error();
        $cJ->add("\x69\156\166\x61\x6c\x69\x64\137\160\x61\x73\x73\x77\x6f\x72\x64", __("\74\163\164\162\x6f\156\x67\76\x45\x52\122\x4f\x52\x3c\x2f\163\x74\162\x6f\x6e\147\x3e\72\x20\x49\x6e\x63\x6f\162\162\145\143\164\40\x45\155\141\151\154\40\x61\144\144\162\x65\163\163\x20\x6f\x72\x20\120\141\x73\163\x77\x6f\x72\144\x2e"));
        return $cJ;
        He0:
        $HS = isset($q_["\x61\143\x63\x65\x73\x73\137\164\x6f\153\x65\x6e"]) ? $q_["\x61\x63\143\x65\x73\x73\137\x74\x6f\153\145\156"] : false;
        $GI = isset($q_["\151\x64\137\164\x6f\x6b\145\156"]) ? $q_["\151\x64\137\x74\x6f\153\x65\156"] : false;
        $cP = isset($q_["\x74\157\153\x65\156"]) ? $q_["\164\157\153\145\156"] : false;
        $Lc = [];
        if (false !== $GI || false !== $cP) {
            goto G97;
        }
        if ($HS) {
            goto eeb;
        }
        $Qc->handle_error("\x49\x6e\x76\141\154\x69\x64\x20\x74\x6f\x6b\x65\156\x20\x72\x65\x63\145\x69\x76\x65\x64\x2e");
        MO_Oauth_Debug::mo_oauth_log("\x45\x72\x72\157\162\40\146\162\x6f\x6d\40\x54\x6f\x6b\x65\x6e\x20\x45\x6e\x64\x70\x6f\151\x6e\164\40\75\76\x20\x49\x6e\166\141\x6c\x69\x64\40\164\x6f\153\145\156\40\x72\x65\x63\145\151\x76\x65\x64");
        exit("\111\x6e\x76\141\x6c\x69\144\40\164\x6f\x6b\145\156\40\162\x65\143\x65\x69\x76\x65\144\x2e");
        eeb:
        goto qjw;
        G97:
        $ZH = '';
        if (!(false !== $cP)) {
            goto WYI;
        }
        $ZH = "\164\x6f\x6b\x65\x6e\75" . $cP;
        WYI:
        if (!(false !== $GI)) {
            goto mn8;
        }
        $ZH = "\x69\x64\137\164\157\153\145\156\75" . $GI;
        mn8:
        $JJ = new Implicit($ZH);
        if (!is_wp_error($JJ)) {
            goto DWG;
        }
        $Qc->handle_error($JJ->get_error_message());
        MO_Oauth_Debug::mo_oauth_log($JJ->get_error_message());
        wp_die(wp_kses($JJ->get_error_message(), \mo_oauth_get_valid_html()));
        exit("\120\154\145\x61\163\145\x20\164\x72\171\x20\x4c\x6f\x67\x67\x69\156\x67\x20\x69\156\x20\x61\147\141\x69\156\56");
        DWG:
        $Jj = $JJ->get_jwt_from_query_param();
        $Lc = $Jj->get_decoded_payload();
        qjw:
        $e7 = $Eu["\x72\x65\x73\157\165\x72\x63\145\157\x77\x6e\x65\x72\144\x65\x74\x61\x69\x6c\163\165\162\x6c"];
        if (!(substr($e7, -1) === "\x3d")) {
            goto lvN;
        }
        $e7 .= $HS;
        lvN:
        if (!(strpos($e7, "\147\x6f\x6f\147\x6c\145") !== false)) {
            goto ULZ;
        }
        $e7 = "\x68\x74\x74\160\163\x3a\57\x2f\x77\167\167\56\147\x6f\157\147\x6c\145\x61\160\151\163\x2e\143\x6f\155\57\157\141\165\x74\x68\62\x2f\166\x31\x2f\165\x73\x65\x72\151\x6e\x66\x6f";
        ULZ:
        if (empty($wc)) {
            goto w9R;
        }
        $ec = $Qc->get_app_by_name($wc);
        $Qc->mo_oauth_client_update_option("\x6d\157\137\157\x61\165\x74\150\137\143\x75\x72\x72\x65\x6e\164\x5f\x61\x70\160\154\x69\143\x61\164\x69\157\x6e", $ec);
        w9R:
        if (empty($e7)) {
            goto VQX;
        }
        $Lc = $lZ->get_resource_owner($e7, $HS);
        VQX:
        MO_Oauth_Debug::mo_oauth_log("\122\x65\163\157\165\x72\143\x65\40\x4f\x77\x6e\x65\x72\x20\75\x3e\40");
        MO_Oauth_Debug::mo_oauth_log($Lc);
        $kk = new InstanceHelper();
        $Ed = $kk->get_login_handler_instance();
        $ZZ = [];
        $oX = new LoginHandler();
        $Kh = $oX->dropdownattrmapping('', $Lc, $ZZ);
        $Qc->mo_oauth_client_update_option("\x6d\157\137\x6f\x61\x75\x74\x68\x5f\141\x74\164\x72\x5f\156\x61\x6d\x65\137\154\x69\x73\164" . $wc, $Kh);
        if (!$vs) {
            goto Bv9;
        }
        $Ed->handle_group_test_conf($Lc, $Eu, $HS, false, $vs);
        exit;
        Bv9:
        $blog_id = get_current_blog_id();
        $ww = new StorageManager();
        $ww->add_replace_entry("\162\145\x64\x69\162\145\143\164\x5f\x75\162\151", $ip);
        $ww->add_replace_entry("\x62\154\x6f\147\x5f\x69\x64", $blog_id);
        $P2 = $ww->get_state();
        $user = $Ed->handle_sso($Eu["\141\160\160\x49\x64"], $Eu, $Lc, $P2, $q_, $aB);
        if (!$s0) {
            goto qXF;
        }
        $om = array("\141\x63\x63\x65\x73\x73\137\x74\x6f\153\x65\x6e" => $q_["\141\143\x63\x65\x73\163\x5f\x74\x6f\153\x65\x6e"], "\162\145\146\162\145\163\150\x5f\x74\157\153\x65\156" => $q_["\162\x65\146\x72\145\x73\150\x5f\x74\x6f\153\145\156"], "\x75\163\x65\x72\137\144\151\x73\160\154\141\171\137\156\141\x6d\x65" => $user->data->display_name, "\x75\x73\145\162\137\156\151\143\x65\x6e\141\155\x65" => $user->data->user_nicename, "\165\163\x65\162\137\145\x6d\141\x69\154" => $user->data->user_email, "\x75\x73\x65\x72\x5f\x69\x64" => $user->data->ID);
        error_log("\x72\x65\x74\165\162\x6e\x69\x6e\x67\40\x72\x65\163\x70\x6f\x6e\163\145\x20\164\157\x20\102\x75\144\x64\x79\102\x6f\163\x73\40\101\x70\160\x20\x3a\40" . print_r($om, 1));
        return rest_ensure_response($om);
        qXF:
        if (!$aB) {
            goto KZy;
        }
        return $user;
        KZy:
    }
    public function mo_oauth_wp_login($user, $U_, $Zu, $s0 = false)
    {
        global $Qc;
        $cJ = new \WP_Error();
        if (!(empty($U_) || empty($Zu))) {
            goto G_M;
        }
        if (!empty($U_)) {
            goto XNI;
        }
        $cJ->add("\x65\x6d\x70\x74\x79\137\x75\163\x65\162\x6e\x61\155\145", __("\74\163\x74\162\x6f\156\x67\x3e\x45\122\x52\x4f\x52\x3c\x2f\x73\x74\162\157\156\147\76\72\x20\x45\155\141\151\x6c\x20\146\151\145\x6c\x64\x20\x69\163\40\145\155\160\164\x79\x2e"));
        XNI:
        if (!empty($Zu)) {
            goto R2C;
        }
        $cJ->add("\x65\155\160\164\x79\x5f\160\141\163\163\167\157\162\x64", __("\x3c\x73\x74\x72\x6f\x6e\147\x3e\x45\122\122\x4f\122\74\x2f\163\164\x72\157\156\x67\76\72\x20\120\x61\x73\x73\x77\x6f\162\144\x20\146\x69\x65\154\x64\x20\151\163\40\x65\x6d\160\164\x79\56"));
        R2C:
        return $cJ;
        G_M:
        $wc = $Qc->mo_oauth_client_get_option("\x6d\157\x5f\x6f\x61\165\x74\x68\x5f\145\x6e\x61\142\x6c\x65\x5f\157\x61\x75\164\x68\x5f\167\x70\x5f\x6c\157\x67\151\x6e");
        $user = false;
        if (\username_exists($U_)) {
            goto exi;
        }
        if (!email_exists($U_)) {
            goto HUD;
        }
        $user = get_user_by("\x65\x6d\x61\151\154", $U_);
        HUD:
        goto P44;
        exi:
        $user = \get_user_by("\x6c\x6f\147\x69\x6e", $U_);
        P44:
        if (!($user && wp_check_password($Zu, $user->data->user_pass, $user->ID))) {
            goto a1F;
        }
        return $user;
        a1F:
        if (!(false !== $wc)) {
            goto mYR;
        }
        if (!($Qc->mo_oauth_aemoutcrahsaphtn() == "\x65\156\141\142\154\145\x64")) {
            goto GC_;
        }
        wp_die("\x53\x53\117\x20\151\x73\x20\156\x6f\x74\x20\x77\157\162\153\151\x6e\147\56\40\120\154\x65\x61\x73\x65\x20\143\157\x6e\164\141\x63\164\x20\164\150\x65\40\x61\x64\155\151\x6e\x69\x73\164\x72\x61\164\157\162\x2e");
        GC_:
        $YL = '';
        $YL = do_action("\155\157\137\x6f\x61\165\x74\x68\137\143\x75\x73\x74\x6f\155\137\163\163\x6f", \bin2hex($U_), \bin2hex($Zu), $wc, site_url(), false, true, $s0);
        if (empty($YL)) {
            goto TRM;
        }
        return $YL;
        TRM:
        return $this->behave(\bin2hex($U_), \bin2hex($Zu), $wc, site_url(), false, true);
        mYR:
        $cJ->add("\151\x6e\166\x61\154\x69\144\137\x70\141\x73\163\167\157\x72\144", __("\74\163\x74\x72\157\156\147\76\x45\x52\x52\117\x52\74\x2f\x73\164\162\157\156\147\76\72\x20\x55\x73\x65\x72\x6e\141\x6d\x65\40\x6f\162\40\x50\141\163\163\x77\157\162\144\x20\x69\163\x20\x69\x6e\x76\141\154\151\144\x2e"));
        MO_Oauth_Debug::mo_oauth_log($cJ);
        return $cJ;
    }
}
