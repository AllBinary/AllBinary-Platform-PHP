<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\crypt;

class SuperCrypt extends \java\lang\Object_ {
    public static $jci_SuperCrypt = false;
    public static $KEYMAX = 0;

    public static function jclinit() {
        if (self::$jci_SuperCrypt) {
            return;
        }
        self::$jci_SuperCrypt = true;
    }

    public function initFields_SuperCrypt() {
        return $this;
    }
    public function jinit_SuperCrypt_1($key) {
        $this->jinit_Object_0();
        $this->initFields_SuperCrypt();
        return $this;
    }
    public function encrypt_1($value) {
        return null;
    }
    public function decrypt_1($value) {
        return null;
    }
}

\org\allbinary\logic\control\crypt\SuperCrypt::jclinit();

