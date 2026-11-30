<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\money\payment;

class PaymentEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_PaymentEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PaymentEntityFactory) {
            return;
        }
        self::$jci_PaymentEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\user\commerce\money\payment\PaymentEntityFactory())->jinit_PaymentEntityFactory_0();
    }

    public function initFields_PaymentEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PaymentEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentEntityFactory();
        return $this;
    }
    public function getPaymentEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\user\commerce\money\payment\PaymentEntity())->jinit_PaymentEntity_0();
        } catch (\Throwable $jxN71265) {
            $jcN71265 = \JR::caught($jxN71265);
            if (($jcN71265 instanceof \java\lang\Exception)) {
                $e = $jcN71265;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71265;
            }
        }
    }
}

\org\allbinary\data\tables\user\commerce\money\payment\PaymentEntityFactory::jclinit();

