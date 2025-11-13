<?php


namespace MoOauthClient\Standard;

use MoOauthClient\Customer as NormalCustomer;
class Customer extends NormalCustomer
{
    public $email;
    public $phone;
    private $default_customer_key = "\61\66\x35\65\x35";
    private $default_api_key = "\x66\x46\144\x32\x58\x63\x76\124\107\104\145\x6d\x5a\x76\x62\x77\x31\x62\143\125\x65\163\116\x4a\x57\x45\x71\113\x62\142\125\161";
    public function check_customer_ln()
    {
        global $Qc;
        $QU = $Qc->mo_oauth_client_get_option("\x68\157\163\x74\x5f\x6e\141\x6d\145") . "\57\x6d\x6f\x61\x73\57\x72\145\163\x74\x2f\143\x75\x73\164\x6f\x6d\145\x72\57\x6c\151\143\145\156\163\145";
        $S9 = $Qc->mo_oauth_client_get_option("\x6d\157\x5f\157\141\x75\164\x68\x5f\x61\144\x6d\x69\156\x5f\143\165\x73\x74\x6f\155\x65\162\x5f\x6b\x65\x79");
        $Dr = $Qc->mo_oauth_client_get_option("\155\x6f\137\157\141\x75\x74\x68\137\141\144\x6d\x69\x6e\x5f\x61\160\151\137\153\x65\x79");
        $U_ = $Qc->mo_oauth_client_get_option("\155\x6f\137\157\x61\165\164\150\137\141\144\155\x69\x6e\137\145\155\141\151\154");
        $Cd = $Qc->mo_oauth_client_get_option("\x6d\157\137\157\x61\x75\x74\x68\x5f\141\x64\155\151\156\137\x70\x68\x6f\156\145");
        $ci = self::get_timestamp();
        $Nf = $S9 . $ci . $Dr;
        $R9 = hash("\x73\150\141\x35\61\62", $Nf);
        $lW = "\x43\x75\x73\164\157\155\x65\x72\55\113\145\171\72\40" . $S9;
        $S3 = "\124\151\155\x65\163\164\x61\x6d\160\72\40" . $ci;
        $IS = "\101\165\x74\x68\x6f\x72\151\x7a\x61\x74\151\x6f\x6e\x3a\40" . $R9;
        $uB = '';
        $uB = array("\143\x75\x73\164\157\x6d\145\162\111\144" => $S9, "\141\x70\160\154\x69\x63\141\164\x69\157\x6e\x4e\141\x6d\x65" => "\167\x70\x5f\x6f\x61\x75\x74\x68\137\x63\154\151\145\156\164\x5f" . \strtolower($Qc->get_versi_str()) . "\137\160\x6c\x61\x6e");
        $qo = wp_json_encode($uB);
        $yc = array("\x43\157\156\x74\x65\156\164\55\x54\x79\x70\x65" => "\141\160\160\x6c\x69\x63\x61\164\x69\157\156\x2f\152\x73\157\x6e");
        $yc["\103\165\163\164\x6f\155\145\162\x2d\x4b\x65\x79"] = $S9;
        $yc["\124\151\155\145\163\164\141\x6d\160"] = $ci;
        $yc["\x41\165\x74\x68\157\x72\151\172\141\x74\x69\x6f\156"] = $R9;
        $Kl = array("\155\x65\x74\x68\157\144" => "\x50\117\x53\124", "\142\x6f\144\171" => $qo, "\x74\x69\155\145\157\165\164" => "\61\x35", "\162\145\x64\x69\162\x65\x63\x74\x69\x6f\x6e" => "\x35", "\150\164\x74\x70\166\145\x72\x73\x69\x6f\x6e" => "\x31\x2e\x30", "\x62\154\157\x63\153\x69\x6e\x67" => true, "\150\145\141\x64\x65\162\163" => $yc);
        $om = wp_remote_post($QU, $Kl);
        if (!is_wp_error($om)) {
            goto Bjh;
        }
        $xR = $om->get_error_message();
        echo "\123\157\x6d\145\164\150\151\156\147\x20\167\145\x6e\164\40\x77\162\x6f\x6e\x67\x3a\x20" . esc_attr($xR);
        exit;
        Bjh:
        return wp_remote_retrieve_body($om);
    }
    public function XfskodsfhHJ($YR)
    {
        global $Qc;
        $QU = $Qc->mo_oauth_client_get_option("\x68\157\163\x74\x5f\156\141\x6d\145") . "\57\x6d\x6f\x61\163\57\141\160\x69\57\142\x61\x63\x6b\165\160\143\x6f\x64\145\x2f\166\x65\x72\151\146\x79";
        $S9 = $Qc->mo_oauth_client_get_option("\x6d\x6f\x5f\x6f\141\165\x74\150\x5f\141\x64\155\x69\156\137\x63\165\163\x74\157\155\x65\162\x5f\153\x65\x79");
        $Dr = $Qc->mo_oauth_client_get_option("\x6d\157\x5f\157\141\x75\164\150\137\141\144\155\x69\x6e\x5f\x61\160\x69\x5f\153\145\171");
        $U_ = $Qc->mo_oauth_client_get_option("\x6d\x6f\137\x6f\x61\165\164\150\137\141\x64\155\x69\x6e\x5f\x65\x6d\141\x69\x6c");
        $Cd = $Qc->mo_oauth_client_get_option("\x6d\x6f\137\x6f\141\165\164\x68\137\x61\144\155\x69\x6e\137\x70\150\157\156\145");
        $ci = self::get_timestamp();
        $tJ = $Qc->mo_oauth_client_get_main_domain_name();
        $Nf = $S9 . $ci . $Dr;
        $R9 = hash("\x73\x68\x61\65\61\62", $Nf);
        $lW = "\103\165\163\164\157\155\x65\x72\x2d\x4b\145\x79\x3a\x20" . $S9;
        $S3 = "\x54\x69\x6d\145\163\164\x61\155\x70\x3a\x20" . $ci;
        $IS = "\101\165\x74\x68\x6f\162\x69\x7a\141\x74\x69\x6f\156\x3a\40" . $R9;
        $uB = '';
        $uB = array("\x63\x6f\x64\x65" => $YR, "\143\x75\x73\164\x6f\x6d\145\162\x4b\145\171" => $S9, "\141\x64\x64\x69\x74\x69\x6f\x6e\141\x6c\x46\151\145\x6c\x64\163" => array("\x66\151\x65\x6c\x64\61" => $tJ));
        $qo = wp_json_encode($uB);
        $yc = array("\103\x6f\156\x74\145\156\164\55\x54\171\160\145" => "\x61\x70\160\x6c\x69\x63\x61\164\151\x6f\x6e\x2f\152\163\157\156");
        $yc["\103\165\163\164\x6f\x6d\x65\x72\55\113\x65\171"] = $S9;
        $yc["\124\x69\155\145\x73\164\x61\155\x70"] = $ci;
        $yc["\101\x75\164\x68\x6f\x72\x69\172\141\164\x69\x6f\156"] = $R9;
        $Kl = array("\155\x65\x74\x68\x6f\144" => "\120\x4f\123\124", "\x62\157\144\x79" => $qo, "\x74\151\x6d\x65\157\x75\x74" => "\61\65", "\x72\x65\x64\x69\162\145\x63\164\x69\x6f\x6e" => "\65", "\150\164\164\160\x76\145\162\x73\151\x6f\x6e" => "\x31\x2e\x30", "\142\x6c\157\143\153\151\x6e\x67" => true, "\150\x65\x61\x64\145\x72\163" => $yc);
        $om = wp_remote_post($QU, $Kl);
        if (!is_wp_error($om)) {
            goto UUT;
        }
        $xR = $om->get_error_message();
        echo "\x53\x6f\155\x65\x74\x68\151\156\x67\40\x77\x65\x6e\x74\x20\x77\162\157\x6e\x67\x3a\40" . esc_attr($xR);
        exit;
        UUT:
        return wp_remote_retrieve_body($om);
    }
}
