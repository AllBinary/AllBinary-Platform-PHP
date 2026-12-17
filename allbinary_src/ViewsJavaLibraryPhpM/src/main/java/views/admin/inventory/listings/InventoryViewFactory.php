<?php
// Generated Code Do Not Modify
namespace views\admin\inventory\listings;

class InventoryViewFactory extends \java\lang\Object_ {
    public static $jci_InventoryViewFactory = false;

    public static function jclinit() {
        if (self::$jci_InventoryViewFactory) {
            return;
        }
        self::$jci_InventoryViewFactory = true;
    }

    public function initFields_InventoryViewFactory() {
        return $this;
    }
    public function jinit_InventoryViewFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InventoryViewFactory();
        return $this;
    }
    public static function getInstance_1($searchRequest) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \views\generic\inventory\InventorySearch())->jinit_InventorySearch_1($searchRequest);
        } catch (\Throwable $jxN69699) {
            $jcN69699 = \JR::caught($jxN69699);
            if (($jcN69699 instanceof \java\lang\Exception)) {
                $e = $jcN69699;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, 'InventoryViewFactory', 'getInstance(SearchRequest)', $e);
            }
            return null;
            } else {
                throw $jxN69699;
            }
        }
    }
}

\views\admin\inventory\listings\InventoryViewFactory::jclinit();

