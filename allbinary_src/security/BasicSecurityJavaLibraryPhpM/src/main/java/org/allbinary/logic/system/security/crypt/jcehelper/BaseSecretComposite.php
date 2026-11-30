<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\crypt\jcehelper;

class BaseSecretComposite extends \java\lang\Object_ {
    public static $jci_BaseSecretComposite = false;
    public static $NULL_SECRET_COMPOSITE = null;

    public static function jclinit() {
        if (self::$jci_BaseSecretComposite) {
            return;
        }
        self::$jci_BaseSecretComposite = true;
        self::$NULL_SECRET_COMPOSITE = (new \org\allbinary\logic\system\security\crypt\jcehelper\BaseSecretComposite())->jinit_BaseSecretComposite_0();
    }

    public function initFields_BaseSecretComposite() {
        return $this;
    }

    public function jinit_BaseSecretComposite_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseSecretComposite();
        return $this;
    }
    public function encrypt_1($array) {
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY;
    }
    public function decrypt_1($array) {
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY;
    }
}

\org\allbinary\logic\system\security\crypt\jcehelper\BaseSecretComposite::jclinit();

