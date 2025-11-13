<?php


namespace MoOauthClient\LicenseLibrary\Utils;

use MoOauthClient\LicenseLibrary\Classes\Mo_AESEncryption;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Dao;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Grace_Expired_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Invalid_Expiry_Date_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_Customer_Email_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_License_Key_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Missing_Or_Invalid_Customer_Key_Exception;
use MoOauthClient\LicenseLibrary\Exceptions\Mo_License_Unknown_Error_Exception;
use MoOauthClient\LicenseLibrary\Classes\Mo_License_Constants;
use MoOauthClient\LicenseLibrary\Mo_License_Config;
use MoOauthClient\LicenseLibrary\Mo_License_Service;
if (defined("\x41\102\x53\120\101\124\x48")) {
    goto fcd;
}
exit;
fcd:
class Mo_License_Service_Utility
{
    public static function check_customer_login()
    {
        $Rd = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_EMAIL_OPTION);
        $S9 = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_KEY_OPTION);
        if (!$Rd) {
            goto fRC;
        }
        if (!$S9 || !is_numeric(trim($S9))) {
            goto hyx;
        }
        goto LUV;
        fRC:
        throw new Mo_License_Missing_Customer_Email_Exception();
        goto LUV;
        hyx:
        throw new Mo_License_Missing_Or_Invalid_Customer_Key_Exception();
        LUV:
    }
    public static function check_customer_login_and_license()
    {
        self::check_customer_login();
        $nuX = Mo_License_Dao::mo_get_option(Mo_License_Config::LICENSE_KEY_OPTION);
        if ($nuX) {
            goto IR2;
        }
        throw new Mo_License_Missing_License_Key_Exception();
        IR2:
    }
    public static function is_license_grace_expired()
    {
        $uD = self::mo_decrypt_data(Mo_License_Dao::mo_get_option(Mo_License_Constants::LICENSE_EXPIRY_DATE_OPTION));
        if ($uD) {
            goto LP1;
        }
        throw new Mo_License_Invalid_Expiry_Date_Exception();
        LP1:
        try {
            $EyQ = gmdate("\x59\x2d\x6d\x2d\144", strtotime($uD));
            $Fi4 = strtotime("\x2b" . Mo_License_Config::GRACE_PERIOD_DAYS . "\x20\144\141\171\163", strtotime($uD));
            $yEn = gmdate("\131\55\155\55\x64", $Fi4);
            $hnc = new \DateTime();
            $hnc = $hnc->format("\131\x2d\155\55\144");
        } catch (\Exception $mG) {
            throw new Mo_License_Unknown_Error_Exception();
        }
        if ($hnc > $yEn) {
            goto v8U;
        }
        if ($hnc > $EyQ) {
            goto DR_;
        }
        goto yF0;
        v8U:
        throw new Mo_License_Grace_Expired_Exception();
        goto yF0;
        DR_:
        return self::return_false_with_code("\x4c\x49\x43\105\x4e\123\105\x5f\x49\116\137\x47\x52\101\103\105");
        yF0:
        return self::return_false_with_code("\x4c\111\103\105\116\x53\105\137\126\x41\x4c\x49\x44");
    }
    public static function return_true_with_code($YR)
    {
        return array("\123\124\x41\x54\125\123" => true, "\x43\x4f\104\105" => $YR);
    }
    public static function return_false_with_code($YR)
    {
        return array("\123\x54\x41\x54\x55\123" => false, "\x43\x4f\x44\105" => $YR);
    }
    public static function mo_decrypt_data($iB)
    {
        $Rf = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_TOKEN_OPTION);
        $osE = Mo_AESEncryption::decrypt_data($iB, $Rf);
        return $osE;
    }
    public static function mo_encrypt_data($iB)
    {
        $Rf = Mo_License_Dao::mo_get_option(Mo_License_Config::CUSTOMER_TOKEN_OPTION);
        $PAV = Mo_AESEncryption::encrypt_data($iB, $Rf);
        return $PAV;
    }
}
