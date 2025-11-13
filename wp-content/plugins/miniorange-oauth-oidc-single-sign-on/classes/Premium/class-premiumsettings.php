<?php


namespace MoOauthClient\Premium;

use MoOauthClient\Standard\StandardSettings;
use MoOauthClient\Premium\AppSettings;
use MoOauthClient\Premium\SignInSettingsSettings;
class PremiumSettings
{
    private $standard_settings;
    public function __construct()
    {
        $this->standard_settings = new StandardSettings();
        add_action("\x61\x64\x6d\151\156\137\151\156\151\x74", array($this, "\155\x6f\x5f\157\141\x75\164\150\x5f\x63\x6c\151\145\156\164\137\x70\162\145\x6d\x69\165\x6d\x5f\x73\145\x74\x74\151\156\x67\x73"));
    }
    public function mo_oauth_client_premium_settings()
    {
        $e8 = new SignInSettingsSettings();
        $UH = new AppSettings();
        $UH->save_app_settings();
        $UH->save_advanced_grant_settings();
        $e8->mo_oauth_save_settings();
        if (!is_multisite()) {
            goto HSy;
        }
        $mt = new MultisiteSettings();
        $mt->save_multisite_settings();
        HSy:
    }
}
