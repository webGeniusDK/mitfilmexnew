<?php


namespace MoOauthClient\LicenseLibrary\Handlers;

use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use MoOauthClient\LicenseLibrary\Views\Mo_License_Notice_Views;
if (defined("\101\x42\x53\x50\101\x54\x48")) {
    goto K4y;
}
exit;
K4y:
class Mo_License_Actions_Handler
{
    private $license_expiry_date;
    public function __construct($VqP)
    {
        $this->license_expiry_date = $VqP;
    }
    public function run_license_cron()
    {
        if (Mo_License_Service::is_customer_license_verified()) {
            goto qEn;
        }
        return;
        qEn:
        $t7z = Mo_License_Dao::mo_get_option(Mo_License_Constants::LAST_CHECK_TIME_OPTION);
        if (!$t7z) {
            goto qRy;
        }
        $t7z = intval($t7z);
        if (!(time() - $t7z < 3600 * 24 * Mo_License_Config::LICENSE_CRON_INTERVAL)) {
            goto VTp;
        }
        return;
        VTp:
        qRy:
        $uD = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$uD) {
            goto t43;
        }
        Mo_License_Service::update_license_expiry($uD);
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LAST_CHECK_TIME_OPTION, time());
        t43:
    }
    public function dismiss_admin_license_notice()
    {
        if (!(current_user_can("\155\x61\x6e\x61\x67\x65\137\157\x70\x74\x69\x6f\156\163") && !empty($_POST["\157\160\164\151\157\156"]) && Mo_License_Constants::ADMIN_NOTICE_DISMISS_ID === $_POST["\157\x70\164\x69\x6f\x6e"] && check_admin_referer(Mo_License_Constants::ADMIN_NOTICE_DISMISS_ID))) {
            goto l0L;
        }
        $WcF = Mo_License_Service::get_expiry_remaining_days($this->license_expiry_date);
        Mo_License_Dao::mo_update_option(Mo_License_Constants::EXPIRY_NOTICE_CLOSE_OPTION, $WcF);
        l0L:
    }
    public function refresh_admin_widget_expiry()
    {
        if (!(current_user_can("\155\x61\x6e\141\x67\145\x5f\x6f\x70\x74\151\157\x6e\163") && !empty($_POST["\x6f\160\x74\x69\157\x6e"]) && Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID === $_POST["\157\160\164\x69\157\x6e"] && check_admin_referer(Mo_License_Constants::DASHBOARD_WIDGET_REFRESH_ID))) {
            goto SnR;
        }
        Mo_License_Service::refresh_license_expiry();
        SnR:
    }
}
