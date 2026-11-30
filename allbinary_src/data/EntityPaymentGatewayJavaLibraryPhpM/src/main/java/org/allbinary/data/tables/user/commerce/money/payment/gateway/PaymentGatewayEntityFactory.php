<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\money\payment\gateway;

class PaymentGatewayEntityFactory extends \java\lang\Object_ {
    public static $jci_PaymentGatewayEntityFactory = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayEntityFactory) {
            return;
        }
        self::$jci_PaymentGatewayEntityFactory = true;
    }

    public function initFields_PaymentGatewayEntityFactory() {
        return $this;
    }
    public function jinit_PaymentGatewayEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentGatewayEntityFactory();
        return $this;
    }
    public static function getInstance_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntity())->jinit_PaymentGatewayEntity_0();
        } catch (\Throwable $jxN71489) {
            $jcN71489 = \JR::caught($jxN71489);
            if (($jcN71489 instanceof \java\lang\Exception)) {
                $e = $jcN71489;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $logUtil->put_4($commonStrings->EXCEPTION, 'PaymentGatewayEntityFactory', $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71489;
            }
        }
    }
}

\org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::jclinit();

