<?php


namespace MoOauthClient\LicenseLibrary;

define("\115\117\x5f\x4f\101\x55\124\x48\x5f\x4c\x49\x43\105\x4e\x53\x45\137\114\111\x42\122\101\122\x59\x5f\x50\101\124\x48", plugin_dir_url(__FILE__));
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Grace_Expired_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Invalid_Expiry_Date_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_Customer_Email_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_License_Key_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_Or_Invalid_Customer_Key_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Unknown_Error_Exception;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Actions_Utility;
use MoOauthClient\LicenseLibrary\Utils\Mo_License_Service_Utility;
if (defined("\101\102\123\x50\101\x54\x48")) {
    goto gpD;
}
exit;
gpD:
class Mo_License_Service
{
    public static function is_license_expired()
    {
        try {
            Mo_License_Service_Utility::check_customer_login_and_license();
            $Aod = Mo_License_Service_Utility::is_license_grace_expired();
        } catch (Mo_License_Grace_Expired_Exception $mG) {
            return Mo_License_Service_Utility::return_true_with_code($mG::MESSAGE);
        } catch (Mo_License_Invalid_Expiry_Date_Exception $mG) {
            return Mo_License_Service_Utility::return_true_with_code($mG::MESSAGE);
        } catch (Mo_License_Missing_License_Key_Exception $mG) {
            return Mo_License_Service_Utility::return_true_with_code($mG::MESSAGE);
        } catch (Mo_License_Missing_Customer_Email_Exception $mG) {
            return Mo_License_Service_Utility::return_true_with_code($mG::MESSAGE);
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $mG) {
            return Mo_License_Service_Utility::return_true_with_code($mG::MESSAGE);
        } catch (Mo_License_Unknown_Error_Exception $mG) {
            return Mo_License_Service_Utility::return_true_with_code($mG::MESSAGE);
        }
        return Mo_License_Service_Utility::return_false_with_code($Aod["\103\117\x44\x45"]);
    }
    public static function is_customer_license_verified()
    {
        try {
            Mo_License_Service_Utility::check_customer_login_and_license();
        } catch (Mo_License_Missing_Customer_Email_Exception $mG) {
            return false;
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $mG) {
            return false;
        } catch (Mo_License_Missing_License_Key_Exception $mG) {
            return false;
        }
        return true;
    }
    public static function is_customer_logged_into_plugin()
    {
        try {
            Mo_License_Service_Utility::check_customer_login();
        } catch (Mo_License_Missing_Customer_Email_Exception $mG) {
            return false;
        } catch (Mo_License_Missing_Or_Invalid_Customer_Key_Exception $mG) {
            return false;
        }
        return true;
    }
    public static function get_html_disabled_status($XT8 = true)
    {
        if ($XT8) {
            goto XDR;
        }
        $Rno = self::is_customer_license_verified();
        goto efu;
        XDR:
        $n_3 = self::is_license_expired();
        $Rno = !$n_3["\123\x54\x41\124\x55\123"];
        efu:
        if (!(false === $Rno)) {
            goto Xu7;
        }
        return "\x64\x69\163\141\142\x6c\x65\144";
        Xu7:
        return '';
    }
    public static function refresh_license_expiry()
    {
        $uD = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if (!$uD) {
            goto Su8;
        }
        self::update_license_expiry($uD);
        return $uD;
        Su8:
        return false;
    }
    public static function mo_check_admin_referer($GX8 = -1, $hzu = "\x5f\x77\160\x6e\x6f\x6e\x63\145", $XT8 = true)
    {
        $svK = check_admin_referer($GX8, $hzu);
        $n_3 = false;
        if ($XT8) {
            goto OiV;
        }
        $Rno = self::is_customer_license_verified();
        goto Ies;
        OiV:
        $n_3 = self::is_license_expired();
        $Rno = !$n_3["\x53\124\101\124\x55\123"];
        Ies:
        if (!(!$Rno || !$svK)) {
            goto zLg;
        }
        wp_die(esc_html(Mo_License_Constants::ADMIN_ERROR_MESSAGE));
        zLg:
        return true;
    }
    public static function mo_check_ajax_referer($NAm = -1, $hzu = false, $Bk = true, $XT8 = true)
    {
        if ($XT8) {
            goto XNK;
        }
        $Rno = self::is_customer_license_verified();
        goto RFt;
        XNK:
        $n_3 = self::is_license_expired();
        $Rno = !$n_3["\x53\124\x41\x54\125\123"];
        RFt:
        $q2e = check_ajax_referer($NAm, $hzu, $Bk);
        if (!(!$Rno || !$q2e)) {
            goto mCU;
        }
        wp_send_json_error(array("\x6d\145\x73\163\141\147\145" => "\x49\156\x76\141\154\x69\x64\x20\x4c\151\x63\x65\x6e\163\x65\x20\x4b\145\171\56"), 403);
        exit;
        mCU:
        wp_send_json_success(array("\x6d\x65\x73\163\141\x67\145" => "\x52\145\x66\145\162\145\x72\x20\166\145\162\151\146\x69\145\144\x20\x73\165\143\143\145\x73\163\x66\165\x6c\154\171\56"), 200);
    }
    public static function get_expiry_remaining_days($uD)
    {
        $pEV = strtotime($uD);
        $e69 = strtotime(gmdate("\x59\55\x6d\x2d\144"));
        $mg2 = $pEV - $e69;
        $WcF = floor($mg2 / (60 * 60 * 24));
        return $WcF;
    }
    public static function get_grace_days_left($uD)
    {
        $WcF = self::get_expiry_remaining_days($uD);
        if (!($WcF > 0)) {
            goto oEf;
        }
        return false;
        oEf:
        return Mo_License_Config::GRACE_PERIOD_DAYS + $WcF;
    }
    public static function get_disable_date($uD)
    {
        return gmdate("\x4d\40\x64\x2c\40\131", strtotime($uD . "\x2b" . Mo_License_Config::GRACE_PERIOD_DAYS . "\x20\144\141\171\x73"));
    }
    public static function get_expiry_date()
    {
        $VqP = Mo_License_Service_Utility::mo_decrypt_data(Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION));
        if ($VqP) {
            goto Jj1;
        }
        $VqP = Mo_License_Actions_Utility::fetch_license_expiry_date();
        if ($VqP) {
            goto DMf;
        }
        $VqP = Mo_License_Constants::EPOCH_DATE;
        DMf:
        self::update_license_expiry($VqP);
        Jj1:
        return $VqP;
    }
    public static function get_formatted_license_expiry_date($Xuq)
    {
        try {
            $GXu = new \DateTime($Xuq);
            $hJr = $GXu->getTimestamp();
            $Xuq = gmdate("\106\40\x6a\54\40\131", $hJr);
            return $Xuq;
        } catch (\Exception $mG) {
            return $Xuq;
        }
    }
    public static function is_customer_license_valid($MYD = false, $XT8 = true)
    {
        if ($XT8) {
            goto d0K;
        }
        $Rno = self::is_customer_license_verified();
        goto JbN;
        d0K:
        $n_3 = self::is_license_expired();
        $Rno = !$n_3["\123\x54\x41\x54\125\123"];
        JbN:
        if (!(true === $Rno)) {
            goto USj;
        }
        return $MYD ? '' : true;
        USj:
        return $MYD ? "\144\x69\x73\141\142\x6c\145\144" : false;
    }
    public static function update_license_expiry($uD)
    {
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION, Mo_License_Service_Utility::mo_encrypt_data(self::get_formatted_license_expiry_date($uD)));
        $jkM = self::is_license_expired();
        if (true === $jkM["\x53\x54\x41\124\125\x53"]) {
            goto pBZ;
        }
        if (!Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRED_OPTION)) {
            goto RxX;
        }
        self::reset_license_values();
        RxX:
        goto TiZ;
        pBZ:
        Mo_License_Dao::mo_update_option(Mo_License_Constants::LICENSE_EXPIRED_OPTION, true);
        TiZ:
    }
    public static function reset_license_values()
    {
        $Xfh = Mo_License_Constants::get_constants();
        foreach ($Xfh as $Rf => $Vs) {
            if (!(strpos($Rf, "\117\x50\124\111\x4f\x4e") !== false)) {
                goto GVM;
            }
            Mo_License_Dao::mo_delete_option($Vs);
            GVM:
            ZDa:
        }
        lIA:
    }
}
