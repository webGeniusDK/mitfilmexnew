<?php


namespace MoOauthClient\LicenseLibrary\Utils;

use MoOauthClient\LicenseLibrary\Classes\Mo_License_API_Client;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Library;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
if (defined("\101\x42\123\120\x41\124\110")) {
    goto R9y;
}
exit;
R9y:
class Mo_License_Actions_Utility
{
    public static function fetch_license_expiry_date()
    {
        try {
            $XOR = Mo_License_API_Client::fetch_license_info();
            if (!empty($XOR)) {
                goto CWj;
            }
            return false;
            CWj:
            $XOR = json_decode($XOR, true);
            if (!(!empty($XOR["\x73\164\x61\x74\165\x73"]) && strcasecmp($XOR["\x73\164\x61\164\165\x73"], "\123\125\x43\103\105\x53\123") === 0)) {
                goto JtK;
            }
            if (empty($XOR["\154\x69\143\145\x6e\163\145\105\x78\x70\x69\162\171"])) {
                goto kam;
            }
            return $XOR["\154\x69\143\145\156\163\145\105\170\160\x69\x72\x79"];
            kam:
            return false;
            JtK:
            return false;
        } catch (\Exception $mG) {
            return false;
        }
    }
    public static function get_current_environment_hook_name($Pn)
    {
        return Mo_License_Constants::ENVIRONMENT_SPECIFIC_HOOKS[$Pn][Mo_License_Library::$environment_type];
    }
    public static function get_environment_type()
    {
        if (!function_exists("\x69\163\x5f\x70\x6c\165\x67\x69\x6e\137\141\x63\164\151\x76\145\137\x66\157\x72\x5f\x6e\145\164\x77\x6f\162\153")) {
            require_once ABSPATH . "\x2f\167\160\x2d\x61\x64\x6d\x69\156\57\x69\x6e\143\x6c\165\x64\145\x73\x2f\x70\154\165\x67\151\x6e\x2e\160\x68\160";
        }
        $MXH = explode("\x2f", Mo_License_Config::PLUGIN_FILE);
        $VYG = (array) Mo_License_Dao::mo_get_option("\x61\143\164\x69\166\x65\137\163\151\x74\x65\167\151\144\x65\x5f\160\154\165\x67\151\156\163", array());
        if (is_plugin_active_for_network(Mo_License_Config::PLUGIN_FILE)) {
            goto BeL;
        }
        if (!empty($VYG)) {
            goto JNA;
        }
        goto s0G;
        BeL:
        return "\156\145\164\167\157\x72\153";
        goto s0G;
        JNA:
        foreach ($VYG as $VjC => $Vs) {
            if (!(strpos($VjC, $MXH[0]) !== false)) {
                goto u8b;
            }
            return "\156\145\x74\167\x6f\x72\x6b";
            u8b:
            vJu:
        }
        m1m:
        s0G:
        return "\x73\164\x61\156\x64\x61\x6c\x6f\x6e\x65";
    }
}
