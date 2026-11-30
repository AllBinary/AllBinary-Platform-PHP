<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class TransactionTypeFactory extends \java\lang\Object_ {
    public $SALE = null;
    public $CREDIT = null;
    public $AUTHORIZATION = null;
    public $DELAYEDCAPTURE = null;
    public $VOID = null;
    public $INQUIRY = null;
    public static $jci_TransactionTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransactionTypeFactory) {
            return;
        }
        self::$jci_TransactionTypeFactory = true;
        self::$instance = (new \org\allbinary\business\user\commerce\money\payment\types\TransactionTypeFactory())->jinit_TransactionTypeFactory_0();
    }

    public function initFields_TransactionTypeFactory() {
        $this->SALE = (new \org\allbinary\business\user\commerce\money\payment\types\TransactionType())->jinit_TransactionType_1('Sale');
        $this->CREDIT = (new \org\allbinary\business\user\commerce\money\payment\types\TransactionType())->jinit_TransactionType_1('Credit');
        $this->AUTHORIZATION = (new \org\allbinary\business\user\commerce\money\payment\types\TransactionType())->jinit_TransactionType_1('Authorization');
        $this->DELAYEDCAPTURE = (new \org\allbinary\business\user\commerce\money\payment\types\TransactionType())->jinit_TransactionType_1('Delayed Capture');
        $this->VOID = (new \org\allbinary\business\user\commerce\money\payment\types\TransactionType())->jinit_TransactionType_1('Void');
        $this->INQUIRY = (new \org\allbinary\business\user\commerce\money\payment\types\TransactionType())->jinit_TransactionType_1('Inquiry');
        return $this;
    }

    public function jinit_TransactionTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransactionTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\TransactionTypeFactory::jclinit();

