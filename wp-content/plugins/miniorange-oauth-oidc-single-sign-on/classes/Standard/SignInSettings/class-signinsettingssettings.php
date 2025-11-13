<?php


namespace MoOauthClient\Standard;

use MoOauthClient\Config;
class SignInSettingsSettings
{
    private $plugin_config;
    public function __construct()
    {
        $ZZ = $this->get_config_option();
        if ($ZZ && isset($ZZ)) {
            goto JNr;
        }
        $this->plugin_config = new Config();
        $this->save_config_option($this->plugin_config);
        goto Eab;
        JNr:
        $this->save_config_option($ZZ);
        $this->plugin_config = $ZZ;
        Eab:
    }
    public function save_config_option($vV = array())
    {
        global $Qc;
        if (!(isset($vV) && !empty($vV))) {
            goto iU8;
        }
        return $Qc->mo_oauth_client_update_option("\155\x6f\137\157\141\165\x74\150\x5f\143\x6c\x69\x65\x6e\164\137\143\x6f\x6e\146\x69\x67", $vV);
        iU8:
        return false;
    }
    public function get_config_option()
    {
        global $Qc;
        return $Qc->mo_oauth_client_get_option("\155\x6f\x5f\x6f\141\165\x74\150\x5f\x63\154\x69\x65\156\164\x5f\143\157\156\146\151\x67");
    }
    public function get_sane_config()
    {
        $vV = $this->plugin_config;
        if ($vV && isset($vV)) {
            goto v3B;
        }
        $vV = $this->get_config_option();
        v3B:
        if (!(!$vV || !isset($vV))) {
            goto XvR;
        }
        $vV = new Config();
        XvR:
        return $vV;
    }
    public function mo_oauth_save_settings()
    {
        global $Qc;
        $vV = $Qc->get_plugin_config()->get_current_config();
        $br = "\x64\151\x73\141\x62\x6c\x65\144";
        $br = $Qc->mo_oauth_aemoutcrahsaphtn();
        if (!($br == "\144\x69\x73\141\142\x6c\145\x64")) {
            goto Pvq;
        }
        $vV = $this->get_sane_config();
        if (!(isset($_POST["\x6d\157\x5f\x73\x69\x67\156\151\156\163\x65\x74\164\151\156\x67\x73\137\156\x6f\x6e\x63\145"]) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST["\x6d\x6f\x5f\x73\151\147\156\x69\x6e\163\145\164\x74\151\156\x67\x73\137\156\157\156\143\x65"])), "\x6d\x6f\137\x6f\141\165\x74\x68\137\143\154\151\145\x6e\164\x5f\163\x69\x67\x6e\137\151\156\x5f\x73\x65\x74\x74\x69\x6e\x67\x73") && (isset($_POST[\MoOAuthConstants::OPTION]) && "\x6d\x6f\x5f\x6f\141\165\x74\x68\137\143\154\x69\x65\156\x74\137\x61\144\166\x61\156\143\145\144\137\x73\145\x74\164\151\156\x67\x73" === sanitize_text_field(wp_unslash($_POST[\MoOAuthConstants::OPTION]))))) {
            goto cJw;
        }
        if (!current_user_can("\141\x64\155\151\x6e\x69\163\x74\x72\x61\164\x6f\x72")) {
            goto OMj;
        }
        $vV = $this->change_current_config($_POST, $vV);
        $vV->save_settings($vV->get_current_config());
        $this->save_config_option($vV);
        OMj:
        cJw:
        Pvq:
    }
    public function change_current_config($post, $vV)
    {
        $vV->add_config("\141\146\164\145\162\x5f\154\x6f\147\151\x6e\x5f\165\x72\154", isset($post["\x63\x75\x73\x74\x6f\155\137\141\x66\x74\x65\162\x5f\x6c\x6f\147\x69\x6e\137\165\162\x6c"]) ? sanitize_text_field(wp_unslash($post["\x63\165\163\x74\157\155\137\x61\146\164\x65\162\x5f\x6c\x6f\x67\x69\156\137\x75\162\154"])) : '');
        $vV->add_config("\x61\146\x74\145\x72\x5f\154\x6f\x67\157\165\x74\x5f\165\x72\x6c", isset($post["\143\165\x73\164\157\x6d\137\x61\x66\x74\145\x72\137\x6c\157\147\157\165\164\137\165\162\154"]) ? sanitize_text_field(wp_unslash($post["\143\165\x73\x74\157\155\x5f\x61\x66\164\x65\x72\137\154\x6f\x67\x6f\165\164\137\165\x72\154"])) : '');
        $vV->add_config("\x6e\x65\x77\x5f\x72\x65\147\151\163\x74\145\x72\x5f\165\x73\x65\162\137\x75\162\x6c", isset($post["\143\165\163\164\x6f\155\x5f\162\145\x64\151\162\x65\x63\164\137\x66\x6f\x72\137\x6e\145\x77\x5f\x72\x65\147\x69\x73\164\162\141\x74\151\x6f\x6e\137\x75\x73\x65\162"]) ? sanitize_text_field(wp_unslash($post["\143\x75\163\164\157\155\137\162\x65\x64\151\x72\x65\143\x74\137\146\157\x72\x5f\x6e\145\x77\137\162\x65\147\x69\x73\164\162\141\x74\x69\157\156\137\165\163\x65\x72"])) : '');
        $vV->add_config("\x70\x6f\x70\165\x70\x5f\154\157\147\x69\x6e", isset($post["\160\157\x70\x75\x70\137\154\157\147\x69\156"]) ? sanitize_text_field(wp_unslash($post["\160\157\160\x75\160\137\x6c\157\147\x69\x6e"])) : 0);
        $vV->add_config("\143\165\163\x74\157\155\137\x77\151\144\164\x68", isset($post["\x63\165\x73\x74\157\155\137\167\x69\144\x74\150"]) ? sanitize_text_field(wp_unslash($post["\x63\165\x73\x74\157\155\137\167\x69\144\x74\150"])) : 0);
        $vV->add_config("\143\165\x73\164\157\x6d\137\x68\145\151\147\x68\164", isset($post["\143\x75\x73\164\x6f\155\137\150\x65\x69\x67\x68\x74"]) ? sanitize_text_field(wp_unslash($post["\x63\x75\x73\164\x6f\x6d\137\x68\x65\x69\x67\x68\164"])) : 0);
        $vV->add_config("\141\165\164\157\x5f\162\x65\x67\x69\x73\x74\x65\162", isset($post["\x61\165\164\x6f\137\x72\145\147\151\163\164\145\162"]) ? sanitize_text_field(wp_unslash($post["\141\165\x74\157\137\x72\145\x67\151\x73\164\x65\x72"])) : 0);
        $vV->add_config("\143\157\x6e\x66\x69\162\x6d\137\154\157\x67\157\x75\x74", isset($post["\x63\157\156\146\x69\x72\x6d\x5f\x6c\157\x67\x6f\x75\x74"]) ? sanitize_text_field(wp_unslash($post["\143\x6f\156\x66\151\x72\x6d\x5f\154\x6f\147\x6f\x75\x74"])) : 0);
        $vV->add_config("\167\150\x69\164\145\x6c\151\x73\x74\137\162\x65\x64\151\162\145\143\x74\x5f\165\x72\154", isset($post["\167\150\151\164\145\x6c\151\163\x74\137\162\145\144\151\x72\x65\x63\x74\137\x75\162\x6c"]) ? sanitize_text_field(wp_unslash($post["\x77\150\x69\x74\145\x6c\151\163\x74\x5f\x72\x65\x64\x69\x72\x65\x63\x74\137\165\162\x6c"])) : '');
        $vV->add_config("\167\x68\151\164\145\x6c\x69\x73\x74\x5f\x72\145\x64\x69\162\145\143\164\x5f\165\162\x6c\163", isset($post["\167\x68\151\164\x65\154\151\163\x74\137\162\x65\144\x69\162\x65\143\x74\x5f\165\x72\x6c\x73"]) ? sanitize_text_field(wp_unslash($post["\x77\150\151\164\145\154\x69\163\x74\137\162\145\144\151\x72\x65\143\164\137\165\162\x6c\x73"])) : '');
        $vV->add_config("\142\141\x63\153\x64\x6f\x6f\162\137\x76\141\154\x75\x65", isset($post["\155\x6f\137\x6f\141\x75\164\150\137\x62\x61\143\x6b\144\x6f\157\162\x5f\166\141\x6c\x75\145"]) ? sanitize_text_field(wp_unslash($post["\x6d\157\137\x6f\141\x75\x74\x68\137\142\x61\x63\x6b\x64\157\x6f\x72\137\x76\141\154\165\145"])) : '');
        return $vV;
    }
}
