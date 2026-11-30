<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class TenderType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_TenderType = false;

    public static function jclinit() {
        if (self::$jci_TenderType) {
            return;
        }
        self::$jci_TenderType = true;
    }

    public function initFields_TenderType() {
        return $this;
    }
    public function jinit_TenderType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_TenderType();
        $this->name = $name;
        return $this;
    }
    public function isEqual_1($tenderType) {
        if ((\JS::compareTo_1($this->toString_0(), $tenderType->toString_0()) == 0)) {
            return true;
        } else {
            return false;
        }
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\TenderType::jclinit();

