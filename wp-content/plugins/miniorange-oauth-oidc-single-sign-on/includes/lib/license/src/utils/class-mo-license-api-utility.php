<?php


namespace MoOauthClient\LicenseLibrary\Utils;

use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
if (defined("\x41\102\123\120\x41\x54\110")) {
    goto Q4r;
}
exit;
Q4r:
class Mo_License_API_Utility
{
    public static function get_current_time_in_millis($S9)
    {
        $Dr = Mo_License_Dao::mo_get_option(Mo_License_Config::API_KEY_OPTION);
        $ci = round(microtime(true) * 1000);
        $Nf = $S9 . number_format($ci, 0, '', '') . $Dr;
        $R9 = hash("\163\150\x61\x35\x31\62", $Nf);
        $ci = number_format($ci, 0, '', '');
        return array("\155\151\x6c\154\x69\124\x69\x6d\145" => $ci, "\150\x61\163\x68" => $R9);
    }
    public static function get_api_headers($S9, $dBZ, $R9)
    {
        return array("\x43\x6f\x6e\164\145\156\164\55\124\x79\x70\145" => "\141\160\160\154\x69\x63\x61\164\x69\157\156\x2f\x6a\x73\x6f\156", "\103\165\163\x74\157\x6d\145\x72\55\x4b\145\x79" => $S9, "\x54\x69\x6d\145\x73\x74\141\155\x70" => $dBZ, "\x41\165\x74\150\x6f\162\x69\x7a\141\164\151\x6f\156" => $R9);
    }
    public static function get_api_args($uB, $yc)
    {
        $qo = wp_json_encode($uB);
        return array("\155\x65\x74\150\157\144" => "\x50\117\123\x54", "\142\157\144\x79" => $qo, "\x74\151\155\145\x6f\165\164" => "\x31\x30", "\x72\145\x64\x69\162\x65\x63\164\x69\157\156" => "\x35", "\150\164\x74\x70\166\x65\162\163\x69\157\x6e" => "\x31\x2e\60", "\142\154\x6f\143\x6b\151\x6e\147" => true, "\150\x65\141\x64\x65\162\163" => $yc);
    }
    public static function mo_wp_remote_call($QU, $Kl = array(), $gTy = false)
    {
        if (!$gTy) {
            goto rrY;
        }
        $om = wp_remote_get($QU, $Kl);
        goto Nv5;
        rrY:
        $om = wp_remote_post($QU, $Kl);
        Nv5:
        if (!is_wp_error($om)) {
            goto Akk;
        }
        return false;
        goto auo;
        Akk:
        return $om["\142\157\144\171"];
        auo:
    }
}
