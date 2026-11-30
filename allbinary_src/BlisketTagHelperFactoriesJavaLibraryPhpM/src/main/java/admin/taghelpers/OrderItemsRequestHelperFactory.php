<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderItemsRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_OrderItemsRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_OrderItemsRequestHelperFactory) {
            return;
        }
        self::$jci_OrderItemsRequestHelperFactory = true;
    }

    public function initFields_OrderItemsRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderItemsRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_OrderItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\OrderItemsRequestHelper())->jinit_OrderItemsRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68477) {
            $jcN68477 = \JR::caught($jxN68477);
            if (($jcN68477 instanceof \java\lang\Exception)) {
                $e = $jcN68477;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68477;
            }
        }
    }
}

\admin\taghelpers\OrderItemsRequestHelperFactory::jclinit();

