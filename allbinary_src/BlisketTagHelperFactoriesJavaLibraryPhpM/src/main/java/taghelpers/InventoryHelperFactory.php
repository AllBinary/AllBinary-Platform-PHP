<?php
// Generated Code Do Not Modify
namespace taghelpers;

class InventoryHelperFactory extends \java\lang\Object_ {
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
        $this->jinit_Object_0();
        $this->initFields_InventoryHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \taghelpers\InventoryHelper())->jinit_InventoryHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69439) {
            $jcN69439 = \JR::caught($jxN69439);
            if (($jcN69439 instanceof \java\lang\Exception)) {
                $e = $jcN69439;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69439;
            }
        }
    }
}

\taghelpers\InventoryHelperFactory::jclinit();

