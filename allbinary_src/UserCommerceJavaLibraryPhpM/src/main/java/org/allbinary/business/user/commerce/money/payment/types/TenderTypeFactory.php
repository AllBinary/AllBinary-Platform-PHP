<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class TenderTypeFactory extends \java\lang\Object_ {
    public $CREDITCARD = null;
    public $CHECK = null;
    public $ACH = null;
    public static $jci_TenderTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TenderTypeFactory) {
            return;
        }
        self::$jci_TenderTypeFactory = true;
        self::$instance = (new \org\allbinary\business\user\commerce\money\payment\types\TenderTypeFactory())->jinit_TenderTypeFactory_0();
    }

    public function initFields_TenderTypeFactory() {
        $this->CREDITCARD = (new \org\allbinary\business\user\commerce\money\payment\types\TenderType())->jinit_TenderType_1('Credit Card');
        $this->CHECK = (new \org\allbinary\business\user\commerce\money\payment\types\TenderType())->jinit_TenderType_1('Check');
        $this->ACH = (new \org\allbinary\business\user\commerce\money\payment\types\TenderType())->jinit_TenderType_1('Ach');
        return $this;
    }

    public function jinit_TenderTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TenderTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\TenderTypeFactory::jclinit();

