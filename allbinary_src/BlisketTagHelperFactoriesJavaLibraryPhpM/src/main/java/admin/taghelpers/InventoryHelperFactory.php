<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class InventoryHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_InventoryHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_InventoryHelperFactory) {
            return;
        }
        self::$jci_InventoryHelperFactory = true;
    }

    public function initFields_InventoryHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InventoryHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_InventoryHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\InventoryHelper())->jinit_InventoryHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69388) {
            $jcN69388 = \JR::caught($jxN69388);
            if (($jcN69388 instanceof \java\lang\Exception)) {
                $e = $jcN69388;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69388;
            }
        }
    }
}

\admin\taghelpers\InventoryHelperFactory::jclinit();

