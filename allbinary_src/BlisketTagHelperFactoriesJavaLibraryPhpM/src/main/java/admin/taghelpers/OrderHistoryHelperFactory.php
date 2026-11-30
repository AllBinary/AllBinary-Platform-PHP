<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderHistoryHelperFactory extends \admin\taghelpers\TagHelperFactory {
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
        $this->jinit_TagHelperFactory_0();
        $this->initFields_OrderHistoryHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\OrderHistoryHelper())->jinit_OrderHistoryHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69485) {
            $jcN69485 = \JR::caught($jxN69485);
            if (($jcN69485 instanceof \java\lang\Exception)) {
                $e = $jcN69485;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69485;
            }
        }
    }
}

\admin\taghelpers\OrderHistoryHelperFactory::jclinit();

