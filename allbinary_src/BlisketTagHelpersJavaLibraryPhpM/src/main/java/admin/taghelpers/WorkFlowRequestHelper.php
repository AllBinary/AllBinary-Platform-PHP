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
        } catch (\Throwable $jxN70456) {
            $jcN70456 = \JR::caught($jxN70456);
            if (($jcN70456 instanceof \java\lang\Exception)) {
                $e = $jcN70456;
            try {
                $error = (((('Failed to remove workflow with ' . \JR::s(\org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0()->NAME)) . '= ') . \JR::s($this->workFlowInterface->getName_0())) . ' from ');
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                    $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
                }
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($e));
            } catch (\Throwable $jxN70825) {
                $jcN70825 = \JR::caught($jxN70825);
                if (($jcN70825 instanceof \java\lang\Exception)) {
                    $e2 = $jcN70825;
                $error = 'Failed to get data from workflowinterface to set error string';
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                    $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e2);
                }
                return $error;
                } else {
                    throw $jxN70825;
                }
            }
            } else {
                throw $jxN70456;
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
        } catch (\Throwable $jxN71351) {
            $jcN71351 = \JR::caught($jxN71351);
            if (($jcN71351 instanceof \java\lang\Exception)) {
                $e = $jcN71351;
            $error = 'Failed to add User';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'add()', $e);
            }
            return $error;
            } else {
                throw $jxN71351;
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
        } catch (\Throwable $jxN71739) {
            $jcN71739 = \JR::caught($jxN71739);
            if (($jcN71739 instanceof \java\lang\Exception)) {
                $e = $jcN71739;
            $error = 'Failed to update WorkFlow';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN71739;
            }
        }
    }
}

\admin\taghelpers\WorkFlowRequestHelper::jclinit();

