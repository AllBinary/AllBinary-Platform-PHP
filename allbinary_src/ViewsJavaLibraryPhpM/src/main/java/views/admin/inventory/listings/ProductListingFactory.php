<?php
// Generated Code Do Not Modify
namespace views\admin\inventory\listings;

class ProductListingFactory extends \java\lang\Object_ {
    public static $jci_ProductListingFactory = false;

    public static function jclinit() {
        if (self::$jci_ProductListingFactory) {
            return;
        }
        self::$jci_ProductListingFactory = true;
    }

    public function initFields_ProductListingFactory() {
        return $this;
    }
    public function jinit_ProductListingFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ProductListingFactory();
        return $this;
    }
    public static function getInstance_1($searchRequest) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \views\admin\inventory\listings\ProductListing())->jinit_ProductListing_1($searchRequest);
        } catch (\Throwable $jxN70596) {
            $jcN70596 = \JR::caught($jxN70596);
            if (($jcN70596 instanceof \java\lang\Exception)) {
                $e = $jcN70596;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->FACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, 'ProductListingFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN70596;
            }
        }
    }
}

\views\admin\inventory\listings\ProductListingFactory::jclinit();

