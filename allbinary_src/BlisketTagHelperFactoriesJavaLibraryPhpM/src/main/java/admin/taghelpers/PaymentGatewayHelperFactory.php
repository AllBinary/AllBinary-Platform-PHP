<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentGatewayHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_PaymentGatewayHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayHelperFactory) {
            return;
        }
        self::$jci_PaymentGatewayHelperFactory = true;
    }

    public function initFields_PaymentGatewayHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentGatewayHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_PaymentGatewayHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\PaymentGatewayHelper())->jinit_PaymentGatewayHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68892) {
            $jcN68892 = \JR::caught($jxN68892);
            if (($jcN68892 instanceof \java\lang\Exception)) {
                $e = $jcN68892;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68892;
            }
        }
    }
}

\admin\taghelpers\PaymentGatewayHelperFactory::jclinit();

