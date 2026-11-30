<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront;

class StoreFrontViewFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_StoreFrontViewFactory = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontViewFactory) {
            return;
        }
        self::$jci_StoreFrontViewFactory = true;
    }

    public function initFields_StoreFrontViewFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreFrontViewFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontViewFactory();
        return $this;
    }
    public static function getInstance_1($storeName) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            $storeFronts = \org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntityFactory::getInstance_0()->getStoreFrontsEntityInstance_0();
            return (new \org\allbinary\business\context\modules\storefront\StoreFrontView())->jinit_StoreFrontView_1($storeFronts->getStoreFrontInterface_1($storeName));
        } catch (\Throwable $jxN72530) {
            $jcN72530 = \JR::caught($jxN72530);
            if (($jcN72530 instanceof \java\lang\Exception)) {
                $e = $jcN72530;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->FACTORYERROR)) {
                $logUtil->put_4($commonStrings->EXCEPTION, 'StoreFrontFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN72530;
            }
        }
    }
}

\org\allbinary\business\context\modules\storefront\StoreFrontViewFactory::jclinit();

