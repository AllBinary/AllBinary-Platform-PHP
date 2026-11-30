<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class TransactionType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_TransactionType = false;

    public static function jclinit() {
        if (self::$jci_TransactionType) {
            return;
        }
        self::$jci_TransactionType = true;
    }

    public function initFields_TransactionType() {
        return $this;
    }
    public function jinit_TransactionType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_TransactionType();
        $this->name = $name;
        return $this;
    }
    public function isEqual_1($transactionType) {
        if ((\JS::compareTo_1($this->toString_0(), $transactionType->toString_0()) == 0)) {
            return true;
        } else {
            return false;
        }
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\TransactionType::jclinit();

