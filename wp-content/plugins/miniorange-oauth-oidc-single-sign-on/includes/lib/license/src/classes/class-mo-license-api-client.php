<?php


namespace MoOauthClient\LicenseLibrary\Classes;

use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_API_Utility;
if (defined("\101\102\x53\x50\x41\x54\x48")) {
    goto goL;
}
exit;
goL:
class Mo_License_API_Client
{
    public static function fetch_license_info()
    {
        $QU = Mo_License_Constants::HOSTNAME . "\57\x6d\157\x61\x73\x2f\x72\x65\163\x74\x2f\x63\165\x73\x74\157\155\145\162\57\x6c\151\x63\x65\156\x73\x65";
        $S9 = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        if ($S9) {
            goto Obb;
        }
        return false;
        Obb:
        $s1R = Mo_License_API_Utility::get_current_time_in_millis($S9);
        $uB = array("\143\165\163\x74\157\155\x65\162\x49\x64" => $S9, "\141\160\x70\154\x69\x63\141\x74\x69\x6f\x6e\116\x61\155\x65" => Mo_License_Config::APPLICATION);
        $yc = Mo_License_API_Utility::get_api_headers($S9, $s1R["\155\151\154\154\151\x54\x69\155\x65"], $s1R["\x68\141\x73\150"]);
        $Kl = Mo_License_API_Utility::get_api_args($uB, $yc);
        $om = Mo_License_API_Utility::mo_wp_remote_call($QU, $Kl);
        return $om;
    }
}
