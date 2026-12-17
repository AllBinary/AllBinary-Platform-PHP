<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class ShippingAddressHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $stringUtil = null;
    public $weblisketSession = null;
    public $request = null;
    public $userName = null;
    public $streetAddress = null;
    public $portion = null;
    public static $jci_ShippingAddressHelper = false;

    public static function jclinit() {
        if (self::$jci_ShippingAddressHelper) {
            return;
        }
        self::$jci_ShippingAddressHelper = true;
    }

    public function initFields_ShippingAddressHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        return $this;
    }
    public function jinit_ShippingAddressHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_ShippingAddressHelper();
        $this->request = $pageContext->getRequest_0();
        $this->weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($hashMap, $pageContext);
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        $this->getAddressForm_0();
        return $this;
    }
    public function getAddressForm_0() {
        $this->userName = $this->request->getParameter_1(\org\allbinary\business\user\UserData::$USERNAME);
        if (($this->userName === null)) {
            $this->userName = $this->request->getParameter_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$REMOVABLEUSERNAME);
        }
        $this->streetAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_1($this->request);
    }
    public function drop_0() {
        try {
            $success = (new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1($this->stringUtil->EMPTY_STRING)->drop_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN74074) {
            $jcN74074 = \JR::caught($jxN74074);
            if (($jcN74074 instanceof \java\lang\Exception)) {
                $e = $jcN74074;
            $error = 'Failed to drop Admin table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN74074;
            }
        }
    }
    public function create_0() {
        try {
            $success = (new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1($this->stringUtil->EMPTY_STRING)->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN74526) {
            $jcN74526 = \JR::caught($jxN74526);
            if (($jcN74526 instanceof \java\lang\Exception)) {
                $e = $jcN74526;
            $error = 'Failed to create user table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN74526;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2((new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN74948) {
            $jcN74948 = \JR::caught($jxN74948);
            if (($jcN74948 instanceof \java\lang\Exception)) {
                $e = $jcN74948;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN74948;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Backup Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1((new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN75447) {
            $jcN75447 = \JR::caught($jxN75447);
            if (($jcN75447 instanceof \java\lang\Exception)) {
                $e = $jcN75447;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN75447;
            }
        }
    }
    public function insert_0() {
        try {
            $success = 'Successfully Added Shipping Address';
            \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntityFactory::getInstance_0()->getInstance_1($this->weblisketSession->getUserName_0())->add_1($this->streetAddress);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'insert');
            }
            return $success;
        } catch (\Throwable $jxN75938) {
            $jcN75938 = \JR::caught($jxN75938);
            if (($jcN75938 instanceof \java\lang\Exception)) {
                $e = $jcN75938;
            $error = 'Failed to add Shipping streetAddress';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'insert', $e);
            }
            return $error;
            } else {
                throw $jxN75938;
            }
        }
    }
    public function update_0() {
        try {
            $success = 'Successfully Updated Shipping Address';
            \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntityFactory::getInstance_0()->getInstance_1($this->weblisketSession->getUserName_0())->update_1($this->streetAddress);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3('Successfull update of a Users Shipping Address table', $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN76394) {
            $jcN76394 = \JR::caught($jxN76394);
            if (($jcN76394 instanceof \java\lang\Exception)) {
                $e = $jcN76394;
            $error = 'Failed update of a Users Shipping Address Table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update', $e);
            }
            return $error;
            } else {
                throw $jxN76394;
            }
        }
    }
    public function setToBillingAddress_0() {
        try {
            $streetAddress = \org\allbinary\data\tables\user\address\billing\BillingAddressesEntityFactory::getInstance_0()->getInstance_1($this->weblisketSession->getUserName_0())->getDefault_0();
            if (($streetAddress !== null)) {
                \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntityFactory::getInstance_0()->getInstance_1($this->weblisketSession->getUserName_0())->add_1($streetAddress);
            } else {
                return 'No Billing Address';
            }
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        } catch (\Throwable $jxN76846) {
            $jcN76846 = \JR::caught($jxN76846);
            if (($jcN76846 instanceof \java\lang\Exception)) {
                $e = $jcN76846;
            $error = 'Failed Setting Shipping address to Billing Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setToBillingAddress()', $e);
            }
            return $error;
            } else {
                throw $jxN76846;
            }
        }
    }
    public function delete_0() {
        try {
            $success = 'Successfully Removed Shipping Address';
            \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntityFactory::getInstance_0()->getInstance_1($this->weblisketSession->getUserName_0())->remove_1(\JR::box('Integer', $this->streetAddress->getId_0()));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'remove()');
            }
            return $success;
        } catch (\Throwable $jxN77304) {
            $jcN77304 = \JR::caught($jxN77304);
            if (($jcN77304 instanceof \java\lang\Exception)) {
                $e = $jcN77304;
            $error = 'Failed to remove Shipping Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'remove()', $e);
            }
            return $error;
            } else {
                throw $jxN77304;
            }
        }
    }
    public function set_0() {
        try {
            $success = 'Successfully Set Shipping Address';
            \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntityFactory::getInstance_0()->getInstance_1($this->weblisketSession->getUserName_0())->setDefault_1($this->streetAddress->getId_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'set()');
            }
            return $success;
        } catch (\Throwable $jxN77783) {
            $jcN77783 = \JR::caught($jxN77783);
            if (($jcN77783 instanceof \java\lang\Exception)) {
                $e = $jcN77783;
            $error = 'Failed to set Shipping Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'set()', $e);
            }
            return $error;
            } else {
                throw $jxN77783;
            }
        }
    }
}

\admin\taghelpers\ShippingAddressHelper::jclinit();

