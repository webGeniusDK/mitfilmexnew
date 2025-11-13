<?php


namespace MoOauthClient\Standard;

use MoOauthClient\MOUtils as CommonUtils;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
class MOUtils extends CommonUtils
{
    private function manage_deactivate_cache()
    {
        global $Qc;
        $yY = $Qc->mo_oauth_client_get_option("\x6d\x6f\x5f\x6f\x61\x75\x74\150\137\x6c\153");
        if (!(!$Qc->mo_oauth_is_customer_registered() || false === $yY || empty($yY))) {
            goto zKX;
        }
        return;
        zKX:
        $d0 = $Qc->mo_oauth_client_get_option("\150\x6f\x73\x74\x5f\x6e\141\155\x65");
        $QU = $d0 . "\57\x6d\157\x61\163\57\141\x70\151\x2f\x62\x61\143\153\165\x70\x63\157\144\145\57\x75\160\144\141\x74\145\x73\164\141\x74\x75\x73";
        $S9 = $Qc->mo_oauth_client_get_option("\155\x6f\x5f\157\141\165\164\x68\137\x61\x64\x6d\151\x6e\x5f\143\165\x73\x74\x6f\155\145\162\137\x6b\145\x79");
        $Dr = $Qc->mo_oauth_client_get_option("\155\157\x5f\157\x61\x75\164\150\x5f\x61\144\155\151\x6e\137\x61\x70\x69\137\x6b\x65\171");
        $YR = $Qc->mooauthdecrypt($yY);
        $ci = round(microtime(true) * 1000);
        $ci = number_format($ci, 0, '', '');
        $Nf = $S9 . $ci . $Dr;
        $R9 = hash("\163\150\141\65\61\x32", $Nf);
        $lW = "\103\x75\x73\x74\157\155\145\162\55\113\145\171\72\40" . $S9;
        $S3 = "\x54\151\x6d\x65\x73\164\141\155\x70\72\40" . $ci;
        $IS = "\x41\165\164\150\157\x72\x69\172\141\164\x69\x6f\x6e\72\40" . $R9;
        $uB = '';
        $uB = array("\x63\157\x64\x65" => $YR, "\143\165\x73\x74\157\x6d\145\x72\113\145\171" => $S9, "\141\144\144\151\x74\x69\x6f\156\x61\154\x46\151\x65\x6c\144\x73" => array("\x66\x69\x65\x6c\x64\61" => site_url()));
        $qo = wp_json_encode($uB);
        $yc = array("\x43\157\x6e\164\x65\x6e\x74\x2d\x54\x79\x70\x65" => "\x61\x70\160\154\151\x63\141\164\151\x6f\156\x2f\152\x73\x6f\156");
        $yc["\103\x75\x73\164\157\155\145\162\55\x4b\145\x79"] = $S9;
        $yc["\x54\x69\x6d\145\x73\164\141\x6d\160"] = $ci;
        $yc["\101\165\164\150\x6f\162\x69\172\x61\164\151\157\156"] = $R9;
        $Kl = array("\x6d\145\x74\150\157\144" => "\120\x4f\123\x54", "\142\157\x64\x79" => $qo, "\164\x69\155\x65\x6f\x75\164" => "\x31\65", "\x72\145\x64\151\x72\145\143\x74\151\x6f\156" => "\65", "\150\164\x74\160\x76\x65\162\163\151\157\x6e" => "\x31\56\x30", "\142\154\x6f\x63\x6b\x69\x6e\147" => true, "\150\145\141\144\x65\162\163" => $yc);
        $om = wp_remote_post($QU, $Kl);
        if (!is_wp_error($om)) {
            goto zrB;
        }
        $xR = $om->get_error_message();
        echo "\123\x6f\155\x65\164\150\151\156\147\x20\167\145\x6e\x74\40\167\162\157\156\147\72\x20" . esc_attr($xR);
        exit;
        zrB:
        return wp_remote_retrieve_body($om);
    }
    public function deactivate_plugin()
    {
        $this->manage_deactivate_cache();
        parent::deactivate_plugin();
        $this->mo_oauth_client_delete_option("\x6d\157\x5f\157\141\x75\164\x68\x5f\154\x6b");
        $this->mo_oauth_client_delete_option("\x6d\x6f\x5f\157\141\165\x74\x68\137\x6c\x76");
        $this->mo_oauth_client_delete_option("\x6d\157\x5f\157\141\x75\164\x68\137\x6c\144");
    }
    public function is_url($QU)
    {
        $om = [];
        if (empty($QU)) {
            goto s2Q;
        }
        $om = @get_headers($QU) ? @get_headers($QU) : [];
        s2Q:
        $G6 = preg_grep("\57\x28\56\52\51\62\60\60\40\117\113\57", $om);
        return (bool) (sizeof($G6) > 0);
    }
    public function mo_oauth_aemoutcrahsaphtn()
    {
        if (!class_exists("\115\157\117\141\x75\164\x68\103\x6c\x69\x65\x6e\164\134\114\x69\x63\145\156\x73\x65\x4c\x69\142\162\141\x72\x79\134\x4d\157\137\x4c\x69\143\145\156\163\145\x5f\x53\145\162\x76\x69\143\145")) {
            goto JaN;
        }
        $FG = Mo_License_Service::is_license_expired();
        return !$FG["\123\124\x41\124\125\123"] ? "\144\151\x73\141\142\154\x65\x64" : "\x65\x6e\141\142\154\145\x64";
        JaN:
        return "\144\151\x73\x61\x62\x6c\145\x64";
    }
}
