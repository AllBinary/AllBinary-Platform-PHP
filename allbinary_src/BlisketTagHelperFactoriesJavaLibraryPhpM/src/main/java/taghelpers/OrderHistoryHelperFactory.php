<?php
// Generated Code Do Not Modify
namespace taghelpers;

class OrderHistoryHelperFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_OrderHistoryHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_OrderHistoryHelperFactory) {
            return;
        }
        self::$jci_OrderHistoryHelperFactory = true;
    }

    public function initFields_OrderHistoryHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderHistoryHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderHistoryHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \taghelpers\OrderHistoryHelper())->jinit_OrderHistoryHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69545) {
            $jcN69545 = \JR::caught($jxN69545);
            if (($jcN69545 instanceof \java\lang\Exception)) {
                $e = $jcN69545;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69545;
            }
        }
    }
}

\taghelpers\OrderHistoryHelperFactory::jclinit();

