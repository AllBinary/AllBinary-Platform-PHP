<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BillingAddressHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_BillingAddressHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_BillingAddressHelperFactory) {
            return;
        }
        self::$jci_BillingAddressHelperFactory = true;
    }

    public function initFields_BillingAddressHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BillingAddressHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_BillingAddressHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\BillingAddressHelper())->jinit_BillingAddressHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN85842) {
            $jcN85842 = \JR::caught($jxN85842);
            if (($jcN85842 instanceof \java\lang\Exception)) {
                $e = $jcN85842;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN85842;
            }
        }
    }
}

\admin\taghelpers\BillingAddressHelperFactory::jclinit();

