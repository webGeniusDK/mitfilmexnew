<?php


namespace MoOauthClient;

class StorageHandler
{
    private $storage;
    public function __construct($QA = '')
    {
        $Di = empty($QA) || '' === $QA ? json_encode([]) : sanitize_text_field(wp_unslash($QA));
        $this->storage = json_decode($Di, true);
    }
    public function add_replace_entry($Rf, $Vs)
    {
        $this->storage[$Rf]["\126"] = $Vs;
        $this->storage[$Rf]["\110"] = md5($Vs);
    }
    public function get_value($Rf)
    {
        if (isset($this->storage[$Rf])) {
            goto M0;
        }
        return false;
        M0:
        $Vs = $this->storage[$Rf];
        if (!(!is_array($Vs) || !isset($Vs["\126"]) || !isset($Vs["\x48"]))) {
            goto dw;
        }
        return false;
        dw:
        if (!(md5($Vs["\126"]) !== $Vs["\x48"])) {
            goto k3;
        }
        return false;
        k3:
        return $Vs["\x56"];
    }
    public function remove_key($Rf)
    {
        if (!isset($this->storage[$Rf])) {
            goto ik;
        }
        unset($this->storage[$Rf]);
        ik:
    }
    public function stringify()
    {
        global $Qc;
        $I2 = $this->storage;
        $I2[\bin2hex("\165\x69\x64")]["\x56"] = bin2hex(MO_UID);
        $I2[\bin2hex("\x75\x69\144")]["\x48"] = md5($I2[\bin2hex("\165\x69\x64")]["\x56"]);
        return $Qc->base64url_encode(wp_json_encode($I2));
    }
    public function get_storage()
    {
        return $this->storage;
    }
}
