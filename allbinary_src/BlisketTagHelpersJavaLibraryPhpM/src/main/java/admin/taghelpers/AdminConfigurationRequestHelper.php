<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AdminConfigurationRequestHelper extends \admin\taghelpers\ModifyTable {
    public $logUtil = null;
    public $request = null;
    public static $jci_AdminConfigurationRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_AdminConfigurationRequestHelper) {
            return;
        }
        self::$jci_AdminConfigurationRequestHelper = true;
    }

    public function initFields_AdminConfigurationRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AdminConfigurationRequestHelper_2($hashMap, $pageContext) {
        $this->jinit_ModifyTable_0();
        $this->initFields_AdminConfigurationRequestHelper();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
            $this->logUtil->putF_3($this->commonStrings->CONSTRUCTOR, $this, $this->commonStrings->CONSTRUCTOR);
        }
        $this->request = $pageContext->getRequest_0();
        return $this;
    }
    public function insert_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, 'insert()');
            }
            $success = 'Successfully inserted AdminConfiguration';
            $adminConfigurationInterface = (new \org\allbinary\business\user\modules\admin\configuration\AdminConfiguration())->jinit_AdminConfiguration_1($this->request);
            $adminConfigurationInterface->write_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'insert()');
            }
            return $success;
        } catch (\Throwable $jxN68735) {
            $jcN68735 = \JR::caught($jxN68735);
            if (($jcN68735 instanceof \java\lang\Exception)) {
                $e = $jcN68735;
            $error = 'Failed to created AdminConfiguration';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'insert()', $e);
            }
            return $error;
            } else {
                throw $jxN68735;
            }
        }
    }
    public function delete_0() {
        try {
            $success = 'Successfully deleted AdminConfiguration';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return $success;
        } catch (\Throwable $jxN69318) {
            $jcN69318 = \JR::caught($jxN69318);
            if (($jcN69318 instanceof \java\lang\Exception)) {
                $e = $jcN69318;
            $error = 'Failed to delete';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN69318;
            }
        }
    }
    public function update_0() {
        try {
            $success = 'Updated AdminConfiguration Successful';
            $adminConfigurationInterface = (new \org\allbinary\business\user\modules\admin\configuration\AdminConfiguration())->jinit_AdminConfiguration_1($this->request);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN69702) {
            $jcN69702 = \JR::caught($jxN69702);
            if (($jcN69702 instanceof \java\lang\Exception)) {
                $e = $jcN69702;
            $error = 'Failed to update';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN69702;
            }
        }
    }
}

\admin\taghelpers\AdminConfigurationRequestHelper::jclinit();

