<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class WorkFlowRequestHelper extends \admin\taghelpers\ModifyTable {
    public $logUtil = null;
    public $abeClientInformation = null;
    public $workFlowInterface = null;
    public static $jci_WorkFlowRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_WorkFlowRequestHelper) {
            return;
        }
        self::$jci_WorkFlowRequestHelper = true;
    }

    public function initFields_WorkFlowRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        return $this;
    }
    public function jinit_WorkFlowRequestHelper_2($hashMap, $pageContext) {
        $this->jinit_ModifyTable_0();
        $this->initFields_WorkFlowRequestHelper();
        $this->workFlowInterface = \org\allbinary\logic\control\workflow\NewWorkFlowFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $hashMap, $pageContext);
        return $this;
    }
    public function delete_0() {
        try {
            $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
            \org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0()->delete_2($this->workFlowInterface->getName_0(), $stringUtil->EMPTY_STRING);
            $success = (((('Successfully Removed the workflow with ' . \JR::s(\org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0()->NAME)) . '= ') . \JR::s($this->workFlowInterface->getName_0())) . ' from ');
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return $success;
        } catch (\Throwable $jxN70501) {
            $jcN70501 = \JR::caught($jxN70501);
            if (($jcN70501 instanceof \java\lang\Exception)) {
                $e = $jcN70501;
            try {
                $error = (((('Failed to remove workflow with ' . \JR::s(\org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0()->NAME)) . '= ') . \JR::s($this->workFlowInterface->getName_0())) . ' from ');
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                    $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
                }
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($e));
            } catch (\Throwable $jxN70870) {
                $jcN70870 = \JR::caught($jxN70870);
                if (($jcN70870 instanceof \java\lang\Exception)) {
                    $e2 = $jcN70870;
                $error = 'Failed to get data from workflowinterface to set error string';
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                    $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e2);
                }
                return $error;
                } else {
                    throw $jxN70870;
                }
            }
            } else {
                throw $jxN70501;
            }
        }
    }
    public function insert_0() {
        try {
            $success = 'New User Successfully added to the Users Table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'add()');
            }
            return $success;
        } catch (\Throwable $jxN71396) {
            $jcN71396 = \JR::caught($jxN71396);
            if (($jcN71396 instanceof \java\lang\Exception)) {
                $e = $jcN71396;
            $error = 'Failed to add User';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'add()', $e);
            }
            return $error;
            } else {
                throw $jxN71396;
            }
        }
    }
    public function update_0() {
        try {
            $success = 'Updated WorkFlow Successfully';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN71784) {
            $jcN71784 = \JR::caught($jxN71784);
            if (($jcN71784 instanceof \java\lang\Exception)) {
                $e = $jcN71784;
            $error = 'Failed to update WorkFlow';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN71784;
            }
        }
    }
}

\admin\taghelpers\WorkFlowRequestHelper::jclinit();

