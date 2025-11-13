<?php


namespace MoOauthClient\LicenseLibrary\Classes;

use MoOauthClient\LicenseLibrary\Mo_License_Config;
if (defined("\x41\x42\123\120\x41\x54\110")) {
    goto Vpx;
}
exit;
Vpx:
class Mo_License_Dao
{
    public static function mo_get_option($u7, $dmY = false, $anX = true)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\127\120\137\x53\123":
                return get_option($u7, $dmY);
            case "\x57\x50\x5f\x4d\123":
                return get_site_option($u7, $dmY, $anX);
        }
        Hbr:
        LUb:
    }
    public static function mo_update_option($u7, $Vs)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\127\x50\137\x53\x53":
                return update_option($u7, $Vs);
            case "\127\x50\137\x4d\123":
                return update_site_option($u7, $Vs);
        }
        EVM:
        BbA:
    }
    public static function mo_delete_option($u7)
    {
        switch (Mo_License_Config::PLUGIN_TYPE) {
            case "\x57\x50\137\123\123":
                return delete_option($u7);
            case "\x57\120\x5f\x4d\x53":
                return delete_site_option($u7);
        }
        HMy:
        oW7:
    }
}
