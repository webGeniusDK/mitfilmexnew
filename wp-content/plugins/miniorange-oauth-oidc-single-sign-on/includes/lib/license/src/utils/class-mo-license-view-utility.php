<?php


namespace MoOauthClient\LicenseLibrary\Utils;

use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
if (defined("\x41\x42\x53\x50\x41\124\110")) {
    goto gHa;
}
exit;
gHa:
class Mo_License_View_Utility
{
    public static function get_expiry_admin_notice_class($WcF)
    {
        if ($WcF > 10) {
            goto hs2;
        }
        if ($WcF <= 10) {
            goto A7k;
        }
        goto ZPT;
        hs2:
        return "\x6e\157\164\x69\143\145\x2d\167\141\x72\156\x69\x6e\x67";
        goto ZPT;
        A7k:
        return "\156\157\164\151\x63\x65\x2d\x65\162\162\157\162";
        ZPT:
        return '';
    }
    public static function get_admin_notice_html($qUl, $H6M)
    {
        $Lg = Mo_License_Config::$notice_html[$qUl];
        $Lg["\143\x6f\156\x74\x65\x6e\x74"] = strtr($Lg["\x63\x6f\x6e\x74\145\x6e\164"], $H6M);
        return $Lg;
    }
    public static function get_notice_day_key($WcF)
    {
        if ($WcF <= 60 && $WcF > 30) {
            goto leL;
        }
        if ($WcF <= 30 && $WcF > 10) {
            goto JNR;
        }
        if ($WcF <= 10 && $WcF >= 0) {
            goto TNa;
        }
        if ($WcF < 0 && $WcF >= -Mo_License_Config::GRACE_PERIOD_DAYS) {
            goto xDZ;
        }
        if ($WcF < -Mo_License_Config::GRACE_PERIOD_DAYS) {
            goto MvI;
        }
        goto I_8;
        leL:
        return Mo_License_Constants::EXPIRY_IN_30_TO_60_DAYS;
        goto I_8;
        JNR:
        return Mo_License_Constants::EXPIRY_IN_10_TO_30_DAYS;
        goto I_8;
        TNa:
        return Mo_License_Constants::EXPIRY_IN_10_DAYS;
        goto I_8;
        xDZ:
        return Mo_License_Constants::GRACE_PERIOD_STARTED;
        goto I_8;
        MvI:
        return Mo_License_Constants::GRACE_PERIOD_EXPIRED;
        I_8:
        return false;
    }
    public static function get_widget_notice($H6M)
    {
        $Mf0 = '';
        $n_3 = Mo_License_Service::is_license_expired();
        if (true === $n_3["\x53\124\101\124\125\x53"]) {
            goto nXi;
        }
        if (false === $n_3["\123\x54\101\x54\125\x53"] && "\x4c\x49\x43\x45\x4e\123\105\137\x49\116\x5f\107\x52\x41\103\x45" === $n_3["\103\117\x44\105"]) {
            goto Xkl;
        }
        if ($H6M["\43\x23\x72\145\x6d\141\x69\x6e\151\156\x67\x5f\144\x61\171\x73\43\x23"] < 60) {
            goto Alf;
        }
        goto TCb;
        nXi:
        $Mf0 = "\x59\157\x75\162\x20\160\154\x75\147\x69\x6e\x20\154\x69\143\145\156\163\x65\40\150\141\163\x20\x65\x78\160\151\x72\x65\x64\x20\x61\156\x64\40\x74\150\145\40\x70\x6c\x75\147\x69\156\x20\150\141\x73\x20\x73\164\157\x70\160\145\144\x20\x77\x6f\x72\153\151\x6e\x67\56\40\x50\154\145\141\163\145\40\x3c\141\x20\150\162\145\146\x3d\x22" . Mo_License_Config::RENEWAL_FAQ . "\x22\40\164\x61\x72\147\x65\x74\x3d\x22\x5f\x62\x6c\141\x6e\153\42\76\x72\145\x6e\x65\167\40\x79\157\165\x72\x20\x6c\x69\143\x65\x6e\163\145\74\57\141\76\40\151\155\155\145\144\x69\x61\164\x65\x6c\x79\56";
        goto TCb;
        Xkl:
        $Mf0 = "\131\157\165\40\141\x72\145\x20\x63\165\x72\162\145\156\x74\x6c\x79\40\157\x6e\40\x67\162\x61\143\145\40\160\x65\162\151\x6f\144\40\x66\157\162\40\162\x65\156\145\167\141\154\x2e\40" . esc_html($H6M["\x23\43\147\x72\141\x63\x65\137\x64\141\171\163\x5f\x6c\145\x66\x74\43\43"]) . "\x20\x64\x61\x79\x73\40\x6c\145\146\x74\x20\142\145\x66\157\x72\145\x20\x53\123\x4f\40\x69\x73\40\x64\x69\x73\x61\142\154\x65\x64\40\157\156\x20\x79\x6f\x75\x72\40\x73\x69\164\145\x2e";
        goto TCb;
        Alf:
        $Mf0 = "\131\157\x75\x72\40\160\154\165\x67\151\156\x20\x6c\x69\143\145\156\163\145\x20\151\x73\x20\x67\157\x69\x6e\x67\40\164\x6f\x20\x65\170\160\151\x72\x65\40\151\156\x20" . esc_html($H6M["\43\x23\162\145\155\x61\x69\156\151\x6e\147\x5f\x64\x61\x79\163\43\43"]) . "\40\144\141\171\x73";
        TCb:
        return $Mf0;
    }
    public static function show_expiry_notice($WcF)
    {
        $AKM = Mo_License_Dao::mo_get_option(Mo_License_Constants::EXPIRY_NOTICE_CLOSE_OPTION);
        if (!isset($WcF) || $WcF > 60) {
            goto uFe;
        }
        if ($WcF <= 10) {
            goto B2i;
        }
        if (!$AKM && $WcF <= 60) {
            goto h5c;
        }
        if ($AKM && $AKM > 30 && $WcF <= 30) {
            goto Ga0;
        }
        goto lmb;
        uFe:
        return false;
        goto lmb;
        B2i:
        return true;
        goto lmb;
        h5c:
        return true;
        goto lmb;
        Ga0:
        return true;
        lmb:
        return false;
    }
}
