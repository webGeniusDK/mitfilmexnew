<?php


namespace MoOauthClient\OAuthHandler\PremiumApplications;

use MoOauthClient\StorageManager;
use MoOauthClient\MO_Oauth_Debug;
class iMIS
{
    public $oauth_handler;
    public $login_handler;
    public function __construct($lZ, $Ed)
    {
        $this->oauth_handler = $lZ;
        $this->login_handler = $Ed;
    }
    public function handle_refresh_token_flow()
    {
        global $Qc;
        try {
            if (isset($_COOKIE["\x73\x74\x61\164\x65\x5f\160\141\x72\141\155"])) {
                goto AA;
            }
            if (isset($_GET["\163\164\141\x74\145"])) {
                goto yt;
            }
            $VQ = new StorageManager();
            if (!is_multisite()) {
                goto m_;
            }
            $VQ->add_replace_entry("\142\154\157\147\137\151\x64", 1);
            m_:
            $IN = $Qc->get_app_by_name();
            if (isset($_GET["\141\x70\x70\137\156\x61\155\145"])) {
                goto jJ;
            }
            $VQ->add_replace_entry("\x61\160\160\x6e\x61\155\x65", $IN->get_app_name());
            goto AI;
            jJ:
            $VQ->add_replace_entry("\x61\160\x70\156\141\x6d\145", sanitize_text_field(wp_unslash($_GET["\x61\x70\x70\x5f\156\141\x6d\145"])));
            AI:
            $VQ->add_replace_entry("\164\x65\163\x74\x5f\x63\157\156\x66\151\x67", false);
            $VQ->add_replace_entry("\x72\x65\144\151\x72\145\143\164\137\165\x72\151", site_url());
            $P2 = $VQ->get_state();
            goto F0;
            AA:
            $P2 = sanitize_text_field(wp_unslash($_COOKIE["\163\x74\141\164\x65\x5f\x70\141\162\141\x6d"]));
            goto F0;
            yt:
            $P2 = sanitize_text_field(wp_unslash($_GET["\163\164\x61\164\145"]));
            F0:
            $ww = new StorageManager($P2);
            if (!empty($ww->get_value("\x61\160\160\156\x61\x6d\x65"))) {
                goto JB;
            }
            return;
            JB:
            $ua = $ww->get_value("\141\x70\160\x6e\x61\155\x65");
            $VE = $ww->get_value("\x74\145\163\164\x5f\x63\x6f\x6e\146\151\x67");
            $mu = $ua ? $ua : '';
            $qM = $Qc->mo_oauth_client_get_option("\x6d\157\137\157\141\x75\164\150\x5f\x61\160\160\x73\x5f\x6c\151\163\164");
            $iY = '';
            $up = '';
            $Xp = $Qc->get_app_by_name($mu);
            if ($Xp) {
                goto E4;
            }
            $Qc->handle_error("\101\x70\160\154\151\143\141\x74\x69\x6f\156\x20\x6e\x6f\x74\40\143\x6f\x6e\146\x69\x67\x75\162\x65\144\x2e");
            MO_Oauth_Debug::mo_oauth_log("\x41\160\x70\x6c\151\143\141\x74\151\157\x6e\40\156\x6f\164\x20\x63\x6f\156\x66\x69\x67\165\162\145\x64\56");
            exit("\101\x70\160\x6c\x69\143\141\164\151\x6f\x6e\x20\156\157\x74\x20\143\157\156\146\151\x67\165\x72\x65\x64\x2e");
            E4:
            if (empty($Xp)) {
                goto yy;
            }
            $Qc->mo_oauth_client_update_option("\155\157\137\x6f\141\165\164\150\x5f\143\165\162\162\145\x6e\x74\x5f\x61\x70\160\x6c\x69\143\141\164\151\157\x6e", $Xp);
            yy:
            $Eu = $Xp->get_app_config();
            if (!(isset($Eu["\x73\x65\x6e\x64\x5f\156\157\156\143\x65"]) && $Eu["\163\145\156\144\x5f\x6e\x6f\x6e\x63\145"] === 1)) {
                goto Ug;
            }
            if (!(isset($_REQUEST["\x6e\x6f\156\143\145"]) && !$Qc->get_transient("\155\157\x5f\157\141\165\x74\x68\x5f\x6e\157\156\143\x65\x5f" . sanitize_text_field(wp_unslash($_REQUEST["\x6e\x6f\x6e\x63\x65"]))))) {
                goto jT;
            }
            $cJ = "\x4e\x6f\x6e\143\145\40\166\145\x72\x69\146\x69\143\x61\x74\x69\x6f\x6e\40\x69\x73\40\146\141\x69\x6c\145\144\56\40\120\x6c\145\141\163\x65\x20\143\x6f\x6e\x74\x61\x63\164\40\x74\x6f\x20\x79\x6f\x75\162\40\141\x64\155\151\x6e\151\x73\164\162\x61\164\157\x72\x2e";
            $Qc->handle_error($cJ);
            MO_Oauth_Debug::mo_oauth_log($cJ);
            wp_die(esc_html($cJ));
            jT:
            Ug:
            $Kl = array("\147\162\x61\x6e\x74\137\164\x79\x70\145" => "\x72\145\146\x72\x65\163\150\137\164\157\x6b\x65\x6e", "\143\154\x69\x65\156\164\x5f\151\x64" => $Eu["\143\154\151\x65\x6e\164\x5f\x69\144"], "\162\145\x64\151\x72\x65\x63\164\x5f\x75\x72\151" => $Eu["\162\x65\x64\151\162\145\x63\164\x5f\x75\162\151"], "\162\145\x66\162\x65\x73\x68\x5f\x74\x6f\x6b\145\x6e" => $_POST["\x72\x65\x66\x72\145\163\150\x5f\x74\157\153\x65\x6e"], "\163\143\157\x70\145" => $Xp->get_app_config("\x73\143\x6f\x70\x65"), "\x63\154\151\145\x6e\164\137\x73\x65\x63\x72\145\164" => $Eu["\143\154\x69\x65\156\164\137\x73\145\x63\x72\145\x74"]);
            $th = isset($Eu["\163\x65\x6e\144\137\150\145\141\x64\x65\162\163"]) ? $Eu["\163\145\x6e\x64\137\x68\x65\x61\144\145\x72\163"] : 0;
            $ui = isset($Eu["\163\145\156\144\x5f\142\157\x64\171"]) ? $Eu["\163\x65\x6e\144\137\x62\157\144\x79"] : 0;
            $vu = $Eu["\141\x63\143\145\x73\x73\x74\x6f\x6b\x65\x6e\165\x72\154"];
            MO_Oauth_Debug::mo_oauth_log("\117\x41\x75\x74\150\x20\x66\154\x6f\167");
            $q_ = json_decode($this->oauth_handler->get_token($vu, $Kl, $th, $ui), true);
            $zk = isset($q_["\x61\143\x63\x65\x73\x73\137\x74\157\153\x65\156"]) ? $q_["\x61\143\x63\x65\163\163\137\x74\157\153\x65\156"] : false;
            if (isset($zk)) {
                goto oQ;
            }
            do_action("\155\157\x5f\162\145\144\151\162\x65\143\164\x5f\x74\x6f\137\x63\x75\163\x74\x6f\x6d\137\x65\x72\162\x6f\x72\x5f\160\x61\x67\x65");
            $Qc->handle_error("\x49\156\166\141\x6c\151\144\x20\164\x6f\153\x65\156\40\162\145\x63\x65\151\166\145\144\56");
            MO_Oauth_Debug::mo_oauth_log("\111\x6e\x76\x61\x6c\151\x64\40\164\157\153\145\x6e\x20\x72\x65\x63\145\x69\x76\145\144\x2e");
            exit("\x49\156\166\141\x6c\x69\x64\x20\x74\157\x6b\x65\156\x20\162\x65\143\x65\x69\166\x65\144\56");
            oQ:
            MO_Oauth_Debug::mo_oauth_log("\x54\157\153\145\x6e\x20\x52\145\163\x70\x6f\x6e\163\145\x20\x3d\x3e\40");
            MO_Oauth_Debug::mo_oauth_log($q_);
            $e7 = $Eu["\162\145\163\157\165\162\x63\145\x6f\x77\156\145\162\144\x65\164\141\151\154\x73\165\x72\154"];
            if (!(substr($e7, -1) === "\x3d" && !empty($q_["\165\x73\145\162\x4e\141\x6d\x65"]))) {
                goto K1;
            }
            $e7 .= strtolower($q_["\165\x73\145\x72\x4e\x61\155\x65"]);
            K1:
            MO_Oauth_Debug::mo_oauth_log("\101\143\x63\145\163\x73\x20\x74\157\153\x65\x6e\40\x72\x65\x63\x65\x69\x76\145\x64\56");
            MO_Oauth_Debug::mo_oauth_log("\101\143\x63\145\x73\163\x20\124\157\x6b\x65\156\40\x3d\76\x20");
            MO_Oauth_Debug::mo_oauth_log($zk);
            $Lc = false;
            if (!($Lc === false)) {
                goto dE;
            }
            $Lc = $this->oauth_handler->get_resource_owner($e7, $zk);
            dE:
            MO_Oauth_Debug::mo_oauth_log($Lc);
            $ZZ = array();
            $Lc = apply_filters("\x6d\157\x5f\157\x61\165\164\x68\137\x66\x69\x6c\x74\x65\162\137\162\145\x73\x6f\165\162\x63\145\137\157\167\x6e\x65\162", $Lc);
            $Kh = $this->login_handler->dropdownattrmapping('', $Lc, $ZZ);
            $Qc->mo_oauth_client_update_option("\x6d\157\137\157\141\165\x74\x68\x5f\141\164\164\x72\x5f\x6e\141\155\x65\137\x6c\151\163\x74" . $mu, $Kh);
            if (!($VE && '' !== $VE)) {
                goto Ou;
            }
            $this->login_handler->handle_group_test_conf($Lc, $Eu, $zk, false, $VE);
            exit;
            Ou:
            if (!(isset($Eu["\x67\x72\x6f\165\x70\144\145\164\x61\x69\154\163\165\x72\154"]) && !empty($Eu["\147\x72\x6f\165\x70\144\x65\164\x61\151\x6c\163\165\162\x6c"]))) {
                goto xP;
            }
            $Lc = $this->login_handler->handle_group_user_info($Lc, $Eu, $zk);
            $Kh = $this->login_handler->dropdownattrmapping('', $Lc, $ZZ);
            $Qc->mo_oauth_client_update_option("\155\x6f\x5f\157\x61\x75\x74\x68\137\141\164\x74\162\137\156\141\155\x65\x5f\x6c\x69\163\164" . $mu, $Kh);
            MO_Oauth_Debug::mo_oauth_log("\x47\x72\157\x75\x70\x20\x44\x65\x74\141\151\x6c\x73\40\117\142\x74\x61\x69\x6e\x65\x64\40\x3d\x3e\x20");
            MO_Oauth_Debug::mo_oauth_log($Lc);
            xP:
            MO_Oauth_Debug::mo_oauth_log("\106\x65\164\143\x68\145\x64\x20\x72\145\163\157\x75\162\143\x65\40\x6f\167\x6e\x65\x72\x20\72\x20" . json_encode($Lc));
            if (!has_filter("\x77\157\157\x63\157\155\155\145\162\x63\145\137\x63\x68\145\143\153\157\165\164\x5f\x67\x65\164\137\166\141\154\165\145")) {
                goto vP;
            }
            $Lc["\141\160\x70\156\141\155\145"] = $mu;
            vP:
            do_action("\x6d\x6f\137\141\142\162\137\146\x69\x6c\x74\145\162\137\154\x6f\147\x69\x6e", $Lc);
            $this->login_handler->handle_sso($mu, $Eu, $Lc, $P2, $q_);
        } catch (Exception $mG) {
            $Qc->handle_error($mG->getMessage());
            MO_Oauth_Debug::mo_oauth_log($mG->getMessage());
            do_action("\x6d\x6f\x5f\x72\x65\144\x69\162\x65\x63\164\137\164\x6f\137\143\x75\x73\x74\x6f\155\x5f\x65\x72\x72\x6f\x72\x5f\160\141\x67\x65");
            exit(esc_html($mG->getMessage()));
        }
    }
}
