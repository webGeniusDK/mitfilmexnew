<?php


namespace MoOauthClient;

interface OauthHandlerInterface
{
    public function get_token($Bc, $Kl, $th, $ui);
    public function get_access_token($Bc, $Kl, $th, $ui);
    public function get_id_token($Bc, $Kl, $th, $ui);
    public function get_resource_owner_from_id_token($GI);
    public function get_resource_owner($e7, $HS);
    public function get_response($QU);
}
