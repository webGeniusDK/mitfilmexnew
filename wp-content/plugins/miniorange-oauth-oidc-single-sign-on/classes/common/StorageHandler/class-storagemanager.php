<?php


namespace MoOauthClient;

use MoOauthClient\StorageHandler;
class StorageManager
{
    private $storage_handler;
    const PRETTY = "\160\162\145\164\164\171";
    const JSON = "\152\163\x6f\156";
    const RAW = "\x72\x61\x77";
    public function __construct($QA = '')
    {
        $this->storage_handler = new StorageHandler(empty($QA) ? $QA : base64_decode($QA));
    }
    private function decrypt($Th)
    {
        return empty($Th) || '' === $Th ? $Th : strtolower(hex2bin($Th));
    }
    private function encrypt($Th)
    {
        return empty($Th) || '' === $Th ? $Th : strtoupper(bin2hex($Th));
    }
    public function get_state()
    {
        return $this->storage_handler->stringify();
    }
    public function add_replace_entry($Rf, $Vs)
    {
        if ($Vs) {
            goto Yd;
        }
        return;
        Yd:
        $Vs = is_string($Vs) ? $Vs : wp_json_encode($Vs);
        $this->storage_handler->add_replace_entry(bin2hex($Rf), bin2hex($Vs));
    }
    public function get_value($Rf)
    {
        $Vs = $this->storage_handler->get_value(bin2hex($Rf));
        if ($Vs) {
            goto Ok;
        }
        return false;
        Ok:
        $qL = json_decode(hex2bin($Vs), true);
        return json_last_error() === JSON_ERROR_NONE ? $qL : hex2bin($Vs);
    }
    public function remove_key($Rf)
    {
        $Vs = $this->storage_handler->remove_key(bin2hex($Rf));
    }
    public function validate()
    {
        return $this->storage_handler->validate();
    }
    public function dump_all_storage($Li = self::RAW)
    {
        $I2 = $this->storage_handler->get_storage();
        $Un = [];
        foreach ($I2 as $Rf => $Vs) {
            $nM = \hex2bin($Rf);
            if ($nM) {
                goto eW;
            }
            goto gg;
            eW:
            $Un[$nM] = $this->get_value($nM);
            gg:
        }
        t1:
        switch ($Li) {
            case self::PRETTY:
                echo "\x3c\x70\x72\x65\x3e";
                print_r($Un);
                echo "\74\57\160\x72\x65\76";
                goto Jk;
            case self::JSON:
                echo \json_encode($Un);
                goto Jk;
            default:
            case self::RAW:
                print_r($Un);
                goto Jk;
        }
        Dd:
        Jk:
    }
}
