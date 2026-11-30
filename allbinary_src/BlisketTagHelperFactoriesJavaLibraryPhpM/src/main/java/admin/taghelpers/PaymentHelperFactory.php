<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_PaymentHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_PaymentHelperFactory) {
            return;
        }
        self::$jci_PaymentHelperFactory = true;
    }

    public function initFields_PaymentHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_PaymentHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\PaymentHelper())->jinit_PaymentHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN85541) {
            $jcN85541 = \JR::caught($jxN85541);
            if (($jcN85541 instanceof \java\lang\Exception)) {
                $e = $jcN85541;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN85541;
            }
        }
    }
}

\admin\taghelpers\PaymentHelperFactory::jclinit();

