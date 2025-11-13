<?php


namespace MoOauthClient\Base;

class InstanceHelper
{
    private $current_version = "\x46\122\x45\105";
    private $utils;
    public function __construct()
    {
        $this->utils = new \MoOauthClient\MOUtils();
        $this->current_version = $this->utils->get_versi_str();
    }
    public function get_sign_in_settings_instance()
    {
        if (class_exists("\115\x6f\117\x61\165\x74\x68\x43\154\x69\145\156\x74\134\x45\156\x74\x65\162\x70\162\151\x73\145\x5c\x53\x69\147\156\x49\156\123\145\164\164\x69\156\x67\x73") && $this->utils->check_versi(4)) {
            goto yF;
        }
        if (class_exists("\x4d\x6f\117\141\x75\x74\x68\103\x6c\x69\145\x6e\x74\x5c\x50\162\x65\155\151\x75\x6d\134\123\151\x67\156\111\x6e\123\x65\x74\164\x69\156\x67\163") && $this->utils->check_versi(2)) {
            goto d4;
        }
        if (class_exists("\x4d\x6f\x4f\141\x75\164\x68\103\x6c\x69\x65\x6e\x74\134\x53\164\141\156\144\141\x72\144\x5c\123\x69\x67\156\111\x6e\123\x65\164\164\151\x6e\x67\x73") && $this->utils->check_versi(1)) {
            goto ig;
        }
        if (class_exists("\x5c\115\x6f\117\x61\x75\164\150\x43\154\151\145\x6e\x74\x5c\106\162\145\x65\134\123\151\147\x6e\111\156\x53\145\x74\164\151\156\147\x73") && $this->utils->check_versi(0)) {
            goto xA;
        }
        wp_die("\x50\154\145\141\163\x65\40\103\150\141\156\x67\x65\x20\124\150\145\x20\166\145\162\163\x69\157\x6e\x20\x62\x61\x63\153\x20\164\157\x20\x77\x68\x61\164\x20\151\164\x20\162\x65\141\154\154\x79\x20\167\x61\x73");
        exit;
        goto Dk;
        yF:
        return new \MoOauthClient\Enterprise\SignInSettings();
        goto Dk;
        d4:
        return new \MoOauthClient\Premium\SignInSettings();
        goto Dk;
        ig:
        return new \MoOauthClient\Standard\SignInSettings();
        goto Dk;
        xA:
        return new \MoOauthClient\Free\SignInSettings();
        Dk:
    }
    public function get_requestdemo_instance()
    {
        if (!class_exists("\134\115\x6f\x4f\x61\165\x74\x68\103\154\x69\145\156\164\134\106\162\x65\x65\134\x52\x65\x71\x75\145\163\x74\x66\157\162\x64\145\155\x6f")) {
            goto sx;
        }
        return new \MoOauthClient\Free\Requestfordemo();
        sx:
    }
    public function get_customization_instance()
    {
        if (class_exists("\115\157\117\x61\165\164\150\x43\x6c\151\145\156\164\134\x45\x6e\x74\145\162\x70\x72\151\x73\145\134\103\x75\163\x74\157\155\151\172\x61\x74\x69\157\156") && $this->utils->check_versi(4)) {
            goto dx;
        }
        if (class_exists("\x4d\157\x4f\x61\x75\x74\150\x43\x6c\151\x65\156\x74\x5c\120\162\145\x6d\x69\x75\x6d\x5c\103\165\163\x74\x6f\155\151\x7a\x61\x74\151\157\x6e") && $this->utils->check_versi(2)) {
            goto Yn;
        }
        if (class_exists("\x4d\157\x4f\141\165\164\150\x43\154\151\x65\156\x74\x5c\x53\164\141\156\144\141\x72\144\x5c\103\165\x73\x74\x6f\x6d\x69\172\141\164\x69\157\x6e") && $this->utils->check_versi(1)) {
            goto FY;
        }
        if (class_exists("\134\x4d\x6f\117\x61\x75\164\x68\103\x6c\151\x65\156\x74\134\x46\162\145\145\134\103\x75\x73\164\x6f\x6d\x69\x7a\141\164\x69\157\156") && $this->utils->check_versi(0)) {
            goto bI;
        }
        wp_die("\120\x6c\x65\x61\163\145\x20\103\150\x61\156\x67\x65\40\x54\150\145\40\x76\145\x72\163\x69\x6f\156\40\x62\141\143\153\40\164\x6f\40\x77\x68\141\x74\40\x69\x74\40\162\145\141\x6c\x6c\x79\40\167\141\x73");
        exit;
        goto vD;
        dx:
        return new \MoOauthClient\Enterprise\Customization();
        goto vD;
        Yn:
        return new \MoOauthClient\Premium\Customization();
        goto vD;
        FY:
        return new \MoOauthClient\Standard\Customization();
        goto vD;
        bI:
        return new \MoOauthClient\Free\Customization();
        vD:
    }
    public function get_clientappui_instance()
    {
        if (class_exists("\115\x6f\117\141\x75\x74\150\103\x6c\x69\x65\x6e\x74\134\x45\x6e\164\x65\x72\160\x72\151\163\x65\134\x43\x6c\x69\145\x6e\164\x41\160\160\x55\111") && $this->utils->check_versi(4)) {
            goto Zx;
        }
        if (class_exists("\115\x6f\x4f\x61\165\164\x68\x43\154\151\145\x6e\x74\134\x50\162\x65\x6d\x69\x75\x6d\134\103\x6c\151\x65\x6e\164\101\x70\160\x55\x49") && $this->utils->check_versi(2)) {
            goto Zy;
        }
        if (class_exists("\x4d\157\x4f\141\x75\x74\150\x43\154\x69\145\x6e\x74\134\123\164\x61\x6e\144\141\162\x64\x5c\x43\154\x69\x65\x6e\x74\x41\160\x70\x55\111") && $this->utils->check_versi(1)) {
            goto oi;
        }
        if (class_exists("\134\x4d\x6f\x4f\x61\x75\164\x68\x43\x6c\x69\145\x6e\164\x5c\106\162\x65\145\x5c\x43\x6c\x69\145\x6e\164\101\160\160\x55\111") && $this->utils->check_versi(0)) {
            goto PB;
        }
        wp_die("\x50\x6c\x65\141\x73\x65\x20\103\x68\x61\x6e\x67\x65\x20\x54\x68\145\x20\166\x65\x72\x73\x69\157\156\x20\x62\141\x63\153\40\164\157\40\167\x68\141\x74\x20\151\164\x20\x72\x65\x61\x6c\x6c\x79\40\167\x61\x73");
        exit;
        goto v2;
        Zx:
        return new \MoOauthClient\Enterprise\ClientAppUI();
        goto v2;
        Zy:
        return new \MoOauthClient\Premium\ClientAppUI();
        goto v2;
        oi:
        return new \MoOauthClient\Standard\ClientAppUI();
        goto v2;
        PB:
        return new \MoOauthClient\Free\ClientAppUI();
        v2:
    }
    public function get_appui_instance()
    {
        if (class_exists("\x4d\x6f\117\141\x75\x74\x68\x43\154\151\145\x6e\164\x5c\105\x6e\x74\145\162\160\x72\x69\163\145\x5c\101\x70\x70\x55\x49\105\x6e\x74\145\x72\160\162\x69\163\145") && $this->utils->check_versi(4)) {
            goto gG;
        }
        if (class_exists("\115\x6f\117\141\165\164\150\x43\154\151\x65\156\x74\134\x50\162\x65\155\151\x75\x6d\x5c\103\154\x69\145\x6e\x74\101\160\x70\125\111") && $this->utils->check_versi(2)) {
            goto df;
        }
        if (class_exists("\x4d\x6f\117\x61\x75\164\150\x43\x6c\x69\145\x6e\x74\134\x53\x74\141\156\144\141\x72\x64\134\x43\x6c\151\x65\x6e\x74\x41\x70\x70\125\x49") && $this->utils->check_versi(1)) {
            goto s3;
        }
        if (class_exists("\134\115\157\x4f\141\x75\x74\150\103\154\151\x65\156\x74\x5c\106\162\x65\x65\x5c\103\x6c\151\145\x6e\x74\101\x70\x70\x55\111") && $this->utils->check_versi(0)) {
            goto wo;
        }
        wp_die("\x50\154\145\x61\x73\x65\40\103\x68\x61\156\147\x65\x20\x54\150\145\40\x76\145\162\x73\151\x6f\x6e\40\x62\x61\143\153\x20\x74\157\x20\167\x68\x61\x74\x20\151\164\40\x72\x65\141\154\154\x79\40\167\x61\163");
        exit;
        goto IX;
        gG:
        return new \MoOauthClient\Enterprise\AppUIEnterprise();
        goto IX;
        df:
        return new \MoOauthClient\Premium\ClientAppUI();
        goto IX;
        s3:
        return new \MoOauthClient\Standard\ClientAppUI();
        goto IX;
        wo:
        return new \MoOauthClient\AppUI();
        IX:
    }
    public function get_login_handler_instance()
    {
        if (class_exists("\x4d\x6f\117\x61\x75\x74\150\103\154\151\x65\x6e\x74\134\x45\x6e\x74\x65\162\160\162\151\x73\145\x5c\114\x6f\x67\x69\x6e\110\x61\156\x64\x6c\x65\162") && $this->utils->check_versi(4)) {
            goto rk;
        }
        if (class_exists("\x4d\157\117\141\x75\164\x68\103\154\151\145\156\x74\134\x50\x72\x65\155\x69\165\x6d\134\114\157\147\151\x6e\x48\x61\x6e\x64\x6c\145\x72") && $this->utils->check_versi(2)) {
            goto wO;
        }
        if (class_exists("\x4d\157\117\141\x75\164\x68\103\x6c\151\x65\156\164\134\123\164\x61\156\x64\x61\x72\144\134\x4c\x6f\147\151\x6e\110\141\x6e\x64\154\145\x72") && $this->utils->check_versi(1)) {
            goto Th;
        }
        if (class_exists("\134\115\x6f\x4f\141\x75\x74\x68\103\154\151\x65\156\164\134\x4c\157\147\x69\156\110\141\156\x64\x6c\x65\x72") && $this->utils->check_versi(0)) {
            goto gR;
        }
        wp_die("\120\154\x65\141\163\145\x20\x43\150\x61\156\147\145\x20\x54\150\145\40\x76\x65\x72\x73\x69\x6f\156\x20\x62\x61\143\x6b\40\164\x6f\x20\x77\150\141\x74\x20\151\x74\40\x72\145\141\x6c\x6c\171\40\167\141\x73");
        exit;
        goto fv;
        rk:
        return new \MoOauthClient\Enterprise\LoginHandler();
        goto fv;
        wO:
        return new \MoOauthClient\Premium\LoginHandler();
        goto fv;
        Th:
        return new \MoOauthClient\Standard\LoginHandler();
        goto fv;
        gR:
        return new \MoOauthClient\LoginHandler();
        fv:
    }
    public function get_settings_instance()
    {
        if (class_exists("\x4d\157\x4f\141\x75\x74\x68\103\x6c\151\x65\156\x74\x5c\105\x6e\x74\x65\x72\x70\x72\x69\x73\145\134\105\x6e\x74\145\x72\x70\x72\151\x73\145\123\x65\x74\164\151\x6e\147\163") && $this->utils->check_versi(4)) {
            goto X_;
        }
        if (class_exists("\x4d\157\117\141\x75\x74\150\103\154\x69\145\156\164\134\120\x72\145\155\151\x75\155\x5c\120\x72\x65\x6d\151\x75\155\x53\x65\164\164\151\156\x67\x73") && $this->utils->check_versi(2)) {
            goto Mf;
        }
        if (class_exists("\x4d\157\117\141\165\164\150\103\x6c\x69\x65\156\164\x5c\123\164\x61\156\144\x61\162\144\134\123\x74\x61\156\144\141\x72\x64\123\145\164\164\151\x6e\147\x73") && $this->utils->check_versi(1)) {
            goto S3;
        }
        if (class_exists("\115\x6f\117\x61\165\164\x68\x43\154\151\x65\x6e\164\134\x46\x72\145\145\134\106\162\145\145\123\145\x74\164\x69\156\147\x73") && $this->utils->check_versi(0)) {
            goto NM;
        }
        wp_die("\x50\154\145\141\x73\145\40\x43\x68\141\x6e\x67\x65\40\x54\150\145\40\x76\x65\162\163\x69\157\156\40\142\141\x63\153\x20\164\x6f\40\x77\150\x61\164\40\151\x74\40\162\145\x61\154\154\171\x20\167\x61\x73");
        exit;
        goto x8;
        X_:
        return new \MoOauthClient\Enterprise\EnterpriseSettings();
        goto x8;
        Mf:
        return new \MoOauthClient\Premium\PremiumSettings();
        goto x8;
        S3:
        return new \MoOauthClient\Standard\StandardSettings();
        goto x8;
        NM:
        return new \MoOauthClient\Free\FreeSettings();
        x8:
    }
    public function get_accounts_instance()
    {
        if (class_exists("\x4d\157\x4f\141\165\x74\150\103\154\151\x65\156\x74\x5c\120\141\151\144\134\101\143\143\x6f\165\156\x74\x73") && $this->utils->check_versi(1)) {
            goto w0;
        }
        return new \MoOauthClient\Accounts();
        goto p0;
        w0:
        return new \MoOauthClient\Paid\Accounts();
        p0:
    }
    public function get_subsite_settings()
    {
        if (class_exists("\x4d\x6f\x4f\x61\x75\x74\x68\103\x6c\151\145\156\164\134\x50\x72\x65\x6d\151\165\155\x5c\x4d\x75\154\x74\x69\x73\x69\x74\145\123\145\164\x74\x69\x6e\147\x73") && $this->utils->is_multisite_versi(5)) {
            goto L_;
        }
        wp_die("\x50\x6c\145\141\163\145\x20\x43\x68\x61\156\147\145\40\x54\x68\145\x20\x76\x65\162\163\151\x6f\x6e\x20\x62\141\143\153\x20\164\x6f\40\167\150\141\x74\x20\x69\164\40\x72\145\141\154\154\x79\x20\167\x61\163");
        exit;
        goto io;
        L_:
        return new \MoOauthClient\Premium\MultisiteSettings();
        io:
    }
    public function get_user_analytics()
    {
        if (class_exists("\115\x6f\117\141\165\164\x68\x43\x6c\151\x65\x6e\x74\134\105\156\164\x65\162\x70\162\x69\163\145\x5c\125\163\145\162\x41\x6e\141\154\x79\x74\151\x63\x73") && $this->utils->check_versi(4)) {
            goto Ri;
        }
        wp_die("\120\x6c\145\x61\x73\x65\x20\103\150\x61\156\147\145\40\x54\150\145\x20\x76\145\162\x73\151\x6f\156\x20\142\x61\143\153\x20\164\x6f\x20\167\x68\x61\x74\40\x69\164\40\x72\145\141\x6c\154\171\x20\x77\141\163");
        exit;
        goto dl;
        Ri:
        return new \MoOauthClient\Enterprise\UserAnalytics();
        dl:
    }
    public function get_utils_instance()
    {
        if (!(class_exists("\115\x6f\x4f\141\x75\x74\x68\103\x6c\x69\x65\156\164\134\x53\x74\x61\156\144\x61\x72\144\x5c\x4d\117\125\x74\x69\154\163") && $this->utils->check_versi(1))) {
            goto ZW;
        }
        return new \MoOauthClient\Standard\MOUtils();
        ZW:
        return $this->utils;
    }
}
add_action("\x70\154\x75\x67\151\x6e\x73\137\x6c\157\141\x64\x65\x64", function () {
    if (!class_exists("\x4d\x6f\x4f\141\165\164\150\x43\154\x69\x65\x6e\x74\x5c\105\156\164\145\x72\160\162\x69\163\x65\134\125\x73\145\x72\101\156\141\154\x79\x74\x69\x63\x73")) {
        goto V2;
    }
    new \MoOauthClient\Enterprise\UserAnalytics();
    V2:
});
