<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class InventoryRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_InventoryRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_InventoryRequestHelperFactory) {
            return;
        }
        self::$jci_InventoryRequestHelperFactory = true;
    }

    public function initFields_InventoryRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InventoryRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_InventoryRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\InventoryRequestHelper())->jinit_InventoryRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69090) {
            $jcN69090 = \JR::caught($jxN69090);
            if (($jcN69090 instanceof \java\lang\Exception)) {
                $e = $jcN69090;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69090;
            }
        }
    }
}

\admin\taghelpers\InventoryRequestHelperFactory::jclinit();

