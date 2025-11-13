<?php


include __DIR__ . "\57\115\x6f\117\x41\165\x74\150\103\x6c\151\x65\x6e\x74\x42\141\x73\151\143\105\156\165\x6d\x2e\x70\150\160";
class MoOauthClientVersionTypes extends MoOAuthClientBasicEnum
{
    const VERSION_PREMIUM = "\62\70\x2e\65\x2e\67";
    const MO_PREMIUM_VERSION = "\x6d\x6f\x5f\x70\x72\x65\155\151\x75\155\x5f\x76\145\x72\163\x69\157\x6e";
    const PLAN_PREMIUM = "\167\x70\137\x6f\141\x75\x74\x68\x5f\x63\154\151\145\156\164\137\x70\x72\145\155\x69\x75\x6d\137\x70\x6c\141\x6e";
    const LICENSE_TYPE_PREMIUM = "\x57\x50\137\x4f\101\x55\x54\110\x5f\x43\x4c\x49\105\x4e\x54\x5f\x50\x4c\x55\107\111\x4e";
    const PLUGIN_TYPE_SINGLE_SITE = "\x57\120\x5f\x53\x53";
}
class mo_oauth_client_options_plugin_constants extends MoOAuthClientBasicEnum
{
    const CMS_Name = "\127\x50";
    const Application_Name = "\127\x50\x20\155\x69\156\151\x4f\x72\x61\x6e\x67\x65\40\117\x41\x75\164\x68\x20\123\x53\x4f\40\x50\154\x75\x67\151\x6e";
    const Application_type = "\x4f\101\125\124\x48";
    const HOSTNAME = "\x68\x74\164\x70\163\x3a\57\57\154\x6f\x67\x69\x6e\x2e\x78\x65\x63\165\162\x69\x66\x79\56\x63\x6f\155";
    const LICENSE_TYPE = MoOauthClientVersionTypes::LICENSE_TYPE_PREMIUM;
    const LICENSE_PLAN_NAME = MoOauthClientVersionTypes::PLAN_PREMIUM;
    const Version = MoOauthClientVersionTypes::VERSION_PREMIUM;
}
class Mo_OAuth_Client_Files extends MoOAuthClientBasicEnum
{
    const LICENSE_AUTOLOADER = MO_OAUTH_CLIENT_PLUGIN_DIR . "\151\x6e\143\x6c\x75\x64\145\163\57\x6c\x69\142\x2f\x6c\x69\x63\x65\x6e\163\145\57\141\x75\164\157\x6c\x6f\x61\x64\x65\162\x2e\x70\150\x70";
    const MO_OPTIONS_ENUM = MO_OAUTH_CLIENT_PLUGIN_DIR . "\151\156\x63\x6c\x75\x64\145\163\x2f\x6c\x69\142\x2f\x6d\x6f\x2d\157\x70\x74\x69\157\x6e\163\55\x65\x6e\x75\155\56\160\150\x70";
    const CLASS_CUSTOMER = MO_OAUTH_CLIENT_PLUGIN_DIR . "\x63\154\141\163\x73\x65\163\57\143\157\x6d\155\x6f\x6e\x2f\x41\x63\x63\x6f\x75\x6e\164\x73\x2f\143\154\x61\163\163\x2d\x63\x75\163\164\157\x6d\145\162\56\160\x68\x70";
    const CLASS_ACCOUNTS = MO_OAUTH_CLIENT_PLUGIN_DIR . "\x63\x6c\x61\163\x73\145\x73\57\x63\x6f\155\155\x6f\156\x2f\x41\x63\143\157\x75\156\x74\x73\x2f\x63\x6c\141\x73\163\55\x61\x63\x63\x6f\165\156\164\163\56\x70\x68\x70";
    const CLASS_BASESTRUCTURE = MO_OAUTH_CLIENT_PLUGIN_DIR . "\143\154\141\163\x73\145\x73\x2f\143\157\155\x6d\x6f\156\57\x42\x61\163\145\x2f\x63\154\x61\163\x73\x2d\x62\x61\x73\x65\x73\x74\162\165\x63\164\x75\x72\145\x2e\160\150\x70";
    const VT_CONSTS = MO_OAUTH_CLIENT_PLUGIN_DIR . "\143\154\x61\163\163\145\x73\x2f\x46\x72\145\145\57\x56\151\x73\x75\x61\x6c\x54\157\165\x72\57\x76\164\x2d\x63\157\156\163\164\x73\x2e\x70\150\160";
    const CLASS_LOADER = MO_OAUTH_CLIENT_PLUGIN_DIR . "\x63\x6c\141\163\163\145\x73\x2f\x63\157\x6d\155\x6f\x6e\57\x42\141\x73\145\57\x63\154\141\x73\x73\x2d\154\157\x61\144\145\162\x2e\x70\150\x70";
}
