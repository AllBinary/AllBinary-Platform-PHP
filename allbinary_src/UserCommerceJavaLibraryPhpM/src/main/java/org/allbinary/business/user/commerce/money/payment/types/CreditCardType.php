<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class CreditCardType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_CreditCardType = false;
    public static $MAXLEN = 19;

    public static function jclinit() {
        if (self::$jci_CreditCardType) {
            return;
        }
        self::$jci_CreditCardType = true;
    }

    public function initFields_CreditCardType() {
        return $this;
    }
    public function jinit_CreditCardType_1($cardType) {
        $this->jinit_Object_0();
        $this->initFields_CreditCardType();
        $this->name = $cardType;
        return $this;
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\CreditCardType::jclinit();

