<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class WorkFlowHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_WorkFlowHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_WorkFlowHelperFactory) {
            return;
        }
        self::$jci_WorkFlowHelperFactory = true;
    }

    public function initFields_WorkFlowHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_WorkFlowHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_WorkFlowHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\WorkFlowHelper())->jinit_WorkFlowHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68559) {
            $jcN68559 = \JR::caught($jxN68559);
            if (($jcN68559 instanceof \java\lang\Exception)) {
                $e = $jcN68559;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68559;
            }
        }
    }
}

\admin\taghelpers\WorkFlowHelperFactory::jclinit();

