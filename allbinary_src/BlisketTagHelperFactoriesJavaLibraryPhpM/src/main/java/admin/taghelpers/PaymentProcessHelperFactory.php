<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentProcessHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_PaymentProcessHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_PaymentProcessHelperFactory) {
            return;
        }
        self::$jci_PaymentProcessHelperFactory = true;
    }

    public function initFields_PaymentProcessHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentProcessHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_PaymentProcessHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\PaymentProcessHelper())->jinit_PaymentProcessHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68694) {
            $jcN68694 = \JR::caught($jxN68694);
            if (($jcN68694 instanceof \java\lang\Exception)) {
                $e = $jcN68694;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68694;
            }
        }
    }
}

\admin\taghelpers\PaymentProcessHelperFactory::jclinit();

