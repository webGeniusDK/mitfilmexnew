<?php


namespace MoOauthClient\LicenseLibrary\Classes;

use MoOauthClient\LicenseLibrary\Mo_License_Config;
if (defined("\x41\102\123\120\x41\x54\110")) {
    goto qRs;
}
exit;
qRs:
class Mo_License_Constants
{
    const VERSION = "\61\x2e\x30\x2e\66";
    const HOSTNAME = "\x68\x74\164\x70\x73\72\x2f\57\x6c\157\147\151\x6e\x2e\x78\145\x63\x75\162\x69\x66\171\x2e\x63\x6f\155";
    const EPOCH_DATE = "\112\141\156\165\x61\162\171\40\61\54\40\61\71\67\x30";
    const LAST_CHECK_TIME_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\x6e\x5f\x63\x68\145\x63\x6b\137\x74";
    const LICENSE_EXPIRY_DATE_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\145\x64";
    const EXPIRY_NOTICE_CLOSE_OPTION = Mo_License_Config::OPTION_PREFIX . "\x65\x78\x70\x5f\x6e\x6f\164\151\143\x65\x5f\143\154\157\163\x65";
    const LICENSE_EXPIRED_OPTION = Mo_License_Config::OPTION_PREFIX . "\x6c\x69\x63\145\x6e\163\x65\x5f\145\170\x70\151\162\x65\x64";
    const DASHBOARD_WIDGET_ID = Mo_License_Config::OPTION_PREFIX . "\154\x69\x63\x65\156\163\x65\x5f\x64\145\164\x61\151\x6c\163\137\167\151\144\x67\145\164";
    const DASHBOARD_WIDGET_REFRESH_ID = Mo_License_Config::OPTION_PREFIX . "\162\145\146\162\145\x73\150\x5f\145\x78\x70\x69\x72\x79";
    const ADMIN_NOTICE_DISMISS_ID = Mo_License_Config::OPTION_PREFIX . "\154\x69\143\x65\156\163\x65\137\141\144\155\x69\156\137\x6e\x6f\x74\151\143\x65\137\x64\x69\163\x6d\x69\x73\163";
    const ADMIN_ERROR_MESSAGE = "\x54\150\145\x20\154\x69\156\153\40\171\157\x75\40\x66\x6f\154\x6c\x6f\x77\145\x64\x20\150\x61\163\x20\x65\170\160\151\162\x65\x64\x2e\x20\x4f\162\40\x79\157\x75\162\x20\160\x6c\165\x67\151\x6e\40\x6c\x69\x63\145\x6e\163\x65\40\151\163\x20\x69\156\166\141\x6c\151\x64\x2e";
    const EXPIRY_IN_30_TO_60_DAYS = 60;
    const EXPIRY_IN_10_TO_30_DAYS = 30;
    const EXPIRY_IN_10_DAYS = 10;
    const GRACE_PERIOD_STARTED = 0;
    const GRACE_PERIOD_EXPIRED = "\x47\x52\101\x43\105\137\x45\130\x50\x49\122\105\x44";
    const ENVIRONMENT_SPECIFIC_HOOKS = array("\144\141\163\x68\142\157\141\162\144\137\x77\x69\x64\147\145\x74" => array("\x6e\145\x74\x77\157\162\x6b" => "\x77\x70\x5f\156\x65\164\167\x6f\162\153\137\x64\141\x73\x68\x62\x6f\x61\x72\x64\137\x73\x65\x74\x75\x70", "\x73\x74\x61\x6e\x64\141\x6c\x6f\156\145" => "\x77\160\137\144\x61\x73\x68\x62\157\141\162\144\x5f\x73\x65\x74\x75\160"), "\141\144\155\x69\x6e\x5f\156\157\164\x69\143\145" => array("\x6e\x65\164\167\157\162\x6b" => "\x6e\x65\164\x77\157\x72\153\x5f\141\144\155\x69\156\137\156\157\x74\x69\x63\145\x73", "\163\x74\141\156\144\141\154\x6f\x6e\x65" => "\141\144\155\151\x6e\x5f\156\x6f\x74\x69\143\145\x73"));
    public static function get_constants()
    {
        try {
            $gT8 = new \ReflectionClass(static::class);
            return $gT8->getConstants();
        } catch (\ReflectionException $mG) {
            return array();
        }
    }
}
