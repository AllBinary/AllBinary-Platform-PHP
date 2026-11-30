<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class AuthorizationType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_AuthorizationType = false;

    public static function jclinit() {
        if (self::$jci_AuthorizationType) {
            return;
        }
        self::$jci_AuthorizationType = true;
    }

    public function initFields_AuthorizationType() {
        return $this;
    }
    public function jinit_AuthorizationType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_AuthorizationType();
        $this->name = $name;
        return $this;
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\AuthorizationType::jclinit();

