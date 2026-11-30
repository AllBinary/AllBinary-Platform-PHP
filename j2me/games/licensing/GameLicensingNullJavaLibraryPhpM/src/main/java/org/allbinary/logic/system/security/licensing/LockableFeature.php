<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class LockableFeature extends \java\lang\Object_ {
    public $name = null;
    public static $jci_LockableFeature = false;

    public static function jclinit() {
        if (self::$jci_LockableFeature) {
            return;
        }
        self::$jci_LockableFeature = true;
    }

    public function initFields_LockableFeature() {
        return $this;
    }
    public function jinit_LockableFeature_1($name) {
        $this->jinit_Object_0();
        $this->initFields_LockableFeature();
        $this->name = $name;
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\logic\system\security\licensing\LockableFeature::jclinit();

