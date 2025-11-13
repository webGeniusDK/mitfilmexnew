<?php


require_once \Mo_OAuth_Client_Files::MO_OPTIONS_ENUM;
add_action("\141\144\155\151\156\x5f\x69\x6e\x69\x74", "\x6d\157\137\157\141\165\x74\x68\x5f\143\154\151\145\156\x74\x5f\165\160\x64\x61\x74\x65");
use MoOauthClient\Standard\SignInSettingsSettings;
class mo_oauth_client_update_framework
{
    private $current_version;
    private $update_path;
    private $plugin_slug;
    private $slug;
    private $plugin_file;
    private $new_version_changelog;
    public function __construct($Tk, $yfW = "\x2f", $BoC = "\x2f")
    {
        $this->current_version = $Tk;
        $this->update_path = $yfW;
        $this->plugin_slug = $BoC;
        list($Ei, $fp) = explode("\57", $BoC);
        $this->slug = $Ei;
        $this->plugin_file = $fp;
        add_filter("\x70\162\145\x5f\163\145\x74\x5f\163\x69\164\145\x5f\164\162\141\x6e\x73\x69\145\156\164\x5f\x75\160\144\x61\164\x65\137\160\154\x75\147\151\156\163", array(&$this, "\x6d\157\137\157\x61\x75\164\150\137\143\x68\145\x63\x6b\137\x75\160\144\141\x74\x65"));
        add_filter("\x70\154\x75\147\x69\156\x73\x5f\141\x70\151", array(&$this, "\155\x6f\x5f\157\141\165\x74\x68\x5f\x63\x6c\x69\145\x6e\x74\137\143\150\145\143\153\137\x69\156\x66\157"), 10, 3);
    }
    public function mo_oauth_check_update($dgc)
    {
        global $Qc;
        if (!empty($dgc->checked)) {
            goto Kj2;
        }
        return $dgc;
        Kj2:
        $cY5 = WP_PLUGIN_DIR . DIRECTORY_SEPARATOR . $this->plugin_slug;
        if (!file_exists($cY5)) {
            goto x5h;
        }
        $STK = get_file_data($cY5, array("\x56\145\162\x73\151\x6f\156" => "\126\x65\162\163\151\157\x6e"));
        $a_ = $STK["\126\145\x72\x73\x69\157\x6e"] ?? "\125\x6e\153\x6e\157\167\x6e";
        x5h:
        $n_p = $this->getRemote();
        if (!isset($n_p["\163\164\x61\164\165\163"])) {
            goto P_N;
        }
        if ($n_p["\x73\x74\x61\164\165\163"] == "\x53\125\x43\x43\x45\123\x53") {
            goto SNG;
        }
        if (!($n_p["\x73\164\x61\164\x75\x73"] == "\x44\x45\x4e\111\105\x44")) {
            goto Pil;
        }
        $cIa = true;
        $Qc->mo_oauth_client_update_option("\x6d\157\x5f\x6f\141\165\164\150\137\163\154\145", $cIa);
        if (!version_compare($a_, $n_p["\156\x65\167\x56\x65\x72\163\151\157\x6e"], "\74")) {
            goto Bi0;
        }
        $yG = new stdClass();
        $yG->slug = $this->slug;
        $yG->new_version = $n_p["\156\145\x77\126\x65\x72\x73\151\x6f\x6e"];
        $yG->url = "\150\x74\164\x70\163\x3a\57\x2f\155\x69\x6e\151\x6f\162\x61\156\147\145\56\x63\x6f\x6d";
        $yG->plugin = $this->plugin_slug;
        $yG->tested = $n_p["\x63\155\163\103\157\155\160\x61\164\151\x62\x69\154\151\x74\171\126\x65\x72\x73\151\x6f\156"];
        $yG->icons = array("\61\170" => $n_p["\151\x63\x6f\x6e"]);
        $yG->status_code = $n_p["\163\164\141\164\165\163"];
        $yG->license_information = $n_p["\154\151\143\x65\156\163\145\x49\x6e\146\157\x72\x6d\x61\164\x69\x6f\156"];
        $Qc->mo_oauth_client_update_option("\x6d\157\x5f\x6f\x61\165\x74\150\x5f\154\x69\x63\145\x6e\163\x65\x5f\145\x78\x70\151\162\171\137\x64\141\x74\145", $n_p["\x6c\x69\143\145\x6e\x65\x45\170\160\x69\x72\171\104\x61\164\x65"]);
        $dgc->response[$this->plugin_slug] = $yG;
        $cIa = true;
        $Qc->mo_oauth_client_update_option("\155\157\137\157\x61\165\x74\x68\137\163\154\145", $cIa);
        set_transient("\x75\160\x64\x61\164\145\x5f\160\154\165\x67\151\x6e\x73", $dgc);
        return $dgc;
        Bi0:
        Pil:
        goto vLZ;
        SNG:
        $cIa = false;
        $Qc->mo_oauth_client_update_option("\155\157\x5f\157\141\165\164\x68\x5f\163\x6c\x65", $cIa);
        if (!version_compare($a_, $n_p["\156\145\167\x56\145\x72\163\151\x6f\x6e"], "\74")) {
            goto llJ;
        }
        ini_set("\x6d\141\170\137\145\x78\x65\143\x75\x74\x69\157\x6e\137\x74\x69\155\145", 600);
        ini_set("\155\x65\155\157\162\171\x5f\154\x69\x6d\x69\164", "\61\60\62\x34\x4d");
        $nw2 = plugin_dir_path(__FILE__);
        $nw2 = rtrim($nw2, "\57");
        $nw2 = rtrim($nw2, "\x5c");
        $yN = $nw2 . "\x2d\142\x61\143\x6b\x75\160\55" . $a_ . "\x2e\172\x69\160";
        $this->mo_oauth_client_create_backup_dir();
        $MCa = $this->getAuthToken();
        $VCv = round(microtime(true) * 1000);
        $VCv = number_format($VCv, 0, '', '');
        $yG = new stdClass();
        $yG->slug = $this->slug;
        $yG->new_version = $n_p["\156\x65\x77\x56\x65\x72\163\151\157\x6e"];
        $yG->url = "\x68\164\x74\x70\163\x3a\57\x2f\x6d\151\156\x69\x6f\162\141\x6e\147\x65\56\143\157\x6d";
        $yG->plugin = $this->plugin_slug;
        $yG->package = mo_oauth_client_options_plugin_constants::HOSTNAME . "\x2f\x6d\157\x61\x73\x2f\160\x6c\x75\x67\151\x6e\57\144\157\x77\x6e\154\157\x61\144\x2d\165\160\144\x61\x74\145\77\x70\x6c\x75\x67\x69\x6e\x53\154\165\147\x3d" . $this->plugin_slug . "\46\x6c\x69\143\x65\156\x73\145\x50\x6c\x61\x6e\x4e\141\x6d\x65\x3d" . mo_oauth_client_options_plugin_constants::LICENSE_PLAN_NAME . "\46\143\x75\163\164\x6f\x6d\x65\162\x49\x64\x3d" . $Qc->mo_oauth_client_get_option("\x6d\x6f\x5f\157\141\165\x74\150\x5f\141\144\x6d\x69\x6e\137\x63\165\163\x74\157\155\x65\162\x5f\153\x65\x79") . "\46\x6c\151\143\145\156\x73\145\124\x79\160\x65\75" . mo_oauth_client_options_plugin_constants::LICENSE_TYPE . "\x26\141\165\164\150\x54\157\x6b\x65\x6e\x3d" . $MCa . "\46\157\164\x70\124\157\x6b\x65\156\75" . $VCv;
        $yG->tested = $n_p["\x63\x6d\x73\x43\157\x6d\x70\x61\x74\151\142\151\x6c\x69\x74\x79\126\x65\162\163\x69\157\156"];
        $yG->icons = array("\61\x78" => $n_p["\x69\x63\157\156"]);
        $yG->new_version_changelog = $n_p["\x63\x68\141\156\147\x65\154\x6f\147"];
        $yG->status_code = $n_p["\x73\164\141\164\165\x73"];
        $Qc->mo_oauth_client_update_option("\155\x6f\x5f\157\x61\x75\x74\150\x5f\154\x69\x63\x65\x6e\163\x65\137\x65\170\x70\x69\x72\x79\137\144\x61\x74\145", $n_p["\x6c\x69\143\x65\156\145\105\x78\160\151\162\x79\104\141\164\145"]);
        $dgc->response[$this->plugin_slug] = $yG;
        set_transient("\165\x70\144\x61\164\145\x5f\x70\154\x75\x67\x69\x6e\163", $dgc);
        return $dgc;
        llJ:
        vLZ:
        P_N:
        return $dgc;
    }
    public function mo_oauth_client_check_info($yG, $NAm, $LQN)
    {
        global $Qc;
        if (!(($NAm == "\x71\x75\145\162\171\137\x70\x6c\x75\147\x69\x6e\x73" || $NAm == "\160\154\x75\147\151\x6e\x5f\151\156\146\x6f\x72\155\141\164\x69\157\156") && isset($LQN->slug) && ($LQN->slug === $this->slug || $LQN->slug === $this->plugin_file))) {
            goto dpP;
        }
        $Cm4 = $this->getRemote();
        remove_filter("\160\x6c\x75\x67\151\x6e\163\x5f\141\x70\151", array($this, "\x6d\x6f\x5f\x6f\x61\165\164\x68\137\x63\154\151\145\156\164\x5f\143\x68\x65\143\x6b\x5f\151\x6e\x66\x6f"));
        $gND = plugins_api("\160\x6c\x75\x67\151\x6e\137\x69\x6e\x66\x6f\x72\155\x61\164\x69\157\156", array("\x73\154\165\147" => "\155\x69\156\151\157\x72\141\x6e\x67\145\x2d\154\157\x67\151\156\55\167\151\164\150\55\145\x76\145\x2d\x6f\x6e\x6c\x69\x6e\145\55\147\157\x6f\147\x6c\145\55\x66\141\143\145\142\x6f\157\x6b", "\146\x69\145\154\x64\163" => array("\x61\x63\164\151\x76\x65\x5f\x69\x6e\163\164\x61\154\x6c\x73" => true, "\156\165\x6d\137\x72\141\x74\151\x6e\x67\163" => true, "\162\141\x74\151\x6e\147" => true, "\x72\141\x74\151\156\x67\163" => true, "\162\x65\166\x69\145\x77\x73" => true)));
        $zGe = false;
        $RgJ = false;
        $JL9 = false;
        $JRn = false;
        $d2w = '';
        $uB6 = '';
        if (is_wp_error($gND)) {
            goto Jfb;
        }
        $zGe = $gND->active_installs;
        $RgJ = $gND->rating;
        $JL9 = $gND->ratings;
        $JRn = $gND->num_ratings;
        $d2w = $gND->sections["\144\x65\x73\x63\x72\151\x70\164\151\x6f\x6e"];
        $uB6 = $gND->sections["\162\x65\x76\x69\145\x77\x73"];
        Jfb:
        add_filter("\x70\x6c\x75\x67\151\x6e\x73\137\141\x70\151", array($this, "\155\x6f\137\157\141\x75\164\150\137\x63\154\x69\145\156\x74\x5f\143\x68\x65\143\x6b\x5f\151\156\x66\157"), 10, 3);
        if ($Cm4["\163\164\x61\164\165\x73"] == "\x53\x55\103\103\x45\123\123") {
            goto lJd;
        }
        if (!($Cm4["\x73\x74\x61\164\165\163"] == "\104\105\x4e\111\105\104")) {
            goto fww;
        }
        if (!version_compare($this->current_version, $Cm4["\x6e\x65\x77\x56\x65\x72\x73\151\x6f\x6e"], "\x3c")) {
            goto ZVg;
        }
        $hXS = new stdClass();
        $hXS->slug = $this->slug;
        $hXS->plugin = $this->plugin_slug;
        $hXS->name = $Cm4["\x70\x6c\165\147\151\156\x4e\x61\155\x65"];
        $hXS->version = $Cm4["\x6e\x65\x77\126\x65\x72\x73\151\157\x6e"];
        $hXS->new_version = $Cm4["\x6e\x65\x77\126\x65\x72\163\151\x6f\156"];
        $hXS->tested = $Cm4["\x63\155\x73\103\157\x6d\160\x61\x74\x69\142\151\154\x69\x74\x79\126\x65\162\163\x69\157\x6e"];
        $hXS->requires = $Cm4["\x63\x6d\x73\115\151\156\126\x65\x72\x73\151\157\156"];
        $hXS->requires_php = $Cm4["\x70\150\x70\x4d\x69\156\126\145\162\x73\151\x6f\156"];
        $hXS->compatibility = array($Cm4["\x63\x6d\163\x43\x6f\155\x70\x61\x74\x69\142\151\154\151\164\x79\x56\x65\162\x73\x69\157\x6e"]);
        $hXS->url = $Cm4["\143\155\x73\120\x6c\165\147\151\x6e\x55\x72\154"];
        $hXS->author = $Cm4["\x70\154\165\147\151\156\x41\x75\164\x68\157\162"];
        $hXS->author_profile = $Cm4["\160\x6c\165\x67\x69\156\x41\165\x74\150\x6f\x72\120\x72\x6f\146\151\154\145"];
        $hXS->last_updated = $Cm4["\154\x61\x73\164\x55\160\144\141\164\145\144"];
        $hXS->banners = array("\154\x6f\x77" => $Cm4["\x62\x61\x6e\156\145\162"]);
        $hXS->icons = array("\x31\x78" => $Cm4["\151\x63\157\156"]);
        $hXS->sections = array("\143\150\x61\x6e\x67\145\154\x6f\147" => $Cm4["\x63\x68\x61\156\147\145\154\157\147"], "\x6c\151\x63\145\156\x73\x65\137\151\156\x66\157\162\x6d\x61\x74\151\x6f\x6e" => _x($Cm4["\154\x69\x63\x65\x6e\163\x65\111\x6e\x66\x6f\162\155\x61\164\151\x6f\156"], "\x50\154\165\147\151\x6e\x20\151\x6e\163\164\141\154\154\145\x72\40\x73\145\143\x74\151\x6f\x6e\40\x74\151\164\x6c\x65"), "\x64\x65\x73\x63\162\151\x70\164\151\x6f\x6e" => $d2w, "\122\145\166\151\145\167\x73" => $uB6);
        $hXS->external = '';
        $hXS->homepage = $Cm4["\150\x6f\x6d\145\160\141\147\x65"];
        $hXS->reviews = true;
        $hXS->active_installs = $zGe;
        $hXS->rating = $RgJ;
        $hXS->ratings = $JL9;
        $hXS->num_ratings = $JRn;
        $Qc->mo_oauth_client_update_option("\155\x6f\x5f\x6f\141\x75\x74\x68\x5f\154\151\x63\145\156\163\x65\137\145\170\160\x69\x72\171\137\144\141\x74\x65", $Cm4["\154\x69\x63\x65\156\145\105\x78\x70\x69\x72\171\x44\141\x74\145"]);
        return $hXS;
        ZVg:
        fww:
        goto PuR;
        lJd:
        $cIa = false;
        $Qc->mo_oauth_client_update_option("\x6d\157\137\157\x61\x75\164\x68\x5f\x73\x6c\145", $cIa);
        if (!version_compare($this->current_version, $Cm4["\156\x65\x77\126\145\162\x73\x69\x6f\x6e"], "\x3c\75")) {
            goto I9Y;
        }
        $hXS = new stdClass();
        $hXS->slug = $this->slug;
        $hXS->name = $Cm4["\x70\154\165\147\151\156\116\x61\155\x65"];
        $hXS->plugin = $this->plugin_slug;
        $hXS->version = $Cm4["\156\x65\x77\126\145\162\x73\151\x6f\156"];
        $hXS->new_version = $Cm4["\x6e\x65\x77\126\x65\162\163\151\x6f\x6e"];
        $hXS->tested = $Cm4["\143\155\163\103\x6f\x6d\160\x61\164\151\142\x69\x6c\x69\x74\171\x56\145\x72\x73\151\157\156"];
        $hXS->requires = $Cm4["\x63\x6d\x73\115\151\x6e\126\x65\x72\163\x69\x6f\x6e"];
        $hXS->requires_php = $Cm4["\160\x68\160\115\151\x6e\x56\145\x72\163\151\x6f\156"];
        $hXS->compatibility = array($Cm4["\143\155\x73\x43\x6f\155\160\x61\164\151\x62\x69\154\151\x74\171\126\145\x72\x73\x69\157\156"]);
        $hXS->url = $Cm4["\143\x6d\163\x50\x6c\165\147\151\x6e\x55\162\x6c"];
        $hXS->author = $Cm4["\x70\154\165\147\x69\x6e\101\x75\164\x68\157\162"];
        $hXS->author_profile = $Cm4["\160\x6c\x75\x67\x69\x6e\x41\165\x74\150\x6f\x72\120\162\157\146\151\x6c\x65"];
        $hXS->last_updated = $Cm4["\x6c\141\x73\x74\125\x70\144\x61\x74\x65\144"];
        $hXS->banners = array("\x6c\x6f\x77" => $Cm4["\x62\x61\x6e\x6e\145\162"]);
        $hXS->icons = array("\x31\170" => $Cm4["\151\x63\x6f\156"]);
        $hXS->sections = array("\x63\150\141\156\147\x65\x6c\x6f\147" => $Cm4["\143\150\141\156\x67\x65\154\157\x67"], "\x6c\151\143\x65\156\163\145\137\x69\x6e\x66\x6f\x72\x6d\x61\x74\x69\157\156" => _x($Cm4["\x6c\151\x63\x65\x6e\163\x65\x49\156\146\157\162\155\141\x74\151\x6f\156"], "\x50\154\x75\147\151\156\40\x69\156\163\164\x61\154\154\x65\x72\x20\163\x65\x63\x74\x69\157\156\x20\x74\151\x74\154\x65"), "\144\145\163\x63\x72\151\160\164\x69\157\156" => $d2w, "\122\145\x76\x69\145\x77\163" => $uB6);
        $MCa = $this->getAuthToken();
        $VCv = round(microtime(true) * 1000);
        $VCv = number_format($VCv, 0, '', '');
        $hXS->download_link = mo_oauth_client_options_plugin_constants::HOSTNAME . "\x2f\155\x6f\x61\x73\x2f\160\154\165\x67\x69\x6e\57\x64\x6f\167\x6e\x6c\157\x61\144\55\165\x70\144\141\164\145\77\160\154\x75\147\x69\156\123\x6c\165\147\75" . $this->plugin_slug . "\x26\154\x69\143\x65\x6e\163\145\120\x6c\141\x6e\x4e\141\x6d\x65\75" . mo_oauth_client_options_plugin_constants::LICENSE_PLAN_NAME . "\46\x63\165\x73\164\x6f\x6d\145\x72\x49\x64\75" . $Qc->mo_oauth_client_get_option("\155\157\x5f\x6f\141\165\164\x68\x5f\x61\144\155\x69\156\x5f\x63\165\x73\164\157\x6d\145\162\x5f\x6b\x65\x79") . "\x26\x6c\x69\x63\x65\156\x73\x65\x54\171\160\145\x3d" . mo_oauth_client_options_plugin_constants::LICENSE_TYPE . "\x26\141\165\164\150\124\x6f\153\145\x6e\x3d" . $MCa . "\46\x6f\164\x70\124\x6f\153\x65\x6e\x3d" . $VCv;
        $hXS->package = $hXS->download_link;
        $hXS->external = '';
        $hXS->homepage = $Cm4["\150\157\x6d\145\x70\x61\x67\x65"];
        $hXS->reviews = true;
        $hXS->active_installs = $zGe;
        $hXS->rating = $RgJ;
        $hXS->ratings = $JL9;
        $hXS->num_ratings = $JRn;
        $Qc->mo_oauth_client_update_option("\155\157\137\x6f\x61\x75\164\150\x5f\154\x69\x63\145\156\163\x65\137\x65\x78\x70\151\x72\171\x5f\144\141\x74\x65", $Cm4["\x6c\151\x63\145\x6e\x65\x45\170\160\x69\162\x79\104\x61\x74\145"]);
        return $hXS;
        I9Y:
        PuR:
        dpP:
        return $yG;
    }
    private function getRemote()
    {
        global $Qc;
        $xh = $Qc->mo_oauth_client_get_option("\155\x6f\x5f\157\x61\x75\x74\x68\x5f\x61\144\x6d\151\x6e\x5f\143\x75\163\x74\157\x6d\x65\162\137\x6b\145\171");
        $TJW = $Qc->mo_oauth_client_get_option("\155\157\137\157\x61\x75\164\150\137\x61\x64\x6d\x69\x6e\137\x61\x70\151\x5f\153\x65\171");
        $VCv = round(microtime(true) * 1000);
        $a8V = $xh . number_format($VCv, 0, '', '') . $TJW;
        $MCa = hash("\x73\150\x61\65\x31\62", $a8V);
        $VCv = number_format($VCv, 0, '', '');
        $XTp = array("\160\154\x75\147\x69\x6e\123\x6c\165\147" => $this->plugin_slug, "\154\151\x63\145\156\163\145\x50\x6c\x61\x6e\x4e\x61\155\x65" => mo_oauth_client_options_plugin_constants::LICENSE_PLAN_NAME, "\143\165\163\x74\x6f\155\x65\162\111\x64" => $xh, "\154\151\143\145\x6e\x73\145\124\x79\160\x65" => mo_oauth_client_options_plugin_constants::LICENSE_TYPE);
        $j0 = array("\x68\x65\141\x64\x65\x72\x73" => array("\x43\157\x6e\x74\x65\156\164\55\x54\x79\160\145" => "\141\160\160\154\x69\x63\x61\164\x69\x6f\156\x2f\152\x73\157\156\73\40\x63\150\x61\x72\163\x65\164\75\x75\164\146\x2d\x38", "\x43\x75\163\164\157\155\145\x72\x2d\x4b\x65\171" => $xh, "\x54\x69\155\145\x73\164\x61\x6d\x70" => $VCv, "\101\x75\x74\x68\157\162\151\172\x61\x74\x69\x6f\x6e" => $MCa), "\142\157\144\x79" => json_encode($XTp), "\x6d\145\x74\x68\x6f\x64" => "\x50\x4f\x53\124", "\144\141\x74\141\x5f\146\157\x72\155\141\164" => "\142\157\x64\171", "\163\x73\x6c\166\145\162\151\146\x79" => false);
        $om = wp_remote_post($this->update_path, $j0);
        if (!(!is_wp_error($om) || wp_remote_retrieve_response_code($om) === 200)) {
            goto pjY;
        }
        $XoF = json_decode($om["\x62\157\144\x79"], true);
        return $XoF;
        pjY:
        return false;
    }
    private function getAuthToken()
    {
        global $Qc;
        $xh = $Qc->mo_oauth_client_get_option("\155\157\137\157\141\x75\x74\150\137\141\144\x6d\151\x6e\137\143\165\x73\x74\157\x6d\145\x72\137\x6b\145\x79");
        $TJW = $Qc->mo_oauth_client_get_option("\155\x6f\x5f\157\141\x75\x74\150\x5f\x61\x64\x6d\x69\x6e\137\x61\160\151\x5f\153\x65\x79");
        $VCv = round(microtime(true) * 1000);
        $a8V = $xh . number_format($VCv, 0, '', '') . $TJW;
        $MCa = hash("\163\150\141\x35\61\x32", $a8V);
        return $MCa;
    }
    function zipData($FA, $ObV)
    {
        if (!(extension_loaded("\172\x69\x70") && file_exists($FA) && count(glob($FA . DIRECTORY_SEPARATOR . "\x2a")) !== 0)) {
            goto mI2;
        }
        $b7p = new ZipArchive();
        if (!$b7p->open($ObV, ZIPARCHIVE::CREATE)) {
            goto t_W;
        }
        $FA = realpath($FA);
        if (is_dir($FA) === true) {
            goto F9I;
        }
        if (!is_file($FA)) {
            goto LaO;
        }
        $b7p->addFromString(basename($FA), file_get_contents($FA));
        LaO:
        goto TV8;
        F9I:
        $ZGY = new RecursiveDirectoryIterator($FA);
        $ZGY->setFlags(RecursiveDirectoryIterator::SKIP_DOTS);
        $vRG = new RecursiveIteratorIterator($ZGY, RecursiveIteratorIterator::SELF_FIRST);
        foreach ($vRG as $vY) {
            $vY = realpath($vY);
            if (is_dir($vY) === true) {
                goto UX7;
            }
            if (!(is_file($vY) === true)) {
                goto S4k;
            }
            $b7p->addFromString(str_replace($FA . DIRECTORY_SEPARATOR, '', $vY), file_get_contents($vY));
            S4k:
            goto ODx;
            UX7:
            $b7p->addEmptyDir(str_replace($FA . DIRECTORY_SEPARATOR, '', $vY . DIRECTORY_SEPARATOR));
            ODx:
            jGU:
        }
        BYM:
        TV8:
        t_W:
        return $b7p->close();
        mI2:
        return false;
    }
    function mo_oauth_client_plugin_update_message($STK, $om)
    {
        if (array_key_exists("\163\164\141\x74\x75\x73\137\x63\157\144\x65", $STK)) {
            goto jVc;
        }
        return;
        jVc:
        if ($STK["\163\164\x61\164\x75\163\x5f\x63\x6f\x64\145"] == "\x53\x55\x43\103\105\123\x53") {
            goto BFy;
        }
        if (!($STK["\163\x74\x61\x74\x75\x73\137\143\x6f\x64\145"] == "\x44\x45\x4e\111\x45\104")) {
            goto E1r;
        }
        echo sprintf(__($STK["\154\151\x63\145\x6e\x73\x65\x5f\x69\x6e\146\157\162\x6d\141\x74\x69\157\x6e"]));
        E1r:
        goto zlc;
        BFy:
        $OK4 = wp_upload_dir();
        $KpO = $OK4["\142\x61\x73\145\x64\151\162"];
        $OK4 = rtrim($KpO, "\57");
        $nw2 = str_replace("\57", "\134", $OK4) . "\x5c\x62\x61\143\153\x75\160";
        $yN = "\x6d\151\x6e\x69\157\x72\x61\x6e\147\x65\x2d\157\141\x75\x74\x68\x2d\x6f\151\144\143\55\x73\151\156\147\x6c\x65\55\163\x69\x67\156\x2d\x6f\x6e\55\x62\x61\x63\153\x75\x70\55" . $this->current_version;
        $EG = explode("\x3c\x2f\x75\x6c\76", $STK["\x6e\x65\167\x5f\x76\x65\162\163\151\x6f\156\x5f\143\150\x61\x6e\x67\x65\154\x6f\147"]);
        $XLU = $EG[0];
        $Lg = $XLU . "\74\57\165\154\76";
        echo "\74\x64\151\166\76\x3c\x62\x3e" . __("\x3c\142\162\40\x2f\x3e\x41\156\40\141\x75\x74\157\155\x61\x74\x69\x63\40\x62\141\x63\153\x75\x70\40\x6f\x66\x20\x63\165\x72\162\145\156\x74\x20\x76\x65\162\163\x69\157\156\40" . $this->current_version . "\40\150\x61\x73\x20\x62\145\145\156\40\x63\162\145\141\164\145\x64\x20\x61\164\40\164\x68\x65\x20\154\x6f\143\141\x74\151\157\156\x20" . $nw2 . "\40\x77\151\164\150\x20\x74\150\145\40\156\x61\155\x65\40\x3c\x73\x70\x61\156\40\163\x74\x79\x6c\145\75\42\143\157\154\157\x72\x3a\x23\60\60\x37\63\x61\141\73\42\x3e" . $yN . "\74\57\x73\x70\141\156\x3e\56\40\111\x6e\x20\x63\141\163\x65\54\x20\x73\157\155\x65\164\150\151\156\147\40\142\x72\x65\x61\x6b\163\x20\144\x75\x72\x69\156\147\x20\x74\150\x65\x20\165\160\144\141\164\x65\x2c\40\x79\x6f\x75\40\143\141\156\x20\162\x65\x76\x65\x72\164\40\164\157\40\171\157\165\x72\x20\x63\x75\162\162\x65\x6e\164\x20\x76\145\x72\163\x69\x6f\x6e\40\142\x79\40\x72\145\x70\154\141\x63\x69\x6e\147\x20\164\150\145\x20\x62\141\143\153\165\x70\40\165\x73\151\x6e\x67\x20\x46\124\x50\40\141\143\x63\x65\x73\163\56", "\x6d\151\156\x69\157\162\141\x6e\147\x65\55\157\x61\x75\x74\150\55\157\151\144\x63\x2d\x73\151\156\x67\x6c\x65\x2d\163\151\147\x6e\x2d\x6f\x6e") . "\x3c\57\x62\76\74\x2f\x64\151\166\76\74\144\x69\x76\x20\x73\164\171\x6c\x65\75\42\143\x6f\x6c\157\162\72\x20\43\146\60\x30\x3b\x22\76\74\x62\76" . __("\x3c\142\x72\x20\57\76\124\x61\x6b\x65\x20\x61\x20\155\x69\x6e\165\164\145\x20\x74\x6f\x20\143\x68\145\x63\x6b\40\164\150\x65\40\143\150\141\156\x67\x65\154\157\147\40\157\146\40\x6c\141\164\x65\x73\164\x20\166\x65\162\x73\x69\x6f\x6e\40\x6f\146\40\164\150\x65\x20\160\154\x75\147\151\x6e\x2e\40\x48\x65\x72\145\47\163\40\167\150\x79\40\x79\157\x75\x20\x6e\145\x65\144\40\x74\157\40\165\160\144\x61\x74\145\72", "\x6d\x69\156\x69\157\x72\x61\156\x67\145\x2d\157\141\165\164\x68\x2d\157\x69\x64\143\x2d\x73\151\156\x67\x6c\145\x2d\x73\x69\147\156\55\157\x6e") . "\74\x2f\142\x3e\x3c\x2f\x64\x69\x76\x3e";
        echo "\74\144\151\x76\40\163\164\x79\x6c\x65\75\x22\146\x6f\156\x74\55\x77\145\x69\147\150\x74\72\x20\x6e\157\162\155\141\154\x3b\42\x3e" . $Lg . "\x3c\57\144\151\166\76\x3c\142\x3e\x4e\x6f\x74\x65\x3a\74\x2f\x62\76\x20\x50\x6c\x65\141\163\x65\40\x63\x6c\151\143\x6b\x20\x6f\156\x20\74\142\x3e\126\x69\x65\x77\x20\x56\145\x72\163\x69\x6f\x6e\x20\x64\145\x74\141\151\154\x73\74\x2f\142\76\40\x6c\x69\156\153\40\164\x6f\40\147\145\x74\40\143\157\155\160\154\x65\x74\x65\40\143\150\141\156\147\x65\154\157\147\40\141\156\144\x20\x6c\151\x63\x65\x6e\163\x65\40\x69\x6e\x66\x6f\162\x6d\x61\164\x69\157\156\56\40\103\154\x69\143\x6b\x20\157\156\x20\x3c\142\x3e\125\160\x64\x61\x74\x65\40\x4e\x6f\167\x3c\x2f\x62\76\x20\154\x69\x6e\x6b\x20\x74\157\x20\x75\160\144\141\164\x65\x20\164\x68\145\x20\x70\x6c\x75\x67\151\x6e\x20\x74\157\40\x6c\141\x74\145\x73\x74\40\x76\145\162\163\x69\157\156\56";
        zlc:
    }
    public function mo_oauth_license_domain_notice()
    {
        echo "\74\x64\151\x76\x20\x69\144\x3d\x22\155\x65\x73\x73\141\x67\x65\x22\40\x73\x74\171\154\145\75\42\x62\x61\143\153\x67\x72\x6f\165\x6e\x64\x3a\x23\146\x66\x65\70\145\70\73\x20\x62\157\162\x64\x65\162\x2d\162\x61\144\x69\x75\163\x3a\x34\160\170\x3b\x20\146\157\x6e\164\55\163\151\172\145\x3a\x31\63\160\170\x3b\x20\142\x6f\162\144\x65\x72\72\x20\61\160\x78\40\163\x6f\x6c\151\x64\40\162\x65\x64\x22\x20\x63\x6c\141\x73\163\x3d\x22\156\157\x74\x69\143\x65\40\156\157\x74\x69\x63\x65\40\x6e\x6f\x74\x69\x63\x65\55\167\141\x72\x6e\151\156\147\42\76\15\xa\x9\11\x9\11\x3c\x69\x6d\x67\40\163\x72\143\x3d\x22" . MOC_URL . "\162\145\x73\157\165\162\143\145\163\57\x69\x6d\141\147\145\x73\x2f\167\x61\162\156\151\156\147\x2e\160\x6e\x67" . "\42\x20\143\154\141\163\163\75\42\141\x6c\x69\x67\156\x6c\145\x66\164\42\40\150\x65\x69\x67\x68\x74\75\42\x38\x37\x22\x20\x77\x69\144\x74\150\x3d\x22\x36\x36\42\40\141\154\164\75\x22\155\151\x6e\151\117\162\x61\156\147\x65\40\154\x6f\x67\x6f\x22\40\163\164\x79\x6c\145\x3d\x22\x6d\x61\162\147\x69\156\x3a\62\160\x78\40\x30\160\170\x20\60\x70\x78\x20\60\x3b\x20\150\x65\151\x67\x68\x74\72\x35\60\160\170\73\40\x77\x69\144\164\x68\72\x20\x35\x30\x70\170\x3b\42\76\74\57\x69\155\147\x3e\15\xa\x9\x9\x9\x9\x3c\x68\63\x20\163\x74\x79\154\145\75\x22\146\x6f\156\x74\x2d\x73\x69\172\145\72\61\x2e\62\x72\145\155\73\40\155\x61\162\147\151\x6e\72\40\x31\66\x2e\62\160\x78\40\x30\40\61\66\56\x32\x70\x78\42\76\155\x69\156\151\x4f\x72\141\x6e\x67\x65\40\117\x41\165\x74\x68\x20\57\40\117\160\145\x6e\111\x44\x20\123\x69\x6e\x67\154\x65\x20\123\x69\147\x6e\x2d\x4f\156\40\154\x69\x63\x65\x6e\163\145\x20\156\x6f\x74\40\x66\157\x75\156\144\40\146\x6f\162\x20\x74\150\151\x73\x20\144\157\155\x61\x69\x6e\56\x3c\x2f\x68\x33\x3e\15\12\11\x9\11\x9\x3c\160\x20\x73\164\171\x6c\x65\x20\75\40\42\x66\157\x6e\164\55\x73\151\172\x65\x3a\x31\x34\x70\170\x3b\40\x66\157\156\x74\x2d\x77\145\151\x67\x68\164\x3a\x20\65\60\60\x3b\42\76\15\xa\11\11\x9\11\x9\131\x6f\165\162\x20\154\x69\x63\x65\156\x73\145\40\153\x65\171\x20\x69\163\x20\151\x6e\x76\x61\154\x69\144\x20\x6f\x72\40\145\x78\160\x69\x72\145\x64\56\x20\101\x73\x20\x70\145\162\40\x6f\165\x72\x20\154\151\x63\x65\x6e\163\151\x6e\x67\x20\160\157\154\151\x63\x79\40\171\157\x75\40\143\141\x6e\40\157\x6e\154\x79\x20\x75\163\x65\40\157\156\145\40\x6c\x69\143\145\156\x73\x65\x20\141\164\x20\157\x6e\145\x20\x64\x6f\155\x61\x69\x6e\x20\141\164\x20\141\40\x74\151\x6d\145\x2e\40\x49\x6e\40\143\x61\x73\145\x20\x79\x6f\165\x20\167\141\x6e\x74\x20\x74\x6f\40\x75\x73\145\x20\164\150\x65\40\160\154\165\147\x69\156\40\157\156\x20\155\165\x6c\164\151\x70\154\145\x20\x64\x6f\155\141\151\156\163\x20\141\164\x20\x61\x20\164\x69\x6d\x65\40\171\157\165\x20\167\x6f\x75\x6c\144\x20\156\145\145\x64\40\164\x6f\x20\x67\157\x20\146\157\162\x20\x6d\165\x74\154\x74\151\x70\x6c\145\x20\x6c\x69\x63\x65\x6e\x73\145\163\x2e\40\x46\x6f\162\x20\x6d\x6f\162\x65\40\151\156\146\157\x72\x6d\141\x74\x69\x6f\x6e\40\x70\x6c\x65\x61\163\145\x20\x72\145\x61\x63\150\40\157\x75\x74\40\x74\x6f\x20\74\x61\40\x68\162\x65\146\75\42\155\141\151\154\164\x6f\72\x6f\141\x75\164\x68\163\165\160\160\x6f\162\164\100\170\x65\143\165\162\x69\146\x79\x2e\143\157\155\x22\76\x6f\141\165\164\x68\163\165\x70\160\157\162\x74\100\170\x65\x63\x75\162\x69\146\171\x2e\143\157\155\74\57\141\x3e\56\x3c\142\162\76\74\142\x72\76\120\154\x65\x61\163\145\x20\160\165\162\143\150\x61\x73\x65\x20\x61\40\156\x65\x77\40\x6c\151\143\145\156\163\145\40\x6b\x65\171\40\x6f\162\40\x64\145\x61\x63\164\151\166\141\x74\145\40\x74\150\x65\40\145\x78\x69\x73\x74\151\156\147\40\157\x6e\145\x20\146\x72\x6f\x6d\x20\141\x6e\x6f\x74\150\145\x72\40\163\x69\x74\145\x2e\x3c\142\162\76\74\142\162\x3e\40\x49\x66\x20\x79\x6f\x75\40\143\x6f\156\164\151\x6e\165\x65\40\164\x6f\x20\x75\163\x65\x20\164\x68\145\40\160\154\165\147\151\156\40\151\164\40\x77\x69\154\x6c\40\x72\145\x73\165\x6c\164\40\151\x6e\40\x66\x6f\x6c\154\x6f\x77\151\x6e\147\x20\72\55\40\xd\12\11\x9\x9\11\74\57\x70\76\15\xa\x9\x9\x9\x9\x3c\154\151\x20\x73\x74\171\154\x65\75\42\155\x61\x72\x67\x69\x6e\72\x30\x70\170\40\55\62\x70\170\40\x32\x70\170\40\x31\x33\160\x78\42\76\15\12\x9\11\11\11\11\x3c\142\x3e\104\x69\x73\x61\142\x6c\x69\x6e\147\x20\x6f\x66\x20\141\x64\155\151\156\x20\x61\143\143\x65\163\163\x20\x74\157\40\x75\160\x64\141\164\145\x20\160\154\x75\147\151\x6e\x20\x63\157\x6e\146\x69\147\165\x72\x61\x74\151\x6f\x6e\56\15\xa\x9\x9\x9\x9\74\57\x6c\x69\76\15\xa\11\11\x9\11\74\x6c\151\40\x73\164\171\154\145\75\42\155\141\x72\x67\151\156\x3a\60\x70\x78\40\60\x70\170\x20\62\160\170\x20\x31\x33\x70\x78\42\76\xd\12\x9\x9\x9\11\x9\x44\x69\163\x61\x62\x6c\x69\x6e\147\x20\157\x66\x20\x53\x53\x4f\40\x6f\x6e\x20\164\150\x69\163\40\x64\157\155\141\x69\156\56\x3c\x2f\x62\x3e\xd\xa\11\11\11\x9\x3c\x2f\154\151\x3e\xd\xa\11\11\x9\x9\x3c\x62\x72\76\xd\12\11\11\x9\x20\40\74\57\144\x69\x76\76";
    }
    public function mo_oauth_client_dismiss_notice()
    {
        global $Qc;
        if (!empty($_GET["\x6d\x6f\157\141\165\x74\150\x63\154\x69\x65\156\x74\55\144\151\163\155\151\x73\163"])) {
            goto qsd;
        }
        return;
        qsd:
        if (wp_verify_nonce($_GET["\155\x6f\157\141\x75\x74\x68\143\154\151\x65\156\x74\x2d\144\151\x73\x6d\151\163\163"], "\x6f\141\x75\x74\150\55\x63\x6c\151\145\156\164\55\x64\151\163\x6d\x69\x73\x73")) {
            goto CDV;
        }
        return;
        CDV:
        if (!(isset($_GET["\x6d\x6f\157\x61\x75\x74\150\143\x6c\151\145\x6e\x74\55\x64\151\163\155\151\x73\x73"]) && wp_verify_nonce($_GET["\x6d\157\x6f\141\165\x74\150\143\154\151\x65\x6e\x74\x2d\x64\x69\163\155\151\x73\163"], "\157\x61\x75\x74\x68\55\x63\154\x69\x65\x6e\x74\55\144\151\x73\155\x69\x73\163"))) {
            goto XJ3;
        }
        $doO = new DateTime();
        $doO->modify("\53\x31\40\144\141\x79");
        $Qc->mo_oauth_client_update_option("\x6d\x6f\55\157\x61\165\164\x68\x2d\143\154\x69\145\x6e\x74\55\x70\x6c\x75\x67\151\156\55\x74\151\155\x65\162", $doO);
        XJ3:
    }
    function mo_oauth_client_create_backup_dir()
    {
        $nw2 = plugin_dir_path(__FILE__);
        $nw2 = rtrim($nw2, "\x2f");
        $nw2 = rtrim($nw2, "\x5c");
        $STK = get_plugin_data(__FILE__);
        $CpR = $STK["\x54\145\170\x74\x44\157\x6d\141\151\156"];
        $OK4 = wp_upload_dir();
        $KpO = $OK4["\x62\x61\163\x65\144\151\162"];
        $OK4 = rtrim($KpO, "\x2f");
        if (is_writable($OK4)) {
            goto wc1;
        }
        return;
        wc1:
        $yhb = $OK4 . DIRECTORY_SEPARATOR . "\x62\x61\x63\x6b\x75\x70" . DIRECTORY_SEPARATOR . $CpR . "\x2d\142\141\143\153\x75\x70\x2d" . $this->current_version;
        if (file_exists($yhb)) {
            goto PfY;
        }
        mkdir($yhb, 0777, true);
        PfY:
        $FA = $nw2;
        $ObV = $yhb;
        $this->mo_oauth_client_copy_files_to_backup_dir($FA, $ObV);
    }
    function mo_oauth_client_copy_files_to_backup_dir($nw2, $yhb)
    {
        if (!is_dir($nw2)) {
            goto DX4;
        }
        $l3c = scandir($nw2);
        DX4:
        if (!empty($l3c)) {
            goto Sjm;
        }
        return;
        Sjm:
        foreach ($l3c as $HM) {
            if (!($HM == "\56" || $HM == "\x2e\x2e")) {
                goto i4a;
            }
            goto Y8g;
            i4a:
            $Hb8 = $nw2 . DIRECTORY_SEPARATOR . $HM;
            $zmo = $yhb . DIRECTORY_SEPARATOR . $HM;
            if (is_dir($Hb8)) {
                goto PcJ;
            }
            copy($Hb8, $zmo);
            goto nP2;
            PcJ:
            if (file_exists($zmo)) {
                goto HFu;
            }
            mkdir($zmo, 0777, true);
            HFu:
            $this->mo_oauth_client_copy_files_to_backup_dir($Hb8, $zmo);
            nP2:
            Y8g:
        }
        UNW:
    }
}
function mo_oauth_client_update()
{
    global $Qc;
    $BoC = plugin_basename(dirname(__FILE__) . "\x2f\155\x6f\x5f\157\x61\x75\x74\x68\137\163\x65\164\164\151\156\x67\x73\x2e\160\150\x70");
    if (!($Qc->mo_oauth_client_get_option("\155\157\x5f\x6f\x61\165\164\x68\x5f\x63\154\151\145\x6e\x74\x5f\165\x70\144\141\x74\x65\137\143\150\x65\x63\x6b\137\x77\x70\x5f\x36\137\x38") !== "\164\162\165\145")) {
        goto rSl;
    }
    $bxg = get_site_transient("\x75\160\144\x61\164\145\x5f\160\154\165\147\151\x6e\163");
    if (!isset($bxg->response[$BoC])) {
        goto Gb1;
    }
    unset($bxg->response[$BoC]);
    Gb1:
    set_site_transient("\x75\160\144\x61\164\x65\137\160\x6c\165\147\x69\x6e\163", $bxg);
    $Qc->mo_oauth_client_update_option("\155\157\137\x6f\x61\x75\164\x68\x5f\x63\x6c\x69\x65\x6e\x74\137\165\x70\x64\141\164\x65\x5f\143\x68\x65\143\x6b\137\167\x70\137\66\x5f\x38", "\164\x72\x75\145");
    rSl:
    $vV = $Qc->get_plugin_config()->get_current_config();
    $p51 = time();
    if (empty($vV["\x6d\157\137\144\164\145\137\x64\x61\164\141"])) {
        goto uyw;
    }
    $p51 = strtotime($Qc->mooauthdecrypt($vV["\155\x6f\137\x64\164\x65\x5f\x64\141\x74\141"]));
    uyw:
    $d0 = mo_oauth_client_options_plugin_constants::HOSTNAME;
    $KbS = mo_oauth_client_options_plugin_constants::Version;
    $V1g = $d0 . "\57\x6d\157\x61\x73\x2f\141\160\151\x2f\x70\x6c\x75\x67\151\156\x2f\155\x65\164\x61\144\x61\x74\141";
    $cD9 = new mo_oauth_client_update_framework($KbS, $V1g, $BoC);
    add_action("\151\156\137\x70\154\x75\147\151\156\x5f\x75\160\144\141\x74\145\x5f\155\145\163\163\141\x67\x65\55{$BoC}", array($cD9, "\155\x6f\x5f\157\x61\x75\x74\150\x5f\x63\154\x69\145\x6e\x74\x5f\160\x6c\x75\x67\151\156\137\165\x70\144\141\164\145\137\155\145\x73\x73\141\x67\x65"), 10, 2);
    $e8 = new SignInSettingsSettings();
    $vV = $e8->get_config_option();
    if ($Qc->mo_oauth_is_cld()) {
        goto ZJl;
    }
    if (!has_action("\x6d\157\x5f\144\157\155\151\141\156\x5f\143\x68\x65\x63\x6b\x65\162")) {
        goto S4a;
    }
    do_action("\x6d\157\137\x64\157\x6d\x69\x61\156\137\x63\x68\145\x63\x6b\145\162");
    return;
    S4a:
    add_action("\x61\x64\x6d\151\156\137\x68\145\x61\x64", array($cD9, "\155\157\x5f\157\141\x75\x74\150\137\x6c\x69\x63\145\x6e\x73\x65\x5f\144\157\x6d\x61\151\x6e\x5f\x6e\157\x74\151\x63\145"));
    ZJl:
    add_action("\x61\x64\x6d\151\156\137\x6e\x6f\x74\x69\143\145\163", array($cD9, "\x6d\157\x5f\x6f\x61\165\164\150\x5f\143\x6c\x69\x65\156\164\137\144\x69\163\x6d\151\x73\x73\137\x6e\157\164\151\x63\x65"), 50);
    if (!$Qc->mo_oauth_client_get_option("\x6d\157\x5f\157\141\165\164\150\x5f\x73\154\145")) {
        goto Ubi;
    }
    $Qc->mo_oauth_client_update_option("\x6d\x6f\x5f\157\141\x75\164\x68\137\x73\x6c\x65\137\x6d\x65\x73\163\x61\x67\145", "\131\x6f\165\162\40\x4f\101\x75\164\150\40\57\40\117\x70\145\x6e\x49\104\40\103\x6f\x6e\x6e\x65\143\164\x20\x70\154\165\x67\151\156\40\154\x69\143\x65\x6e\x73\145\x20\150\141\x73\40\142\x65\145\x6e\40\x65\170\160\x69\162\145\x64\x2e\x20\x59\x6f\x75\x20\141\162\145\x20\155\x69\163\x73\x69\x6e\147\x20\x6f\165\x74\x20\157\156\40\165\160\144\x61\x74\x65\x73\40\141\x6e\144\40\x73\165\160\x70\x6f\162\164\41\x20\x50\154\145\x61\163\x65\40\x3c\141\x20\150\x72\145\x66\x3d\42" . mo_oauth_client_options_plugin_constants::HOSTNAME . "\57\x6d\157\141\x73\x2f\x6c\157\x67\x69\156\x3f\162\145\x64\x69\162\145\143\x74\x55\x72\x6c\75" . mo_oauth_client_options_plugin_constants::HOSTNAME . "\x2f\x6d\x6f\x61\163\x2f\141\x64\x6d\151\156\x2f\143\165\163\164\x6f\x6d\x65\162\x2f\x6c\151\x63\x65\156\x73\x65\x72\145\x6e\145\x77\x61\154\x73\77\162\145\156\145\x77\141\154\162\x65\161\165\145\x73\164\x3d" . mo_oauth_client_options_plugin_constants::LICENSE_TYPE . "\40\42\x20\x74\141\162\x67\145\164\75\x22\x5f\x62\x6c\x61\x6e\x6b\42\x3e\x3c\x62\x3e\x43\154\151\x63\153\x20\x48\145\x72\145\74\x2f\142\x3e\x3c\x2f\x61\x3e\40\x74\157\x20\x72\x65\x6e\x65\167\x20\164\150\x65\40\123\x75\x70\160\157\x72\x74\40\141\156\144\x20\x4d\141\151\156\x74\x65\156\141\143\x65\x20\x70\x6c\x61\x6e\x2e");
    Ubi:
}
