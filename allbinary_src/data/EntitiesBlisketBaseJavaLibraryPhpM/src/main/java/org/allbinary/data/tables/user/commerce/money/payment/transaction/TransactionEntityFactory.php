<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\money\payment\transaction;

class TransactionEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_TransactionEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransactionEntityFactory) {
            return;
        }
        self::$jci_TransactionEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionEntityFactory())->jinit_TransactionEntityFactory_0();
    }

    public function initFields_TransactionEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransactionEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransactionEntityFactory();
        return $this;
    }
    public function getTransactionEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionEntity())->jinit_TransactionEntity_0();
        } catch (\Throwable $jxN71124) {
            $jcN71124 = \JR::caught($jxN71124);
            if (($jcN71124 instanceof \java\lang\Exception)) {
                $e = $jcN71124;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71124;
            }
        }
    }
}

\org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionEntityFactory::jclinit();

