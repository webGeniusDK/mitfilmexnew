<?php


namespace MoOauthClient\Premium;

use MoOauthClient\Config;
use MoOauthClient\Standard\SignInSettingsSettings as StandardSignInSettingsSettings;
class SignInSettingsSettings extends StandardSignInSettingsSettings
{
    public function change_current_config($post, $vV)
    {
        global $Qc;
        $vV = parent::change_current_config($post, $vV);
        $vV->add_config("\162\145\x73\x74\x72\x69\x63\164\x65\x64\137\144\x6f\x6d\x61\x69\156\x73", isset($post["\x72\145\163\164\162\151\143\164\145\x64\137\x64\x6f\155\x61\x69\x6e\x73"]) ? sanitize_text_field(wp_unslash($post["\162\145\x73\x74\x72\151\143\164\x65\144\x5f\x64\157\x6d\x61\x69\x6e\x73"])) : '');
        $vV->add_config("\x72\x65\163\x74\162\151\143\164\137\164\157\137\x6c\157\147\147\145\x64\x5f\151\156\137\165\163\x65\x72\x73", isset($post["\x72\145\163\164\x72\x69\x63\x74\137\x74\157\137\x6c\x6f\147\x67\x65\144\137\x69\x6e\x5f\x75\163\x65\x72\x73"]) ? sanitize_text_field(wp_unslash($post["\162\x65\x73\164\162\x69\x63\164\x5f\x74\157\137\154\x6f\147\x67\145\144\137\151\x6e\137\165\x73\145\162\x73"])) : '');
        $vV->add_config("\151\156\166\x65\x72\163\145\x5f\x72\x65\x73\x74\162\151\143\x74\137\164\x6f\x5f\x6c\x6f\147\147\145\x64\137\x69\x6e\137\165\x73\145\162\163", isset($post["\x69\156\x76\x65\x72\x73\x65\x5f\162\x65\163\164\x72\x69\x63\164\x5f\x74\157\x5f\154\157\x67\147\145\x64\137\151\156\x5f\165\x73\145\162\x73"]) ? sanitize_text_field(wp_unslash($post["\151\156\166\145\162\x73\145\x5f\162\145\x73\164\162\x69\143\x74\137\x74\x6f\137\154\x6f\x67\147\145\144\x5f\x69\x6e\x5f\x75\x73\x65\162\x73"])) : '');
        $vV->add_config("\x72\145\163\x74\x72\151\143\164\x5f\x73\157\x6d\145\x5f\x61\x70\151\x73", isset($post["\162\x65\x73\164\162\151\x63\x74\x5f\x73\x6f\x6d\145\137\141\160\x69\x73"]) ? sanitize_text_field(wp_unslash($post["\162\x65\163\x74\162\151\x63\164\x5f\x73\x6f\x6d\x65\137\x61\160\x69\163"])) : '');
        $vV->add_config("\x66\157\x72\143\145\144\x5f\x6d\145\163\163\x61\147\145", isset($post["\146\157\162\x63\x65\144\x5f\155\x65\163\163\x61\147\x65"]) ? sanitize_text_field(wp_unslash($post["\x66\x6f\162\143\145\144\137\155\145\x73\x73\141\147\x65"])) : '');
        $vV->add_config("\x68\x69\144\145\137\x61\x64\155\x69\156\137\x62\x61\x72", isset($post["\x68\x69\x64\x65\137\x61\x64\155\x69\x6e\137\142\141\162"]) ? sanitize_text_field(wp_unslash($post["\150\151\144\145\x5f\141\144\x6d\151\156\x5f\142\141\x72"])) : '');
        $vV->add_config("\x6b\x65\x65\x70\137\145\x78\151\x73\x74\x69\x6e\x67\137\165\163\145\162\x73", isset($post["\x6b\145\145\160\x5f\145\170\151\x73\x74\151\156\x67\x5f\x75\163\145\x72\x73"]) ? sanitize_text_field(wp_unslash($post["\x6b\145\145\x70\x5f\145\x78\x69\163\164\151\156\147\x5f\x75\x73\145\162\163"])) : '');
        $vV->add_config("\x6b\x65\x65\x70\x5f\x65\x78\x69\163\164\151\156\x67\x5f\x65\155\141\151\x6c\x5f\x61\164\x74\162", isset($post["\x6b\x65\145\x70\137\x65\170\x69\163\164\151\156\x67\137\145\155\141\151\x6c\x5f\x61\164\x74\162"]) ? sanitize_text_field(wp_unslash($post["\x6b\145\145\x70\137\145\x78\151\x73\x74\151\x6e\x67\137\x65\x6d\x61\x69\x6c\137\x61\x74\164\162"])) : '');
        $vV->add_config("\141\154\154\x6f\x77\x5f\x72\145\x73\x74\162\x69\x63\x74\x65\x64\137\x64\x6f\x6d\x61\151\156\x73", isset($post["\x61\x6c\154\x6f\167\x5f\x72\x65\x73\x74\162\151\x63\164\x65\x64\x5f\144\x6f\x6d\x61\151\156\x73"]) ? sanitize_text_field(wp_unslash($post["\141\x6c\154\x6f\x77\137\x72\145\x73\x74\162\x69\x63\x74\x65\x64\137\144\x6f\155\x61\151\156\x73"])) : '');
        $vV->add_config("\x61\x75\164\x6f\x5f\x72\x65\x64\151\x72\145\x63\x74\x5f\x65\170\x63\154\x75\x64\x65\137\x75\x72\154\x73", isset($post["\x61\165\x74\157\x5f\162\145\x64\x69\162\x65\x63\x74\137\145\170\x63\x6c\165\144\x65\137\165\x72\154\x73"]) ? stripslashes(wp_unslash($post["\141\x75\164\x6f\x5f\162\x65\x64\151\162\145\x63\164\x5f\x65\x78\143\154\x75\x64\x65\137\165\162\154\x73"])) : '');
        return $vV;
    }
}
