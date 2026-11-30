<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\money\payment\transaction;

class TransactionResultEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_TransactionResultEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransactionResultEntityFactory) {
            return;
        }
        self::$jci_TransactionResultEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionResultEntityFactory())->jinit_TransactionResultEntityFactory_0();
    }

    public function initFields_TransactionResultEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransactionResultEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransactionResultEntityFactory();
        return $this;
    }
    public function getTransactionResultEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionResultEntity())->jinit_TransactionResultEntity_0();
        } catch (\Throwable $jxN71282) {
            $jcN71282 = \JR::caught($jxN71282);
            if (($jcN71282 instanceof \java\lang\Exception)) {
                $e = $jcN71282;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71282;
            }
        }
    }
}

\org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionResultEntityFactory::jclinit();

