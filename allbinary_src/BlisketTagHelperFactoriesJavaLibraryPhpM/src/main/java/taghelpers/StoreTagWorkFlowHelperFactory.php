<?php
// Generated Code Do Not Modify
namespace taghelpers;

class StoreTagWorkFlowHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_StoreTagWorkFlowHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_StoreTagWorkFlowHelperFactory) {
            return;
        }
        self::$jci_StoreTagWorkFlowHelperFactory = true;
    }

    public function initFields_StoreTagWorkFlowHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreTagWorkFlowHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_StoreTagWorkFlowHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \taghelpers\StoreTagWorkFlowHelper())->jinit_StoreTagWorkFlowHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68633) {
            $jcN68633 = \JR::caught($jxN68633);
            if (($jcN68633 instanceof \java\lang\Exception)) {
                $e = $jcN68633;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68633;
            }
        }
    }
}

\taghelpers\StoreTagWorkFlowHelperFactory::jclinit();

