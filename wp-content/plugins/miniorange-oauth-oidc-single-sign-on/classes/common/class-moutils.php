<?php


namespace MoOauthClient;

use MoOauthClient\App;
use MoOauthClient\Backup\EnvVarResolver;
class MOUtils
{
    const FREE = 0;
    const STANDARD = 1;
    const PREMIUM = 2;
    const MULTISITE_PREMIUM = 3;
    const ENTERPRISE = 4;
    const ALL_INCLUSIVE_SINGLE_SITE = 5;
    const MULTISITE_ENTERPRISE = 6;
    const ALL_INCLUSIVE_MULTISITE = 7;
    private $is_multisite = false;
    public function __construct()
    {
        remove_action("\x61\x64\x6d\x69\156\137\156\157\164\x69\143\x65\163", array($this, "\155\x6f\x5f\x6f\x61\165\164\x68\137\x73\x75\143\x63\x65\x73\x73\137\155\145\163\x73\x61\147\x65"));
        remove_action("\x61\144\155\x69\x6e\x5f\156\157\164\151\x63\145\163", array($this, "\155\x6f\x5f\157\x61\x75\x74\150\x5f\145\162\x72\x6f\x72\137\155\x65\x73\163\141\x67\145"));
        $this->is_multisite = boolval(get_site_option("\x6d\x6f\x5f\x6f\x61\165\164\x68\x5f\x69\163\x4d\165\x6c\164\151\123\151\164\x65\120\x6c\x75\x67\x69\156\x52\145\161\x75\145\163\x74\145\x64")) ? true : ($this->is_multisite_versi() ? true : false);
    }
    public function mo_oauth_success_message()
    {
        $Cr = "\x65\x72\x72\x6f\x72";
        $Ln = $this->mo_oauth_client_get_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION);
        $TE = array("\141" => array("\150\162\x65\x66" => array(), "\164\141\162\147\145\x74" => array()));
        echo "\74\144\x69\x76\x20\143\x6c\141\x73\163\x3d\47" . esc_attr($Cr) . "\47\76\x20\x3c\x70\x3e" . wp_kses($Ln, $TE) . "\x3c\x2f\160\x3e\x3c\57\x64\151\x76\x3e";
    }
    public function mo_oauth_error_message()
    {
        $Cr = "\165\160\144\x61\x74\145\144";
        $Ln = $this->mo_oauth_client_get_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION);
        $TE = array("\141" => array("\x68\x72\x65\x66" => array(), "\x74\x61\x72\x67\145\x74" => array()));
        echo "\x3c\x64\x69\166\40\x63\154\141\x73\x73\75\x27" . esc_attr($Cr) . "\x27\x3e\x3c\160\76" . wp_kses($Ln, $TE) . "\x3c\x2f\160\76\x3c\57\x64\151\166\76";
    }
    public function mo_oauth_show_success_message()
    {
        $Pn = is_multisite() && $this->is_multisite_versi() ? "\x6e\x65\164\167\x6f\162\x6b\x5f" : '';
        remove_action("{$Pn}\x61\x64\x6d\151\x6e\137\x6e\x6f\x74\151\x63\x65\163", array($this, "\x6d\x6f\137\157\x61\165\x74\150\137\163\x75\x63\x63\145\163\163\x5f\x6d\x65\163\163\x61\147\x65"));
        add_action("{$Pn}\141\144\155\x69\156\137\156\x6f\164\x69\143\145\x73", array($this, "\155\x6f\x5f\157\141\x75\x74\x68\x5f\x65\162\x72\x6f\162\137\x6d\x65\163\x73\x61\147\145"));
    }
    public function mo_oauth_show_error_message()
    {
        $Pn = is_multisite() && $this->is_multisite_versi() ? "\156\x65\164\167\x6f\162\x6b\137" : '';
        remove_action("{$Pn}\141\144\155\x69\x6e\137\x6e\x6f\164\151\x63\x65\163", array($this, "\x6d\157\x5f\x6f\x61\165\x74\x68\x5f\x65\x72\x72\x6f\x72\x5f\x6d\x65\163\163\141\147\x65"));
        add_action("{$Pn}\x61\144\x6d\151\x6e\x5f\156\157\x74\x69\143\x65\163", array($this, "\155\157\137\157\x61\165\x74\x68\x5f\x73\x75\x63\x63\x65\163\x73\x5f\x6d\x65\163\x73\141\x67\x65"));
    }
    public function mo_oauth_client_filter_error($cJ)
    {
        $cJ = apply_filters("\155\x6f\x5f\x6f\141\165\x74\x68\137\155\x6f\x64\151\x66\171\137\x65\x72\x72\157\162", $cJ);
        return $cJ;
    }
    public function mo_oauth_is_customer_registered()
    {
        $Rd = $this->mo_oauth_client_get_option("\155\157\x5f\x6f\x61\165\x74\150\x5f\x61\x64\155\x69\x6e\x5f\x65\155\x61\x69\154");
        $S9 = $this->mo_oauth_client_get_option("\x6d\157\x5f\x6f\x61\165\x74\x68\137\141\x64\x6d\151\x6e\137\x63\x75\x73\x74\157\x6d\x65\162\137\x6b\145\171");
        if (!$Rd || !$S9 || !is_numeric(trim($S9))) {
            goto PA;
        }
        return 1;
        goto mA;
        PA:
        return 0;
        mA:
    }
    public function mooauthencrypt($Ni)
    {
        $W3 = $this->mo_oauth_client_get_option("\x63\165\163\164\157\155\x65\x72\137\x74\x6f\x6b\145\x6e");
        if ($W3) {
            goto nx;
        }
        return "\x66\141\x6c\163\145";
        nx:
        $W3 = str_split(str_pad('', strlen($Ni), $W3, STR_PAD_RIGHT));
        $Pk = str_split($Ni);
        foreach ($Pk as $vg => $iE) {
            $EB = ord($iE) + ord($W3[$vg]);
            $Pk[$vg] = chr($EB > 255 ? $EB - 256 : $EB);
            SP:
        }
        hI:
        return base64_encode(join('', $Pk));
    }
    public function mooauthdecrypt($Ni)
    {
        $Ni = base64_decode($Ni);
        $W3 = $this->mo_oauth_client_get_option("\x63\165\163\x74\x6f\x6d\145\162\137\164\x6f\x6b\x65\156");
        if ($W3) {
            goto Xi;
        }
        return "\x66\x61\x6c\163\145";
        Xi:
        $W3 = str_split(str_pad('', strlen($Ni), $W3, STR_PAD_RIGHT));
        $Pk = str_split($Ni);
        foreach ($Pk as $vg => $iE) {
            $EB = ord($iE) - ord($W3[$vg]);
            $Pk[$vg] = chr($EB < 0 ? $EB + 256 : $EB);
            Bl:
        }
        yU:
        return join('', $Pk);
    }
    public function mo_oauth_check_empty_or_null($Vs)
    {
        if (!(!isset($Vs) || empty($Vs))) {
            goto aW;
        }
        return true;
        aW:
        return false;
    }
    public function is_multisite_plan()
    {
        return $this->is_multisite;
    }
    public function mo_oauth_is_curl_installed()
    {
        if (in_array("\143\165\x72\x6c", get_loaded_extensions())) {
            goto JR;
        }
        return 0;
        goto vf;
        JR:
        return 1;
        vf:
    }
    public function mo_oauth_show_curl_error()
    {
        if (!($this->mo_oauth_is_curl_installed() === 0)) {
            goto QH;
        }
        $this->mo_oauth_client_update_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION, "\74\x61\x20\150\x72\145\146\x3d\x22\x68\x74\164\x70\x3a\x2f\x2f\x70\x68\x70\56\156\145\x74\x2f\x6d\141\156\165\141\x6c\x2f\x65\156\x2f\x63\165\x72\x6c\x2e\x69\156\163\164\141\x6c\154\x61\164\x69\157\156\56\160\150\160\x22\x20\164\x61\x72\x67\145\x74\75\x22\137\x62\154\x61\156\x6b\42\76\120\x48\x50\x20\x43\x55\x52\x4c\x20\145\x78\164\145\x6e\163\151\157\x6e\74\57\141\x3e\40\x69\163\x20\156\157\x74\x20\151\x6e\x73\164\141\x6c\x6c\x65\x64\40\157\162\40\144\151\x73\x61\142\x6c\145\144\x2e\40\x50\x6c\145\x61\163\x65\x20\145\156\141\x62\x6c\x65\40\x69\164\40\x74\x6f\x20\x63\157\x6e\x74\151\x6e\x75\145\x2e");
        $this->mo_oauth_show_error_message();
        return;
        QH:
    }
    public function mo_oauth_is_clv()
    {
        $EY = $this->mo_oauth_client_get_option("\x6d\x6f\x5f\157\x61\x75\164\x68\x5f\x6c\x76");
        $EY = boolval($EY) ? $this->mooauthdecrypt($EY) : "\x66\141\154\163\145";
        $EY = !empty($this->mo_oauth_client_get_option("\155\x6f\137\x6f\x61\165\x74\x68\x5f\154\x6b")) && "\164\x72\165\145" === $EY ? 1 : 0;
        if (!($EY === 0)) {
            goto gY;
        }
        return $this->verify_lk();
        gY:
        return $EY;
    }
    public function mo_oauth_is_cld()
    {
        if (!(empty($this->mo_oauth_client_get_option("\155\157\x5f\x6f\141\x75\x74\150\137\154\x64")) || empty($this->mo_oauth_client_get_option("\x63\165\163\x74\x6f\x6d\145\162\137\164\x6f\x6b\145\156")))) {
            goto Vz;
        }
        return 1;
        Vz:
        $EY = $this->mo_oauth_client_get_option("\x6d\x6f\x5f\x6f\x61\x75\x74\x68\x5f\x6c\144");
        $EY = "\164\x72\165\145" === $this->mooauthdecrypt($EY) ? 1 : 0;
        return $EY;
    }
    public function mo_oauth_hbca_xyake()
    {
        if ($this->mo_oauth_is_customer_registered()) {
            goto f2;
        }
        return false;
        f2:
        if ($this->mo_oauth_client_get_option("\x6d\157\x5f\157\141\165\x74\x68\137\141\x64\x6d\151\156\137\x63\x75\x73\x74\157\155\145\162\x5f\153\x65\171") > 138200) {
            goto Im;
        }
        return false;
        goto J_;
        Im:
        return true;
        J_:
    }
    public function get_default_app($ic, $H1 = false)
    {
        if ($ic) {
            goto tx;
        }
        return false;
        tx:
        $sM = false;
        $RE = file_get_contents(MOC_DIR . "\x72\x65\163\x6f\x75\162\x63\x65\163\57\x61\160\x70\x5f\143\x6f\x6d\x70\x6f\x6e\145\156\164\163\57\x64\145\x66\141\165\x6c\x74\141\x70\x70\163\56\152\163\157\156", true);
        $nq = json_decode($RE, $H1);
        foreach ($nq as $fv => $xr) {
            if (!($fv === $ic)) {
                goto UJ;
            }
            if ($H1) {
                goto Ig;
            }
            $xr->appId = $fv;
            goto kD;
            Ig:
            $xr["\x61\160\x70\111\144"] = $fv;
            kD:
            return $xr;
            UJ:
            K4:
        }
        CQ:
        return false;
    }
    public function get_plugin_config()
    {
        $vV = $this->mo_oauth_client_get_option("\155\157\137\157\x61\165\164\x68\137\143\154\x69\145\156\164\x5f\x63\x6f\156\146\x69\147");
        return !$vV || empty($vV) ? new Config(array()) : $vV;
    }
    public function get_app_list()
    {
        return $this->mo_oauth_client_get_option("\x6d\x6f\x5f\x6f\141\x75\164\x68\137\141\160\x70\163\137\x6c\151\163\x74") ? $this->mo_oauth_client_get_option("\155\157\x5f\x6f\x61\165\164\150\x5f\x61\x70\160\163\137\154\x69\163\x74") : false;
    }
    public function get_app_by_name($ua = '')
    {
        $qM = $this->get_app_list();
        if ($qM) {
            goto lq;
        }
        return false;
        lq:
        if (!('' === $ua || false === $ua)) {
            goto BZ;
        }
        $o0 = array_values($qM);
        return isset($o0[0]) ? $o0[0] : false;
        BZ:
        foreach ($qM as $Rf => $ec) {
            if (!($ua === $Rf)) {
                goto St;
            }
            return $ec;
            St:
            if (!((int) $ua === $Rf)) {
                goto OY;
            }
            return $ec;
            OY:
            sI:
        }
        mf:
        return false;
    }
    public function get_default_app_by_code_name($ua = '')
    {
        $qM = $this->mo_oauth_client_get_option("\x6d\157\137\157\x61\165\x74\x68\x5f\141\x70\x70\x73\137\x6c\151\x73\164") ? $this->mo_oauth_client_get_option("\x6d\x6f\x5f\157\141\165\x74\x68\x5f\x61\x70\160\163\137\x6c\151\163\x74") : false;
        if ($qM) {
            goto AK;
        }
        return false;
        AK:
        if (!('' === $ua)) {
            goto T9;
        }
        $o0 = array_values($qM);
        return isset($o0[0]) ? $o0[0] : false;
        T9:
        foreach ($qM as $Rf => $ec) {
            $uZ = $ec->get_app_name();
            if (!($ua === $uZ)) {
                goto n7;
            }
            return $this->get_default_app($ec->get_app_config("\141\160\x70\x5f\x74\x79\160\145"), true);
            n7:
            MN:
        }
        qm:
        return false;
    }
    public function set_app_by_name($ua, $Eu)
    {
        $qM = $this->mo_oauth_client_get_option("\x6d\x6f\137\x6f\141\x75\x74\150\x5f\141\160\x70\163\x5f\154\x69\163\x74") ? $this->mo_oauth_client_get_option("\155\157\137\x6f\141\x75\x74\x68\137\141\160\160\163\x5f\154\151\x73\x74") : false;
        if ($qM) {
            goto A3;
        }
        return false;
        A3:
        foreach ($qM as $Rf => $ec) {
            if (!(gettype($Rf) === "\x69\156\164\145\147\x65\x72")) {
                goto Ck;
            }
            $Rf = strval($Rf);
            Ck:
            if (!($ua === $Rf)) {
                goto Lo;
            }
            $qM[$Rf] = new App($Eu);
            $qM[$Rf]->set_app_name($Rf);
            $this->mo_oauth_client_update_option("\x6d\157\x5f\x6f\141\165\164\x68\x5f\x61\160\x70\163\137\154\x69\163\164", $qM);
            return true;
            Lo:
            Hy:
        }
        Oa:
        return false;
    }
    public function mo_oauth_jhuyn_jgsukaj($Oq, $go)
    {
        return $this->mo_oauth_jkhuiysuayhbw($Oq, $go);
    }
    public function mo_oauth_jkhuiysuayhbw($uR, $R7)
    {
        $u7 = 0;
        $gn = false;
        $mg = $this->mo_oauth_client_get_option("\155\x6f\x5f\x6f\x61\165\x74\x68\x5f\x61\x75\164\x68\157\162\x69\172\141\164\151\x6f\x6e\163");
        if (empty($mg)) {
            goto rn;
        }
        $u7 = $this->mo_oauth_client_get_option("\x6d\x6f\x5f\x6f\x61\x75\164\x68\137\x61\x75\164\150\x6f\162\151\x7a\141\164\x69\157\x6e\x73");
        rn:
        $user = $this->mo_oauth_hjsguh_kiishuyauh878gs($uR, $R7);
        if (!$user) {
            goto sV;
        }
        ++$u7;
        sV:
        $this->mo_oauth_client_update_option("\x6d\x6f\137\x6f\x61\x75\164\x68\137\141\165\164\150\157\x72\151\172\141\x74\151\157\x6e\x73", $u7);
        if (!($u7 >= 10)) {
            goto EO;
        }
        $e6 = base64_decode("\142\x57\x39\146\x62\x32\x46\61\x64\x47\x68\146\x5a\155\170\x68\132\x77\x3d\75");
        $this->mo_oauth_client_update_option($e6, true);
        EO:
        return $user;
    }
    public function mo_oauth_hjsguh_kiishuyauh878gs($Rd, $ee)
    {
        $Fh = 10;
        $GM = false;
        $Dj = false;
        $vV = apply_filters("\x6d\157\x5f\x6f\141\x75\164\x68\x5f\x70\x61\x73\x73\167\157\162\x64\x5f\160\157\154\151\x63\171\x5f\155\141\x6e\x61\x67\x65\162", $Fh);
        if (!is_array($vV)) {
            goto iR;
        }
        $Fh = intval($vV["\160\141\163\163\x77\157\162\144\x5f\154\145\x6e\147\164\150"]);
        $GM = $vV["\x73\160\145\143\x69\x61\154\137\143\150\141\162\x61\143\164\x65\x72\x73"];
        $Dj = $vV["\x65\170\164\x72\x61\137\163\160\145\x63\x69\141\154\x5f\x63\x68\141\x72\x61\143\164\145\x72\x73"];
        iR:
        $kw = wp_generate_password($Fh, $GM, $Dj);
        $Ec = is_email($Rd) ? wp_create_user($Rd, $kw, $Rd) : wp_create_user($Rd, $kw);
        $b9 = array("\x49\104" => $Ec, "\165\x73\145\162\137\x65\x6d\141\151\154" => $Rd, "\x75\x73\x65\x72\137\x6c\157\x67\151\156" => $ee, "\165\163\145\162\x5f\x6e\x69\x63\145\x6e\141\x6d\145" => $ee, "\146\x69\162\163\x74\137\156\x61\155\145" => $ee);
        do_action("\165\163\145\x72\137\162\x65\x67\x69\x73\164\145\162", $Ec, $b9);
        $user = get_user_by("\154\x6f\147\x69\x6e", $Rd);
        wp_update_user(array("\x49\104" => $Ec, "\146\151\162\x73\x74\137\x6e\141\x6d\145" => $ee));
        return $user;
    }
    public function check_versi($Xl)
    {
        return $this->get_versi() >= $Xl;
    }
    public function is_multisite_versi()
    {
        return $this->get_versi() >= 6 || $this->get_versi() == 3;
    }
    public function get_versi()
    {
        return VERSION === "\155\157\137\155\x75\154\x74\x69\163\x69\164\x65\x5f\141\x6c\154\x5f\x69\156\143\154\165\x73\151\166\x65\137\x76\145\x72\163\x69\157\156" ? self::ALL_INCLUSIVE_MULTISITE : (VERSION === "\155\x6f\x5f\155\x75\x6c\x74\151\x73\151\x74\145\137\160\x72\145\155\151\165\x6d\137\x76\145\162\x73\151\157\x6e" ? self::MULTISITE_PREMIUM : (VERSION === "\155\x6f\137\x6d\x75\x6c\x74\x69\x73\x69\x74\145\137\x65\x6e\x74\x65\x72\160\162\151\163\x65\137\x76\145\x72\x73\151\157\x6e" ? self::MULTISITE_ENTERPRISE : (VERSION === "\x6d\157\137\x61\x6c\x6c\x5f\x69\x6e\x63\154\x75\163\151\166\x65\137\166\145\162\163\x69\x6f\156" ? self::ALL_INCLUSIVE_SINGLE_SITE : (VERSION === "\155\157\137\x65\x6e\x74\x65\162\160\162\151\x73\145\137\166\145\162\163\151\157\x6e" ? self::ENTERPRISE : (VERSION === "\x6d\x6f\x5f\160\162\145\x6d\151\x75\x6d\137\166\145\x72\163\x69\x6f\x6e" ? self::PREMIUM : (VERSION === "\155\x6f\x5f\x73\164\x61\156\144\141\x72\x64\x5f\x76\x65\x72\x73\x69\157\156" ? self::STANDARD : self::FREE))))));
    }
    public function get_plan_type_versi()
    {
        switch ($this->get_versi()) {
            case self::ALL_INCLUSIVE_MULTISITE:
                return "\x41\x4c\x4c\x5f\111\116\103\114\125\123\111\126\x45\x5f\115\x55\x4c\124\x49\123\x49\124\105";
            case self::MULTISITE_PREMIUM:
                return "\x4d\x55\114\124\111\x53\111\x54\105\137\120\x52\x45\115\x49\125\x4d";
            case self::MULTISITE_ENTERPRISE:
                return "\x4d\x55\114\124\x49\x53\111\124\105\x5f\105\116\x54\105\x52\x50\x52\x49\123\105";
            case self::ALL_INCLUSIVE_SINGLE_SITE:
                return "\105\116\124\x45\x52\x50\x52\x49\123\x45";
            case self::ENTERPRISE:
                return "\x45\x4e\x54\105\122\x50\122\111\x53\105";
            case self::PREMIUM:
                return '';
            case self::STANDARD:
                return "\x53\x54\x41\x4e\x44\x41\x52\x44";
            case self::FREE:
            default:
                return "\106\x52\x45\x45";
        }
        vz:
        l0:
    }
    public function get_versi_str()
    {
        switch ($this->get_versi()) {
            case self::ALL_INCLUSIVE_MULTISITE:
                return "\101\x4c\114\137\x49\x4e\103\x4c\125\123\x49\x56\105\x5f\115\x55\114\124\111\123\111\x54\105";
            case self::MULTISITE_PREMIUM:
                return "\115\x55\114\x54\111\123\111\124\x45\x5f\120\x52\105\x4d\111\x55\x4d";
            case self::MULTISITE_ENTERPRISE:
                return "\x4d\125\114\x54\111\123\x49\124\105\137\105\x4e\x54\x45\122\120\122\x49\x53\105";
            case self::ALL_INCLUSIVE_SINGLE_SITE:
                return "\x41\x4c\114\x5f\x49\116\x43\114\x55\x53\x49\126\105\137\123\x49\116\107\x4c\x45\x5f\x53\111\124\x45";
            case self::ENTERPRISE:
                return "\x45\116\124\105\122\x50\x52\x49\x53\105";
            case self::PREMIUM:
                return "\x50\x52\105\x4d\111\x55\x4d";
            case self::STANDARD:
                return "\123\x54\x41\116\104\101\122\x44";
            case self::FREE:
            default:
                return "\106\x52\105\105";
        }
        UN:
        a1:
    }
    public function mo_oauth_client_get_option($Rf, $Zk = false)
    {
        $Vs = getenv(strtoupper($Rf));
        if (!$Vs) {
            goto GY;
        }
        $Vs = EnvVarResolver::resolve_var($Rf, $Vs);
        goto GO;
        GY:
        $Vs = is_multisite() && $this->is_multisite && $this->is_multisite_versi() ? get_site_option($Rf, $Zk) : get_option($Rf, $Zk);
        GO:
        if (!(!$Vs || $Zk == $Vs)) {
            goto mC;
        }
        return $Zk;
        mC:
        return $Vs;
    }
    public function mo_oauth_client_update_option($Rf, $Vs)
    {
        return is_multisite() && $this->is_multisite && $this->is_multisite_versi() ? update_site_option($Rf, $Vs) : update_option($Rf, $Vs);
    }
    public function mo_oauth_client_delete_option($Rf)
    {
        return is_multisite() && $this->is_multisite ? delete_site_option($Rf) : delete_option($Rf);
    }
    public function mo_oauth_client_get_main_domain_name()
    {
        if (is_multisite() && $this->is_multisite_versi()) {
            goto kb;
        }
        $NH = site_url();
        goto D_;
        kb:
        if (defined("\x44\x4f\115\101\111\116\137\x43\125\122\122\105\x4e\124\x5f\x53\x49\x54\105")) {
            goto lz;
        }
        $U1 = get_sites();
        $Fk = get_blog_details("\x31");
        $NH = $Fk->domain;
        goto Da;
        lz:
        $NH = DOMAIN_CURRENT_SITE;
        Da:
        D_:
        return $NH;
    }
    public function array_overwrite($rO, $IQ, $eg)
    {
        if ($eg) {
            goto v1;
        }
        array_push($rO, $IQ);
        return array_unique($rO);
        v1:
        foreach ($IQ as $Rf => $Vs) {
            $rO[$Rf] = $Vs;
            N9:
        }
        FE:
        return $rO;
    }
    public function gen_rand_str($Fh = 10)
    {
        $du = "\141\x62\x63\x64\x65\146\x67\x68\151\x6a\x6b\x6c\x6d\156\157\160\161\x72\163\x74\165\x76\x77\170\171\172\101\x42\103\x44\105\x46\107\110\x49\112\x4b\114\x4d\x4e\x4f\x50\121\122\123\x54\125\x56\127\130\x59\132";
        $CJ = strlen($du);
        $CZ = '';
        $pD = 0;
        eR:
        if (!($pD < $Fh)) {
            goto XR;
        }
        $CZ .= $du[rand(0, $CJ - 1)];
        zT:
        $pD++;
        goto eR;
        XR:
        return $CZ;
    }
    public function update_test_config_result($ua, $Lc)
    {
        $TT = $this->mo_oauth_client_get_option("\155\157\137\x74\145\x73\x74\137\x63\157\x6e\x66\151\147");
        if ($TT) {
            goto MI;
        }
        $TT = [];
        MI:
        $TT[$ua] = $Lc;
        $this->mo_oauth_client_update_option("\x6d\x6f\137\164\145\x73\x74\137\143\157\x6e\x66\151\147", $TT);
    }
    public function parse_url($QU)
    {
        $sM = array();
        $Q8 = explode("\77", $QU);
        $sM["\x68\157\x73\164"] = $Q8[0];
        $sM["\x71\x75\x65\162\171"] = isset($Q8[1]) && '' !== $Q8[1] ? $Q8[1] : '';
        if (!(empty($sM["\x71\x75\x65\x72\x79"]) || '' === $sM["\161\165\x65\x72\x79"])) {
            goto Zj;
        }
        return $sM;
        Zj:
        $ZH = [];
        foreach (explode("\x26", $sM["\x71\165\x65\x72\x79"]) as $ST) {
            $Q8 = explode("\75", $ST);
            if (!(is_array($Q8) && count($Q8) === 2)) {
                goto zF;
            }
            $ZH[str_replace("\141\155\160\73", '', $Q8[0])] = $Q8[1];
            zF:
            if (!(is_array($Q8) && "\x73\x74\x61\x74\145" === $Q8[0])) {
                goto C_;
            }
            $Q8 = explode("\163\x74\x61\164\145\75", $ST);
            $ZH["\163\164\x61\164\145"] = $Q8[1];
            C_:
            gk:
        }
        pE:
        $sM["\161\x75\145\x72\x79"] = is_array($ZH) && !empty($ZH) ? $ZH : [];
        return $sM;
    }
    public function generate_url($Xs)
    {
        if (!(!is_array($Xs) || empty($Xs))) {
            goto i5;
        }
        return '';
        i5:
        if (isset($Xs["\x68\x6f\163\x74"])) {
            goto Jh;
        }
        return '';
        Jh:
        $QU = $Xs["\x68\157\163\x74"];
        $eB = '';
        $pD = 0;
        foreach ($Xs["\161\165\x65\162\x79"] as $JG => $Vs) {
            if (!($pD !== 0)) {
                goto hj;
            }
            $eB .= "\46";
            hj:
            $eB .= "{$JG}\75{$Vs}";
            $pD += 1;
            Ww:
        }
        Sv:
        return $QU . "\77" . $eB;
    }
    public function getnestedattribute($OV, $Rf, $nV = false)
    {
        if (!($Rf == '')) {
            goto xc;
        }
        return '';
        xc:
        if (!filter_var($Rf, FILTER_VALIDATE_URL)) {
            goto Zm;
        }
        if (isset($OV[$Rf])) {
            goto fd;
        }
        return '';
        goto Lg;
        fd:
        return $OV[$Rf];
        Lg:
        Zm:
        if (!(isset($OV[$Rf]) && !is_array($OV[$Rf]))) {
            goto ua;
        }
        return $OV[$Rf];
        ua:
        $F6 = explode("\56", $Rf);
        if (count($F6) > 1) {
            goto i6;
        }
        if (isset($OV[$Rf]) && is_array($OV[$Rf])) {
            goto sB;
        }
        $hu = $F6[0];
        if (isset($OV[$hu])) {
            goto hG;
        }
        return '';
        goto XI;
        hG:
        if (is_array($OV[$hu])) {
            goto nE;
        }
        return $OV[$hu];
        goto yN;
        nE:
        return $OV[$hu][0];
        yN:
        XI:
        goto K2;
        sB:
        if (!(count($OV[$Rf]) >= 1 && $nV != false)) {
            goto N0;
        }
        return $OV[$Rf];
        N0:
        if (!isset($OV[$Rf][0])) {
            goto t_;
        }
        return $OV[$Rf][0];
        t_:
        if (!is_array($OV[$Rf])) {
            goto JO;
        }
        return array_key_first($OV[$Rf]);
        JO:
        K2:
        goto Tf;
        i6:
        $hu = $F6[0];
        if (!isset($OV[$hu])) {
            goto ep;
        }
        $ug = array_count_values($F6);
        if (!($ug[$hu] > 1)) {
            goto W3;
        }
        $Rf = substr_replace($Rf, '', 0, strlen($hu));
        $Rf = trim($Rf, "\56");
        return $this->getnestedattribute($OV[$hu], $Rf, $nV);
        W3:
        return $this->getnestedattribute($OV[$hu], str_replace($hu . "\x2e", '', $Rf), $nV);
        ep:
        Tf:
    }
    public function get_client_ip()
    {
        $DY = '';
        if (getenv("\110\124\x54\120\137\103\114\x49\105\x4e\124\137\111\x50")) {
            goto xW;
        }
        if (getenv("\110\124\x54\x50\137\x58\x5f\106\x4f\122\127\101\122\x44\105\x44\137\106\117\x52")) {
            goto Hv;
        }
        if (getenv("\110\x54\124\x50\137\130\x5f\x46\117\x52\x57\x41\x52\104\105\104")) {
            goto mD;
        }
        if (getenv("\x48\124\124\120\x5f\106\x4f\122\127\101\122\104\x45\104\137\x46\x4f\x52")) {
            goto Y1;
        }
        if (getenv("\x48\x54\124\x50\137\106\x4f\x52\x57\101\122\x44\105\104")) {
            goto KQ;
        }
        if (getenv("\x52\x45\x4d\117\124\x45\137\x41\x44\104\122")) {
            goto uW;
        }
        $DY = "\125\x4e\x4b\116\x4f\x57\x4e";
        goto u6;
        xW:
        $DY = getenv("\110\124\124\x50\x5f\x43\x4c\x49\x45\x4e\124\137\111\x50");
        goto u6;
        Hv:
        $DY = getenv("\x48\124\124\x50\x5f\130\137\x46\117\x52\x57\101\122\x44\x45\104\137\106\x4f\122");
        goto u6;
        mD:
        $DY = getenv("\x48\124\124\120\x5f\130\137\106\x4f\x52\127\x41\122\104\105\104");
        goto u6;
        Y1:
        $DY = getenv("\110\x54\124\120\x5f\x46\117\122\127\101\x52\x44\105\104\137\106\x4f\122");
        goto u6;
        KQ:
        $DY = getenv("\x48\x54\x54\120\x5f\x46\117\x52\127\101\x52\104\105\104");
        goto u6;
        uW:
        $DY = getenv("\122\x45\x4d\117\124\x45\x5f\101\104\x44\122");
        u6:
        return $DY;
    }
    public function get_current_url()
    {
        return (isset($_SERVER["\110\x54\124\120\123"]) ? "\x68\164\x74\160\x73" : "\x68\164\164\x70") . "\72\x2f\x2f{$_SERVER["\x48\124\124\120\x5f\110\x4f\x53\124"]}{$_SERVER["\x52\105\121\x55\x45\x53\124\x5f\125\122\x49"]}";
    }
    public function get_all_headers()
    {
        $yc = [];
        foreach ($_SERVER as $ee => $Vs) {
            if (!(substr($ee, 0, 5) == "\x48\x54\124\x50\x5f")) {
                goto in;
            }
            $yc[str_replace("\x20", "\55", ucwords(strtolower(str_replace("\137", "\x20", substr($ee, 5)))))] = $Vs;
            in:
            UT:
        }
        Xf:
        $yc = array_change_key_case($yc, CASE_UPPER);
        return $yc;
    }
    public function store_info($TL = '', $Vs = false)
    {
        if (!('' === $TL || !$Vs)) {
            goto FP;
        }
        return;
        FP:
        setcookie($TL, $Vs);
    }
    public function redirect_user($QU = false, $BF = false)
    {
        if (!(false === $QU)) {
            goto hR;
        }
        return;
        hR:
        if (!$BF) {
            goto db;
        }
        echo "\x9\x9\11\74\163\143\x72\151\x70\x74\x3e\xa\11\x9\11\x9\166\x61\x72\x20\155\171\x57\151\x6e\144\x6f\167\x20\x3d\40\167\x69\x6e\144\157\167\56\157\160\145\156\x28\x22";
        echo esc_url($QU);
        echo "\42\54\x20\x22\124\145\x73\164\x20\x43\x6f\x6e\x66\x69\x67\165\162\x61\x74\151\x6f\x6e\x22\54\40\42\167\x69\x64\164\150\x3d\x36\x30\60\54\x20\150\145\151\x67\x68\x74\x3d\x36\x30\x30\x22\51\73\xa\11\11\11\11\x77\150\x69\x6c\145\50\61\x29\x20\x7b\xa\x9\11\11\11\x9\151\x66\50\x6d\x79\x57\151\x6e\144\157\x77\x2e\x63\154\157\x73\x65\x64\x28\x29\x29\x20\173\12\11\x9\x9\x9\11\11\x24\50\x64\157\143\165\x6d\x65\156\164\51\x2e\x74\162\151\x67\x67\145\162\50\42\143\x6f\x6e\x66\x69\147\x5f\164\145\163\x74\x65\x64\x22\51\73\xa\x9\11\x9\11\x9\11\x62\162\145\141\x6b\x3b\xa\11\11\x9\x9\11\x7d\x20\x65\154\x73\x65\40\x7b\143\x6f\156\164\x69\x6e\165\145\73\175\xa\x9\11\11\x9\175\12\11\11\x9\x3c\57\x73\x63\x72\151\160\x74\76\12\11\11\11";
        db:
        echo "\11\x9\74\x73\x63\162\151\160\164\76\12\11\x9\11\167\x69\156\144\157\167\56\x6c\x6f\143\x61\x74\151\x6f\x6e\x2e\x72\x65\160\154\141\x63\145\x28\x22";
        echo esc_url($QU);
        echo "\42\51\x3b\xa\x9\x9\x3c\x2f\x73\x63\x72\151\x70\164\x3e\12\x9\x9";
        exit;
    }
    public function is_ajax_request()
    {
        return defined("\x44\117\111\116\107\x5f\101\x4a\101\x58") && DOING_AJAX;
    }
    public function deactivate_plugin()
    {
        $this->mo_oauth_client_delete_option("\x68\157\163\x74\137\156\141\x6d\145");
        $this->mo_oauth_client_delete_option("\x6d\x6f\x5f\x6f\141\165\x74\x68\x5f\x63\x6c\x69\145\156\164\x5f\165\x70\x64\141\164\x65\137\143\150\x65\x63\x6b\137\x77\x70\x5f\x36\137\x38");
        $this->mo_oauth_client_delete_option("\x6e\145\167\137\162\145\147\151\163\164\162\141\164\x69\x6f\x6e");
        $this->mo_oauth_client_delete_option("\x6d\157\137\x6f\141\165\164\x68\x5f\x61\x64\155\x69\x6e\x5f\160\150\x6f\156\x65");
        $this->mo_oauth_client_delete_option("\166\145\x72\151\x66\x79\137\x63\165\x73\164\157\155\145\162");
        $this->mo_oauth_client_delete_option("\155\x6f\x5f\x6f\141\x75\x74\x68\137\x61\x64\x6d\x69\x6e\137\143\165\163\x74\157\x6d\145\162\137\153\145\171");
        $this->mo_oauth_client_delete_option("\x6d\157\x5f\x6f\141\165\x74\150\x5f\141\x64\155\x69\156\137\141\160\151\x5f\153\x65\x79");
        $this->mo_oauth_client_delete_option("\x6d\157\137\x6f\x61\x75\164\150\x5f\x6e\x65\167\137\x63\x75\x73\164\x6f\x6d\x65\x72");
        $this->mo_oauth_client_delete_option("\x63\165\163\x74\157\x6d\x65\x72\137\x74\x6f\x6b\145\156");
        $this->mo_oauth_client_delete_option(\MoOAuthConstants::PANEL_MESSAGE_OPTION);
        $this->mo_oauth_client_delete_option("\x6d\x6f\x5f\157\x61\165\164\x68\x5f\x72\x65\147\x69\x73\x74\x72\x61\164\x69\157\156\x5f\163\164\x61\x74\x75\x73");
        $this->mo_oauth_client_delete_option("\155\x6f\137\157\141\x75\164\150\137\x6e\x65\x77\137\x63\x75\x73\x74\157\155\145\x72");
        $this->mo_oauth_client_delete_option("\x6e\x65\167\137\x72\145\147\151\163\x74\162\x61\164\151\157\156");
        $this->mo_oauth_client_delete_option("\x6d\x6f\137\157\141\x75\x74\x68\137\x6c\x6f\x67\x69\x6e\137\x69\x63\x6f\x6e\137\x63\x75\x73\x74\x6f\155\137\x68\145\x69\147\x68\164");
        $this->mo_oauth_client_delete_option("\x6d\157\x5f\157\141\165\x74\x68\x5f\x6c\157\x67\151\x6e\x5f\x69\x63\x6f\156\137\x63\165\163\164\157\155\137\163\151\x7a\x65");
        $this->mo_oauth_client_delete_option("\155\157\137\x6f\141\165\164\150\137\x6c\157\147\x69\156\137\151\x63\157\156\x5f\143\x75\x73\164\157\x6d\137\143\x6f\x6c\x6f\x72");
        $this->mo_oauth_client_delete_option("\x6d\157\x5f\157\x61\165\x74\x68\137\154\x6f\x67\151\156\137\x69\143\157\x6e\x5f\143\x75\163\164\157\155\137\x62\157\x75\x6e\x64\141\x72\x79");
        $this->mo_oauth_client_delete_option("\x6d\x6f\137\x6f\x61\x75\164\150\x5f\154\x69\143\x65\156\x73\145\137\x65\x78\160\x69\162\171\137\x64\141\x74\x65");
        $this->mo_oauth_client_delete_option("\155\157\137\x6f\141\165\x74\x68\x5f\x73\154\145");
        $this->mo_oauth_client_delete_option("\155\x6f\x5f\157\141\165\164\150\x5f\x73\154\x65\x5f\x6d\145\x73\163\x61\x67\145");
        $this->mo_oauth_client_delete_option("\155\157\137\x6f\141\165\164\150\137\x69\x73\x4d\165\x6c\x74\151\123\151\x74\x65\120\154\165\x67\x69\x6e\x52\x65\x71\x75\145\163\x74\145\144");
        $this->mo_oauth_client_delete_option("\x6e\157\117\x66\x53\165\x62\123\x69\164\145\163");
    }
    public function base64url_encode($iB)
    {
        return rtrim(strtr(base64_encode($iB), "\x2b\57", "\x2d\137"), "\75");
    }
    public function base64url_decode($iB)
    {
        return base64_decode(str_pad(strtr($iB, "\55\137", "\53\57"), strlen($iB) % 4, "\75", STR_PAD_RIGHT));
    }
    function export_plugin_config($Gv = false)
    {
        $Dg = [];
        $ii = [];
        $v7 = [];
        $Dg = $this->get_plugin_config();
        $ii = get_site_option("\155\157\137\157\141\165\x74\x68\x5f\x61\160\x70\x73\x5f\154\x69\163\164");
        if (empty($Dg)) {
            goto Ji;
        }
        $Dg = $Dg->get_current_config();
        Ji:
        if (!is_array($ii)) {
            goto sD;
        }
        foreach ($ii as $wc => $Eu) {
            if (!is_array($Eu)) {
                goto C3;
            }
            $Eu = new App($Eu);
            C3:
            $s2 = $Eu->get_app_config('', false);
            if (!$Gv) {
                goto Kc;
            }
            unset($s2["\143\154\151\x65\x6e\x74\x5f\151\x64"]);
            unset($s2["\x63\154\x69\x65\156\x74\x5f\163\145\x63\162\x65\164"]);
            Kc:
            $v7[$wc] = $s2;
            kJ:
        }
        wg:
        sD:
        $B2 = ["\160\x6c\x75\147\x69\156\x5f\x63\157\156\x66\x69\147" => $Dg, "\141\160\x70\x5f\x63\157\156\x66\x69\147\x73" => $v7];
        $B2 = apply_filters("\155\x6f\137\x74\162\137\x67\145\164\137\x6c\x69\143\x65\x6e\163\145\x5f\x63\x6f\156\146\x69\x67", $B2);
        return $B2;
    }
    private function verify_lk()
    {
        $Bd = new \MoOauthClient\Standard\Customer();
        $YR = $this->mo_oauth_client_get_option("\x6d\157\137\x6f\141\165\164\150\137\154\x69\x63\145\156\163\145\137\x6b\145\x79");
        if (!empty($YR)) {
            goto GF;
        }
        return 0;
        GF:
        $RR = $Bd->XfskodsfhHJ($YR);
        $RR = json_decode($RR, true);
        return isset($RR["\x73\x74\x61\164\x75\163"]) && "\x53\125\x43\x43\105\x53\x53" === $RR["\x73\x74\141\164\x75\x73"];
    }
    public function is_valid_jwt($Jj = '')
    {
        $Q8 = explode("\x2e", $Jj);
        if (!(count($Q8) === 3)) {
            goto LB;
        }
        return true;
        LB:
        return false;
    }
    public function validate_appslist($qM)
    {
        if (is_array($qM)) {
            goto f_;
        }
        return false;
        f_:
        foreach ($qM as $Rf => $ec) {
            if (!$ec instanceof \MoOauthClient\App) {
                goto Cl;
            }
            goto RQ;
            Cl:
            return false;
            RQ:
        }
        aI:
        return true;
    }
    public function handle_error($cJ)
    {
        do_action("\155\157\137\164\162\137\154\x6f\x67\x69\x6e\137\145\162\x72\x6f\x72\x73", $cJ);
    }
    public function set_transient($Rf, $Vs, $LG)
    {
        return is_multisite() && $this->is_multisite ? set_site_transient($Rf, $Vs, $LG) : set_transient($Rf, $Vs, $LG);
    }
    public function get_transient($Rf)
    {
        return is_multisite() && $this->is_multisite ? get_site_transient($Rf) : get_transient($Rf);
    }
    public function delete_transient($Rf)
    {
        return is_multisite() && $this->is_multisite ? delete_site_transient($Rf) : delete_transient($Rf);
    }
}
