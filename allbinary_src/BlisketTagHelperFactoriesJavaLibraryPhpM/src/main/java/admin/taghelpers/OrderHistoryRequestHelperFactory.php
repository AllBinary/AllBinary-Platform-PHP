<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderHistoryRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_OrderHistoryRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_OrderHistoryRequestHelperFactory) {
            return;
        }
        self::$jci_OrderHistoryRequestHelperFactory = true;
    }

    public function initFields_OrderHistoryRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderHistoryRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_OrderHistoryRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\OrderHistoryRequestHelper())->jinit_OrderHistoryRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68507) {
            $jcN68507 = \JR::caught($jxN68507);
            if (($jcN68507 instanceof \java\lang\Exception)) {
                $e = $jcN68507;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68507;
            }
        }
    }
}

\admin\taghelpers\OrderHistoryRequestHelperFactory::jclinit();

