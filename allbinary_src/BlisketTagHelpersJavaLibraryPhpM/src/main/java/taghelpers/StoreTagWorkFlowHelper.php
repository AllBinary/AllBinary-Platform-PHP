<?php
// Generated Code Do Not Modify
namespace taghelpers;

class StoreTagWorkFlowHelper extends \admin\taghelpers\TagHelper {
    public $logUtil = null;
    public $abeClientInformation = null;
    public $storeWorkFlowInterface = null;
    public static $jci_StoreTagWorkFlowHelper = false;

    public static function jclinit() {
        if (self::$jci_StoreTagWorkFlowHelper) {
            return;
        }
        self::$jci_StoreTagWorkFlowHelper = true;
    }

    public function initFields_StoreTagWorkFlowHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        return $this;
    }
    public function jinit_StoreTagWorkFlowHelper_2($hashMap, $pageContext) {
        $this->jinit_TagHelper_0();
        $this->initFields_StoreTagWorkFlowHelper();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
            $this->logUtil->putF_3(('Properties: ' . \JR::s($hashMap->toString_0())), $this, 'StoreTagWorkFlowHelper()');
        }
        $this->storeWorkFlowInterface = \org\allbinary\logic\control\workflow\StoreTagWorkFlowFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $hashMap, $pageContext);
        return $this;
    }
    public function process_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
                $this->logUtil->putF_3('Process', $this, $this->commonStrings->PROCESS);
            }
            return $this->storeWorkFlowInterface->process_0();
        } catch (\Throwable $jxN69621) {
            $jcN69621 = \JR::caught($jxN69621);
            if (($jcN69621 instanceof \java\lang\Exception)) {
                $e = $jcN69621;
            $error = 'Failed to process workflow: ';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69621;
            }
        }
    }
}

\taghelpers\StoreTagWorkFlowHelper::jclinit();

