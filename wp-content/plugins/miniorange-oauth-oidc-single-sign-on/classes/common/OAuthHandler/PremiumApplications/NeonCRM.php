<?php


namespace MoOauthClient\OAuthHandler\PremiumApplications;

use MoOauthClient\MO_Oauth_Debug;
class NeonCRM
{
    private $resourceownerdetailsurl;
    private $neon_org_id;
    private $neon_api_key;
    public function __construct($e7, $Lh, $zX)
    {
        $this->resourceownerdetailsurl = $e7;
        $this->neon_org_id = $Lh;
        $this->neon_api_key = $zX;
    }
    public function append_session_id_to_userinfo_url()
    {
        $A7 = "\x68\x74\x74\x70\x73\72\57\57\x61\160\151\x2e\156\x65\157\156\x63\162\x6d\x2e\x63\157\155\x2f\x6e\145\x6f\156\167\x73\57\163\145\162\x76\151\143\145\163\x2f\141\160\x69\x2f\x63\x6f\155\x6d\157\156\x2f\x6c\x6f\147\151\156\77\x6c\157\147\151\x6e\56\141\x70\x69\x4b\x65\x79\x3d" . $this->neon_api_key . "\x26\154\x6f\147\151\x6e\x2e\157\162\x67\x69\x64\x3d" . $this->neon_org_id;
        $om = wp_remote_get($A7, array());
        $TR = $om["\142\157\144\171"];
        if (is_array(json_decode($TR, true))) {
            goto AW;
        }
        $QR->handle_error("\x49\x6e\166\x61\x6c\151\x64\40\x72\145\163\x70\x6f\156\163\145\40\x72\x65\x63\145\151\x76\145\x64\40\72\x20" . $TR);
        echo "\74\x73\164\x72\157\x6e\147\x3e\122\145\x73\160\157\x6e\x73\145\x20\x3a\x3c\57\x73\x74\162\x6f\156\147\x3e\74\142\162\x3e";
        print_r($TR);
        echo "\x3c\142\162\76\74\142\162\76";
        MO_Oauth_Debug::mo_oauth_log("\111\156\166\x61\x6c\151\144\40\162\x65\x73\x70\157\156\163\145\40\162\145\x63\145\151\x76\x65\x64");
        exit("\111\156\x76\x61\x6c\x69\144\x20\162\145\x73\160\157\156\163\x65\40\162\x65\143\145\x69\166\145\x64\56");
        AW:
        $vD = json_decode($TR);
        $oq = $vD->loginResponse;
        if (!("\123\125\103\x43\105\x53\x53" !== $oq->operationResult)) {
            goto IR;
        }
        wp_die("\125\163\x65\162\40\x53\x65\163\x73\151\x6f\x6e\x20\x64\157\x65\163\40\x6e\157\164\x20\145\x78\151\163\x74\x2e");
        IR:
        $AJ = $oq->userSessionId;
        $this->resourceownerdetailsurl .= "\x26\x75\x73\x65\x72\x53\145\163\163\x69\x6f\156\111\144\x3d" . $AJ;
        return $this->resourceownerdetailsurl;
    }
}
