<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderItemsHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_OrderItemsHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_OrderItemsHelperFactory) {
            return;
        }
        self::$jci_OrderItemsHelperFactory = true;
    }

    public function initFields_OrderItemsHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderItemsHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_OrderItemsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\OrderItemsHelper())->jinit_OrderItemsHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68549) {
            $jcN68549 = \JR::caught($jxN68549);
            if (($jcN68549 instanceof \java\lang\Exception)) {
                $e = $jcN68549;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68549;
            }
        }
    }
}

\admin\taghelpers\OrderItemsHelperFactory::jclinit();

