<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment;

class PaymentFactory extends \java\lang\Object_ {
    public static $jci_PaymentFactory = false;

    public static function jclinit() {
        if (self::$jci_PaymentFactory) {
            return;
        }
        self::$jci_PaymentFactory = true;
    }

    public function initFields_PaymentFactory() {
        return $this;
    }
    public function jinit_PaymentFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentFactory();
        return $this;
    }
    public static function getInstance_1($request) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\business\user\commerce\money\payment\Payment())->jinit_Payment_1($request);
        } catch (\Throwable $jxN68878) {
            $jcN68878 = \JR::caught($jxN68878);
            if (($jcN68878 instanceof \java\lang\Exception)) {
                $e = $jcN68878;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->FACTORYERROR)) {
                $logUtil->put_4($commonStrings->EXCEPTION, 'PaymentFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68878;
            }
        }
    }
}

\org\allbinary\business\user\commerce\money\payment\PaymentFactory::jclinit();

