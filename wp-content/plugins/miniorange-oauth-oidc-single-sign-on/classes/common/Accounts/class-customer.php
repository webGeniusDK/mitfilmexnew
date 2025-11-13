<?php


namespace MoOauthClient;

class Customer
{
    public $email;
    public $phone;
    private $default_customer_key = "\x31\x36\x35\x35\65";
    private $default_api_key = "\146\106\144\x32\x58\143\x76\124\x47\104\145\x6d\132\x76\142\x77\x31\x62\143\x55\x65\x73\x4e\112\x57\x45\161\113\142\142\x55\161";
    private $host_name = '';
    private $host_key = '';
    public function __construct()
    {
        global $Qc;
        $this->host_name = $Qc->mo_oauth_client_get_option("\150\157\163\x74\x5f\x6e\141\155\x65");
        $this->email = $Qc->mo_oauth_client_get_option("\x6d\x6f\x5f\157\141\x75\164\150\137\141\144\x6d\151\156\137\145\x6d\141\151\x6c");
        $this->phone = $Qc->mo_oauth_client_get_option("\x6d\x6f\x5f\157\x61\x75\164\x68\137\x61\x64\155\151\156\137\x70\x68\157\156\x65");
    }
    public function create_customer($Zu)
    {
        global $Qc;
        $QU = $this->host_name . "\57\155\x6f\x61\163\x2f\x72\x65\x73\164\57\x63\165\x73\x74\157\155\x65\x72\57\141\144\x64";
        $EC = $Qc->mo_oauth_client_get_option("\155\x6f\x5f\x6f\141\x75\164\x68\137\x61\x64\155\x69\156\137\146\x6e\x61\155\145");
        $pC = $Qc->mo_oauth_client_get_option("\155\x6f\x5f\157\x61\165\164\x68\x5f\141\144\x6d\x69\156\x5f\x6c\x6e\141\155\145");
        $qO = $Qc->mo_oauth_client_get_option("\155\157\x5f\x6f\x61\x75\x74\x68\x5f\x61\144\155\151\x6e\x5f\143\157\155\160\x61\156\x79");
        $uB = array("\x63\157\x6d\x70\x61\156\x79\116\141\155\145" => $qO, "\x61\x72\x65\x61\117\146\111\x6e\x74\x65\x72\145\163\164" => "\x57\x50\40\x4f\x41\165\164\150\40\103\x6c\x69\x65\156\164", "\146\151\x72\x73\x74\x6e\x61\x6d\x65" => $EC, "\x6c\x61\x73\x74\156\x61\x6d\x65" => $pC, \MoOAuthConstants::EMAIL => $this->email, "\x70\150\157\x6e\x65" => $this->phone, "\x70\x61\x73\163\x77\x6f\x72\x64" => $Zu);
        $qo = wp_json_encode($uB);
        return $this->send_request([], false, $qo, [], false, $QU);
    }
    public function get_customer_key($Zu)
    {
        global $Qc;
        $QU = $this->host_name . "\57\155\x6f\141\163\57\x72\145\163\x74\57\x63\x75\163\164\x6f\x6d\145\162\57\x6b\145\x79";
        $Rd = $this->email;
        $uB = array(\MoOAuthConstants::EMAIL => $Rd, "\x70\x61\163\163\167\157\162\144" => $Zu);
        $qo = wp_json_encode($uB);
        return $this->send_request([], false, $qo, [], false, $QU);
    }
    public function add_oauth_application($ee, $wc)
    {
        global $Qc;
        $QU = $this->host_name . "\x2f\155\157\141\x73\x2f\x72\x65\163\164\x2f\x61\x70\x70\154\x69\143\x61\164\151\157\156\x2f\141\x64\x64\x6f\141\165\x74\x68";
        $S9 = $Qc->mo_oauth_client_get_option("\x6d\x6f\x5f\157\141\x75\164\x68\x5f\141\x64\155\x69\x6e\137\143\165\x73\x74\157\x6d\x65\162\137\153\145\x79");
        $Ru = $Qc->mo_oauth_client_get_option("\155\x6f\137\x6f\141\165\x74\x68\x5f" . $ee . "\137\163\x63\x6f\x70\145");
        $Sy = $Qc->mo_oauth_client_get_option("\155\x6f\137\157\x61\165\164\x68\137" . $ee . "\x5f\x63\154\151\145\156\164\137\x69\x64");
        $P6 = $Qc->mo_oauth_client_get_option("\155\x6f\137\x6f\141\165\x74\x68\137" . $ee . "\137\143\x6c\151\x65\x6e\x74\137\163\x65\143\x72\145\164");
        if (false !== $Ru) {
            goto y1;
        }
        $uB = array("\x61\160\x70\x6c\x69\x63\141\x74\x69\157\156\116\141\155\x65" => $wc, "\x63\x75\x73\164\157\155\145\x72\x49\x64" => $S9, "\x63\x6c\x69\145\x6e\x74\x49\144" => $Sy, "\143\154\151\x65\156\x74\123\145\x63\x72\145\x74" => $P6);
        goto yM;
        y1:
        $uB = array("\x61\x70\160\x6c\x69\143\141\x74\x69\157\156\x4e\x61\x6d\x65" => $wc, "\163\x63\x6f\x70\x65" => $Ru, "\143\x75\x73\x74\157\x6d\x65\x72\x49\x64" => $S9, "\143\x6c\151\145\156\164\111\x64" => $Sy, "\x63\154\151\x65\x6e\x74\x53\x65\x63\x72\145\x74" => $P6);
        yM:
        $qo = wp_json_encode($uB);
        return $this->send_request([], false, $qo, [], false, $QU);
    }
    public function submit_contact_us($Rd, $Cd, $M8, $oy = true)
    {
        global $current_user;
        global $Qc;
        wp_get_current_user();
        $Dg = $Qc->export_plugin_config(true);
        $B2 = json_encode($Dg, JSON_UNESCAPED_SLASHES);
        $S9 = $this->default_customer_key;
        $Ea = $Qc->mo_oauth_client_get_option("\155\x6f\137\157\141\165\x74\150\137\141\144\x6d\151\x6e\x5f\x63\165\x73\164\x6f\x6d\145\x72\x5f\153\x65\x79");
        $Dr = $this->default_api_key;
        $ci = time();
        $QU = $this->host_name . "\x2f\155\157\141\163\57\141\x70\151\x2f\x6e\157\164\151\146\171\x2f\x73\145\x6e\x64";
        $Nf = $S9 . $ci . $Dr;
        $R9 = hash("\163\x68\141\x35\61\x32", $Nf);
        $EP = $Rd;
        $a_ = \ucwords(\strtolower($Qc->get_versi_str())) . "\x20\x2d\x20" . \mo_oauth_get_version_number();
        $Oz = "\121\165\x65\x72\171\72\40\x57\x6f\162\x64\x50\162\145\163\163\x20\x4f\101\165\164\150\40" . $a_ . "\x20\x50\154\x75\x67\x69\x6e";
        $M8 = "\x5b\127\120\x20\x4f\101\x75\164\x68\40\103\x6c\x69\x65\x6e\164\x20" . $a_ . "\x5d\40" . $M8;
        if (!$oy) {
            goto iW;
        }
        $M8 .= "\74\142\x72\76\x3c\142\x72\76\x43\157\156\x66\151\147\40\x53\164\162\151\x6e\147\x3a\74\x62\x72\x3e\x3c\160\x72\145\x20\x73\164\171\154\x65\75\x22\x62\x6f\x72\144\x65\x72\x3a\61\x70\x78\40\x73\x6f\x6c\151\x64\40\x23\x34\64\x34\x3b\x70\x61\x64\x64\151\x6e\x67\72\61\60\x70\170\x3b\x22\x3e\x3c\x63\x6f\x64\145\x3e" . $B2 . "\x3c\57\x63\x6f\144\145\x3e\x3c\x2f\x70\x72\145\x3e";
        iW:
        $aw = isset($_SERVER["\x53\105\x52\x56\105\x52\x5f\x4e\101\115\x45"]) ? sanitize_text_field(wp_unslash($_SERVER["\123\x45\x52\126\105\x52\x5f\116\101\x4d\105"])) : '';
        $HM = "\x3c\x64\151\x76\40\x3e\110\x65\x6c\154\x6f\54\x20\74\x62\162\76\x3c\142\x72\x3e\106\151\162\x73\164\40\116\x61\155\x65\40\72" . $current_user->user_firstname . "\x3c\x62\x72\x3e\74\x62\162\76\x4c\141\163\164\x20\x20\116\x61\155\145\40\72" . $current_user->user_lastname . "\x20\40\x20\74\x62\x72\76\74\x62\162\x3e\x43\x6f\155\160\141\156\x79\x20\72\x3c\x61\x20\x68\x72\145\146\x3d\42" . $aw . "\42\40\164\x61\x72\x67\145\x74\x3d\42\137\x62\154\141\156\153\42\40\76" . $aw . "\74\x2f\x61\76\x3c\142\x72\x3e\x3c\x62\x72\76\120\x68\x6f\156\x65\40\x4e\165\x6d\142\x65\162\x20\72" . $Cd . "\74\142\x72\x3e\x3c\x62\x72\x3e\103\x75\x73\164\x6f\155\x65\162\40\x49\x44\40\x3a\x20" . $Ea . "\x3c\x62\x72\76\74\x62\162\76\x45\155\141\151\154\x20\72\74\x61\x20\150\x72\145\146\x3d\42\155\x61\151\154\x74\x6f\x3a" . $EP . "\42\40\x74\141\x72\x67\145\x74\75\x22\137\142\154\141\x6e\153\42\x3e" . $EP . "\74\x2f\x61\76\74\142\x72\x3e\x3c\x62\x72\76\121\x75\x65\x72\171\40\x3a" . $M8 . "\74\57\144\x69\166\x3e";
        $uB = array("\x63\x75\x73\164\x6f\155\x65\x72\113\x65\x79" => $S9, "\x73\x65\x6e\144\x45\x6d\141\x69\x6c" => true, \MoOAuthConstants::EMAIL => array("\x63\165\163\x74\157\155\x65\162\113\x65\x79" => $S9, "\x66\x72\x6f\155\x45\x6d\x61\x69\x6c" => $EP, "\x62\x63\143\x45\x6d\141\151\154" => "\x69\156\146\157\x40\170\145\143\x75\162\x69\x66\x79\x2e\x63\x6f\155", "\146\x72\x6f\x6d\x4e\141\155\145" => "\155\151\x6e\x69\117\162\x61\156\x67\145", "\x74\157\x45\155\x61\x69\x6c" => "\x6f\x61\x75\x74\150\x73\165\160\160\157\162\x74\100\x78\145\143\x75\162\x69\146\x79\x2e\143\157\x6d", "\x74\x6f\116\141\155\145" => "\157\141\x75\164\x68\163\x75\160\160\x6f\162\x74\100\x78\145\143\x75\162\x69\x66\x79\56\x63\x6f\x6d", "\x73\165\142\x6a\x65\x63\164" => $Oz, "\x63\157\x6e\x74\145\x6e\164" => $HM));
        $qo = json_encode($uB, JSON_UNESCAPED_SLASHES);
        $yc = array("\103\157\156\x74\x65\156\x74\55\x54\171\160\x65" => "\x61\160\160\154\x69\143\141\164\151\x6f\156\57\152\x73\x6f\156");
        $yc["\103\165\x73\x74\x6f\x6d\145\x72\x2d\x4b\x65\x79"] = $S9;
        $yc["\124\x69\155\145\x73\164\141\155\160"] = $ci;
        $yc["\101\165\x74\150\x6f\162\151\172\141\x74\151\x6f\x6e"] = $R9;
        return $this->send_request($yc, true, $qo, [], false, $QU);
    }
    public function submit_contact_us_upgrade($Rd, $Tk, $XY, $HJ)
    {
        global $Qc;
        $S9 = $this->default_customer_key;
        $Dr = $this->default_api_key;
        $ci = time();
        $QU = $this->host_name . "\x2f\x6d\157\x61\163\57\141\x70\x69\57\156\x6f\164\151\146\171\57\163\x65\156\144";
        $Nf = $S9 . $ci . $Dr;
        $R9 = hash("\163\150\x61\65\x31\x32", $Nf);
        $EP = $Rd;
        $a_ = \ucwords(\strtolower($Qc->get_versi_str())) . "\40\x2d\x20" . \mo_oauth_get_version_number();
        $Oz = "\121\x75\x65\x72\171\72\x20\127\x6f\162\x64\x50\162\x65\163\163\40\x4f\x41\x75\x74\150\x20\x55\160\x67\162\141\x64\145\x20\120\x6c\x75\147\151\x6e";
        $aw = isset($_SERVER["\x53\105\122\126\105\122\x5f\x4e\x41\x4d\x45"]) ? sanitize_text_field(wp_unslash($_SERVER["\123\x45\122\126\x45\x52\x5f\x4e\101\x4d\105"])) : '';
        $HM = "\74\x64\x69\x76\40\x3e\110\145\154\154\157\x2c\40\x20\40\74\x62\x72\76\74\x62\162\x3e\103\x6f\x6d\x70\x61\156\x79\x20\72\x3c\x61\x20\x68\x72\x65\x66\x3d\42" . $aw . "\x22\40\x74\x61\x72\x67\145\x74\75\x22\x5f\x62\x6c\x61\156\x6b\x22\x20\76" . $aw . "\x3c\57\141\76\74\142\x72\76\x3c\x62\162\76\x43\x75\x72\x72\x65\156\164\40\x56\x65\162\x73\151\157\156\x20\72" . $Tk . "\x3c\x62\162\76\x3c\x62\x72\x3e\x45\155\141\x69\x6c\x20\72\x3c\141\x20\x68\162\x65\x66\x3d\x22\x6d\x61\x69\154\x74\157\72" . $EP . "\42\40\x74\x61\162\x67\145\164\75\x22\137\x62\154\141\x6e\x6b\42\76" . $EP . "\x3c\x2f\141\x3e\x3c\142\162\76\74\x62\162\x3e\x56\145\x72\163\151\157\156\x20\164\157\40\125\160\x67\x72\x61\x64\145\x20\72" . $XY . "\x3c\142\162\x3e\x3c\x62\x72\x3e\x46\145\141\x74\165\162\145\163\40\122\145\161\165\x69\162\x65\144\x20\72" . $HJ . "\74\57\144\x69\166\x3e";
        $uB = array("\143\165\x73\164\157\x6d\x65\162\x4b\x65\171" => $S9, "\163\x65\x6e\x64\x45\155\141\x69\154" => true, \MoOAuthConstants::EMAIL => array("\143\x75\x73\164\157\x6d\145\162\x4b\145\x79" => $S9, "\x66\x72\157\155\x45\x6d\x61\151\154" => $EP, "\x62\143\143\x45\155\141\x69\x6c" => "\151\156\x66\157\100\x78\145\143\x75\x72\x69\146\x79\x2e\143\157\155", "\x66\x72\157\155\x4e\x61\155\145" => "\x6d\x69\156\x69\117\162\141\156\x67\x65", "\x74\157\105\x6d\x61\151\x6c" => "\157\x61\x75\164\x68\163\x75\160\x70\157\162\164\100\x78\x65\143\x75\x72\151\x66\x79\56\x63\157\155", "\x74\157\116\141\155\145" => "\x6f\x61\x75\x74\x68\163\x75\160\x70\157\162\x74\100\170\x65\x63\165\162\151\146\x79\56\x63\x6f\x6d", "\x73\x75\142\152\x65\x63\164" => $Oz, "\x63\157\156\164\x65\x6e\x74" => $HM));
        $qo = json_encode($uB, JSON_UNESCAPED_SLASHES);
        $yc = array("\103\x6f\x6e\164\x65\156\164\55\x54\171\160\x65" => "\141\x70\x70\x6c\x69\143\141\164\x69\x6f\156\57\x6a\163\157\x6e");
        $yc["\103\165\x73\x74\157\x6d\x65\162\x2d\x4b\145\x79"] = $S9;
        $yc["\x54\x69\x6d\145\x73\x74\x61\x6d\160"] = $ci;
        $yc["\101\x75\164\150\157\162\x69\x7a\141\x74\151\157\x6e"] = $R9;
        return $this->send_request($yc, true, $qo, [], false, $QU);
    }
    public function send_otp_token($Rd = '', $Cd = '', $kB = true, $Vq = false)
    {
        global $Qc;
        $QU = $this->host_name . "\57\155\x6f\141\x73\57\141\160\x69\x2f\141\165\x74\x68\57\x63\x68\141\154\x6c\x65\x6e\x67\x65";
        $S9 = $this->default_customer_key;
        $Dr = $this->default_api_key;
        $U_ = $this->email;
        $Cd = $Qc->mo_oauth_client_get_option("\x6d\x6f\x5f\x6f\141\x75\x74\150\x5f\141\x64\x6d\151\156\x5f\x70\x68\157\156\145");
        $ci = self::get_timestamp();
        $Nf = $S9 . $ci . $Dr;
        $R9 = hash("\x73\150\x61\x35\61\62", $Nf);
        $lW = "\103\x75\x73\164\x6f\x6d\x65\162\55\x4b\x65\171\x3a\x20" . $S9;
        $S3 = "\124\151\155\145\x73\x74\x61\x6d\160\72\40" . $ci;
        $IS = "\101\165\164\x68\157\x72\x69\172\x61\x74\x69\157\156\x3a\x20" . $R9;
        if ($kB) {
            goto sP;
        }
        $uB = array("\x63\x75\x73\164\x6f\x6d\x65\x72\113\145\171" => $S9, "\x70\150\157\x6e\x65" => $Cd, "\141\165\164\150\x54\x79\160\145" => "\123\115\x53");
        goto eu;
        sP:
        $uB = array("\143\165\163\x74\x6f\155\145\x72\113\x65\x79" => $S9, \MoOAuthConstants::EMAIL => $U_, "\x61\165\x74\x68\124\x79\160\x65" => "\x45\x4d\x41\111\x4c");
        eu:
        $qo = wp_json_encode($uB);
        $yc = array("\103\x6f\156\164\145\x6e\164\x2d\x54\x79\x70\x65" => "\141\x70\160\x6c\x69\143\x61\x74\x69\157\156\57\152\163\x6f\156");
        $yc["\103\x75\x73\x74\157\x6d\145\162\x2d\113\x65\171"] = $S9;
        $yc["\x54\x69\x6d\145\x73\164\141\x6d\160"] = $ci;
        $yc["\x41\x75\164\x68\157\x72\151\x7a\141\x74\151\x6f\156"] = $R9;
        return $this->send_request($yc, true, $qo, [], false, $QU);
    }
    public function get_timestamp()
    {
        global $Qc;
        $QU = $this->host_name . "\x2f\155\157\141\x73\57\x72\x65\x73\164\57\155\157\142\151\154\x65\x2f\x67\x65\164\55\164\151\x6d\145\x73\x74\141\155\160";
        return $this->send_request([], false, '', [], false, $QU);
    }
    public function validate_otp_token($Zg, $gd)
    {
        global $Qc;
        $QU = $this->host_name . "\x2f\x6d\x6f\x61\163\57\141\160\x69\x2f\x61\165\164\150\x2f\166\x61\x6c\151\x64\141\164\x65";
        $S9 = $this->default_customer_key;
        $Dr = $this->default_api_key;
        $U_ = $this->email;
        $ci = self::get_timestamp();
        $Nf = $S9 . $ci . $Dr;
        $R9 = hash("\163\150\x61\65\x31\x32", $Nf);
        $lW = "\x43\165\x73\164\157\155\x65\x72\x2d\x4b\x65\x79\72\40" . $S9;
        $S3 = "\124\x69\x6d\145\x73\x74\141\x6d\160\72\x20" . $ci;
        $IS = "\101\165\x74\x68\x6f\162\151\x7a\141\x74\151\157\156\72\x20" . $R9;
        $qo = '';
        $uB = array("\164\170\111\x64" => $Zg, "\x74\157\153\x65\156" => $gd);
        $qo = wp_json_encode($uB);
        $yc = array("\103\157\156\164\145\x6e\x74\55\124\171\160\145" => "\141\160\x70\x6c\x69\143\141\164\x69\x6f\x6e\x2f\152\163\157\156");
        $yc["\x43\x75\163\x74\157\155\145\162\x2d\x4b\145\171"] = $S9;
        $yc["\x54\x69\x6d\145\163\164\141\155\x70"] = $ci;
        $yc["\101\165\164\x68\157\162\151\x7a\141\x74\x69\x6f\156"] = $R9;
        return $this->send_request($yc, true, $qo, [], false, $QU);
    }
    public function check_customer()
    {
        global $Qc;
        $QU = $this->host_name . "\x2f\155\x6f\141\x73\57\162\145\163\x74\57\x63\165\163\164\x6f\155\145\162\57\143\150\145\x63\153\55\x69\x66\x2d\145\170\151\x73\164\x73";
        $Rd = $this->email;
        $uB = array(\MoOAuthConstants::EMAIL => $Rd);
        $qo = wp_json_encode($uB);
        return $this->send_request([], false, $qo, [], false, $QU);
    }
    public function mo_oauth_send_email_alert($Rd, $Cd, $Ln)
    {
        global $Qc;
        if ($this->check_internet_connection()) {
            goto h0;
        }
        return;
        h0:
        $QU = $this->host_name . "\57\155\157\x61\x73\x2f\x61\x70\151\x2f\156\x6f\164\x69\x66\x79\57\x73\x65\x6e\144";
        global $user;
        $S9 = $this->default_customer_key;
        $Dr = $this->default_api_key;
        $ci = self::get_timestamp();
        $Nf = $S9 . $ci . $Dr;
        $R9 = hash("\163\150\141\x35\61\x32", $Nf);
        $EP = $Rd;
        $Oz = "\106\145\145\144\x62\x61\x63\x6b\x3a\40\x57\x6f\162\x64\x50\162\x65\163\163\40\117\x41\165\x74\x68\40\103\154\151\x65\x6e\x74\x20\120\154\x75\x67\151\156";
        $h9 = site_url();
        $user = wp_get_current_user();
        $a_ = \ucwords(\strtolower($Qc->get_versi_str())) . "\x20\x2d\x20" . \mo_oauth_get_version_number();
        $M8 = "\133\127\120\x20\117\x41\x75\x74\x68\40\x32\x2e\60\x20\x43\154\x69\x65\156\x74\40" . $a_ . "\135\40\72\40" . $Ln;
        $aw = isset($_SERVER["\123\105\x52\126\x45\122\137\x4e\x41\115\x45"]) ? sanitize_text_field(wp_unslash($_SERVER["\x53\105\x52\x56\105\122\x5f\116\x41\115\105"])) : '';
        $HM = "\x3c\144\151\166\x20\x3e\x48\145\154\x6c\x6f\x2c\40\74\x62\162\x3e\74\x62\162\76\106\x69\162\163\x74\x20\116\141\x6d\145\40\x3a" . $user->user_firstname . "\74\142\162\x3e\74\142\x72\x3e\x4c\141\x73\x74\40\x20\x4e\141\x6d\145\40\x3a" . $user->user_lastname . "\40\40\40\74\x62\x72\x3e\x3c\142\x72\x3e\x43\x6f\155\160\141\156\x79\x20\x3a\74\x61\x20\150\162\145\146\75\42" . $aw . "\42\x20\x74\x61\x72\x67\x65\164\75\42\137\142\x6c\141\156\x6b\42\40\76" . $aw . "\74\57\x61\76\x3c\x62\x72\76\74\x62\x72\x3e\120\x68\x6f\156\x65\40\116\x75\155\x62\x65\162\40\72" . $Cd . "\74\142\x72\x3e\74\x62\x72\76\x45\155\x61\x69\154\x20\72\74\141\40\150\x72\x65\146\75\42\155\x61\x69\154\164\157\x3a" . $EP . "\42\40\x74\x61\x72\x67\145\164\x3d\42\x5f\142\154\x61\156\153\42\76" . $EP . "\74\57\x61\76\x3c\x62\162\x3e\x3c\x62\162\x3e\x51\165\x65\x72\171\40\72" . $M8 . "\x3c\57\x64\x69\166\76";
        $uB = array("\x63\x75\x73\164\x6f\x6d\x65\162\x4b\x65\171" => $S9, "\163\145\156\x64\x45\x6d\141\x69\154" => true, \MoOAuthConstants::EMAIL => array("\x63\165\x73\x74\x6f\x6d\x65\162\x4b\145\171" => $S9, "\x66\162\157\155\105\x6d\141\151\154" => $EP, "\x62\x63\x63\105\155\141\x69\x6c" => "\157\x61\165\164\150\x73\165\x70\160\157\x72\x74\100\x6d\151\156\151\x6f\x72\141\x6e\x67\145\x2e\x63\x6f\155", "\146\162\x6f\155\x4e\x61\155\x65" => "\x6d\151\x6e\151\x4f\162\x61\156\x67\x65", "\164\x6f\x45\x6d\141\151\154" => "\x6f\x61\x75\164\150\x73\x75\160\160\x6f\x72\164\100\x6d\151\x6e\x69\157\x72\141\x6e\147\145\56\143\157\155", "\x74\157\116\x61\x6d\x65" => "\157\141\x75\164\x68\163\x75\x70\x70\x6f\162\164\100\155\151\x6e\151\x6f\x72\x61\156\147\x65\56\143\157\155", "\x73\165\142\x6a\145\x63\164" => $Oz, "\143\x6f\156\164\145\156\x74" => $HM));
        $qo = wp_json_encode($uB);
        $yc = array("\103\x6f\156\x74\145\x6e\164\55\x54\171\x70\x65" => "\x61\160\160\x6c\151\143\141\x74\x69\x6f\x6e\x2f\152\x73\x6f\156");
        $yc["\103\165\x73\164\x6f\x6d\x65\x72\55\x4b\x65\171"] = $S9;
        $yc["\x54\151\x6d\x65\163\164\141\155\160"] = $ci;
        $yc["\x41\165\x74\x68\157\x72\151\172\x61\x74\x69\x6f\x6e"] = $R9;
        return $this->send_request($yc, true, $qo, [], false, $QU);
    }
    public function mo_oauth_send_demo_alert($Rd, $xZ, $Ln, $Oz)
    {
        if ($this->check_internet_connection()) {
            goto A1;
        }
        return;
        A1:
        $QU = $this->host_name . "\57\x6d\x6f\141\x73\57\x61\x70\x69\57\x6e\x6f\164\x69\x66\171\57\x73\x65\156\144";
        $S9 = $this->default_customer_key;
        $Dr = $this->default_api_key;
        $ci = self::get_timestamp();
        $Nf = $S9 . $ci . $Dr;
        $R9 = hash("\163\x68\x61\65\x31\62", $Nf);
        $EP = $Rd;
        global $user;
        $user = wp_get_current_user();
        $HM = "\74\144\151\x76\x20\x3e\x48\x65\154\154\157\54\x20\x3c\57\x61\x3e\74\x62\x72\x3e\74\x62\x72\76\105\x6d\141\x69\x6c\x20\72\x3c\141\x20\x68\x72\x65\x66\75\42\x6d\x61\151\154\164\157\x3a" . $EP . "\42\40\x74\141\162\x67\x65\164\x3d\x22\137\x62\154\x61\x6e\x6b\42\x3e" . $EP . "\74\57\141\x3e\x3c\142\x72\x3e\x3c\x62\162\76\x52\x65\x71\x75\145\x73\x74\x65\x64\x20\104\x65\155\157\x20\146\157\x72\x20\40\40\x20\40\72\x20" . $xZ . "\74\x62\x72\x3e\74\x62\x72\x3e\x52\145\161\165\x69\162\x65\x6d\145\156\164\x73\x20\40\40\40\x20\40\x20\x20\x20\x20\40\72\40" . $Ln . "\x3c\x2f\x64\151\x76\76";
        $uB = array("\x63\165\x73\x74\157\x6d\x65\x72\113\x65\x79" => $S9, "\163\145\x6e\x64\105\x6d\141\x69\154" => true, \MoOAuthConstants::EMAIL => array("\143\x75\x73\x74\x6f\155\145\162\113\x65\171" => $S9, "\x66\162\157\x6d\105\x6d\x61\x69\x6c" => $EP, "\142\143\x63\x45\x6d\x61\x69\x6c" => "\157\x61\165\x74\x68\x73\165\160\160\157\162\x74\100\x6d\151\156\x69\157\x72\141\156\x67\145\x2e\x63\x6f\x6d", "\146\x72\x6f\x6d\116\141\155\145" => "\155\x69\156\151\x4f\162\141\x6e\147\145", "\x74\157\x45\155\x61\151\154" => "\157\x61\x75\x74\150\163\165\160\160\x6f\162\164\x40\155\151\156\x69\x6f\162\141\x6e\x67\145\x2e\x63\x6f\155", "\164\157\x4e\141\x6d\x65" => "\157\x61\x75\164\x68\163\165\160\x70\157\162\x74\x40\x6d\151\x6e\151\157\162\141\x6e\x67\145\56\x63\x6f\155", "\163\165\142\x6a\x65\143\164" => $Oz, "\x63\157\156\x74\x65\156\164" => $HM));
        $qo = json_encode($uB);
        $yc = array("\x43\157\x6e\x74\x65\156\x74\55\124\x79\x70\x65" => "\x61\160\x70\154\x69\143\141\x74\151\x6f\x6e\57\x6a\163\157\x6e");
        $yc["\103\x75\x73\164\x6f\x6d\145\162\55\113\145\x79"] = $S9;
        $yc["\124\151\x6d\x65\x73\164\141\x6d\160"] = $ci;
        $yc["\x41\165\x74\x68\x6f\x72\x69\172\x61\x74\x69\x6f\156"] = $R9;
        $om = $this->send_request($yc, true, $qo, [], false, $QU);
    }
    public function mo_oauth_forgot_password($Rd)
    {
        global $Qc;
        $QU = $this->host_name . "\57\155\x6f\x61\163\x2f\x72\x65\x73\x74\57\143\x75\x73\164\157\x6d\x65\x72\57\x70\141\163\163\167\x6f\162\144\55\162\145\x73\x65\164";
        $S9 = $Qc->mo_oauth_client_get_option("\155\x6f\137\157\141\165\x74\150\x5f\x61\x64\x6d\x69\156\137\143\x75\163\164\x6f\x6d\145\x72\x5f\x6b\145\x79");
        $Dr = $Qc->mo_oauth_client_get_option("\155\x6f\137\x6f\141\x75\164\150\x5f\141\144\155\151\x6e\137\141\160\x69\x5f\x6b\145\x79");
        $ci = self::get_timestamp();
        $Nf = $S9 . $ci . $Dr;
        $R9 = hash("\x73\x68\x61\x35\61\x32", $Nf);
        $lW = "\103\165\x73\164\157\155\x65\x72\x2d\113\x65\x79\72\x20" . $S9;
        $S3 = "\124\x69\x6d\x65\163\164\141\155\160\72\40" . number_format($ci, 0, '', '');
        $IS = "\101\x75\164\x68\157\x72\151\x7a\141\x74\151\157\x6e\x3a\40" . $R9;
        $qo = '';
        $uB = array(\MoOAuthConstants::EMAIL => $Rd);
        $qo = wp_json_encode($uB);
        $yc = array("\103\x6f\156\164\145\x6e\x74\x2d\124\171\160\x65" => "\x61\160\160\x6c\151\143\x61\x74\151\x6f\156\57\152\x73\x6f\156");
        $yc["\x43\x75\163\x74\157\x6d\145\x72\55\x4b\x65\171"] = $S9;
        $yc["\x54\151\x6d\145\x73\x74\x61\x6d\160"] = $ci;
        $yc["\101\165\164\150\x6f\162\151\x7a\x61\x74\151\157\x6e"] = $R9;
        return $this->send_request($yc, true, $qo, [], false, $QU);
    }
    public function check_internet_connection()
    {
        return (bool) @fsockopen("\154\x6f\147\x69\x6e\56\x78\x65\x63\x75\x72\151\146\x79\x2e\143\157\x6d", 443, $fk, $N4, 5);
    }
    private function send_request($IW = false, $nP = false, $qo = '', $yo = false, $sr = false, $QU = '')
    {
        $yc = array("\103\157\156\x74\x65\156\x74\x2d\x54\x79\160\x65" => "\x61\160\160\154\151\143\141\x74\x69\157\156\x2f\152\163\157\x6e", "\143\x68\141\162\x73\x65\x74" => "\x55\124\x46\x20\x2d\40\x38", "\x41\165\164\150\x6f\x72\x69\172\x61\164\151\157\x6e" => "\102\141\163\x69\143");
        $yc = $nP && $IW ? $IW : array_unique(array_merge($yc, $IW));
        $Kl = array("\x6d\145\164\150\x6f\144" => "\x50\x4f\123\124", "\x62\157\x64\x79" => $qo, "\164\x69\x6d\x65\157\x75\x74" => "\61\x35", "\x72\145\144\151\162\x65\143\164\x69\157\156" => "\65", "\150\164\164\x70\166\x65\x72\x73\x69\157\x6e" => "\61\56\x30", "\x62\x6c\x6f\x63\153\151\x6e\x67" => true, "\x68\145\141\144\x65\162\x73" => $yc, "\163\x73\x6c\x76\145\162\x69\x66\171" => true);
        $Kl = $sr ? $yo : array_unique(array_merge($Kl, $yo), SORT_REGULAR);
        $om = wp_remote_post($QU, $Kl);
        if (!is_wp_error($om)) {
            goto iG;
        }
        $xR = $om->get_error_message();
        echo wp_kses("\123\x6f\x6d\145\164\150\151\156\x67\40\x77\x65\156\164\40\167\x72\x6f\x6e\147\72\40{$xR}", \mo_oauth_get_valid_html());
        exit;
        iG:
        return wp_remote_retrieve_body($om);
    }
}
