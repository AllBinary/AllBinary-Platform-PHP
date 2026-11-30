<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BillingAddressHelper extends \admin\taghelpers\Table {
    public $logUtil = null;
    public $stringUtil = null;
    public $weblisketSession = null;
    public $request = null;
    public $userName = null;
    public $streetAddress = null;
    public $portion = null;
    public static $jci_BillingAddressHelper = false;

    public static function jclinit() {
        if (self::$jci_BillingAddressHelper) {
            return;
        }
        self::$jci_BillingAddressHelper = true;
    }

    public function initFields_BillingAddressHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        return $this;
    }
    public function jinit_BillingAddressHelper_2($hashMap, $pageContext) {
        $this->jinit_Table_0();
        $this->initFields_BillingAddressHelper();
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
            $success = (new \org\allbinary\data\tables\user\address\billing\BillingAddressesEntity())->jinit_BillingAddressesEntity_1($this->stringUtil->EMPTY_STRING)->drop_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN90574) {
            $jcN90574 = \JR::caught($jxN90574);
            if (($jcN90574 instanceof \java\lang\Exception)) {
                $e = $jcN90574;
            $error = 'Failed to drop Admin table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN90574;
            }
        }
    }
    public function create_0() {
        try {
            $success = (new \org\allbinary\data\tables\user\address\billing\BillingAddressesEntity())->jinit_BillingAddressesEntity_1($this->stringUtil->EMPTY_STRING)->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN91026) {
            $jcN91026 = \JR::caught($jxN91026);
            if (($jcN91026 instanceof \java\lang\Exception)) {
                $e = $jcN91026;
            $error = 'Failed to create user table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN91026;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $billingAddressesEntity = (new \org\allbinary\data\tables\user\address\billing\BillingAddressesEntity())->jinit_BillingAddressesEntity_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2($billingAddressesEntity, $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN91448) {
            $jcN91448 = \JR::caught($jxN91448);
            if (($jcN91448 instanceof \java\lang\Exception)) {
                $e = $jcN91448;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN91448;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Backup Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1((new \org\allbinary\data\tables\user\address\billing\BillingAddressesEntity())->jinit_BillingAddressesEntity_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN91992) {
            $jcN91992 = \JR::caught($jxN91992);
            if (($jcN91992 instanceof \java\lang\Exception)) {
                $e = $jcN91992;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN91992;
            }
        }
    }
    public function insert_0() {
        try {
            $success = 'Successfully Added Billing Address';
            \org\allbinary\data\tables\user\address\billing\BillingAddressesEntityFactory::getInstance_0()->getInstance_1($this->weblisketSession->getUserName_0())->add_1($this->streetAddress);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'add()');
            }
            return $success;
        } catch (\Throwable $jxN92483) {
            $jcN92483 = \JR::caught($jxN92483);
            if (($jcN92483 instanceof \java\lang\Exception)) {
                $e = $jcN92483;
            $error = 'Failed to add Billing Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'add()', $e);
            }
            return $error;
            } else {
                throw $jxN92483;
            }
        }
    }
    public function update_0() {
        try {
            $success = 'Successfully Updated Billing Address';
            \org\allbinary\data\tables\user\address\billing\BillingAddressesEntityFactory::getInstance_0()->getInstance_1($this->weblisketSession->getUserName_0())->update_1($this->streetAddress);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3('Successfull update of a user Billing Address table', $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN92939) {
            $jcN92939 = \JR::caught($jxN92939);
            if (($jcN92939 instanceof \java\lang\Exception)) {
                $e = $jcN92939;
            $error = 'Failed update of a User Billing Address Table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN92939;
            }
        }
    }
    public function setToShippingAddress_0() {
        try {
            $shippingAddressesEntityFactory = \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntityFactory::getInstance_0();
            $streetAddress = $shippingAddressesEntityFactory->getInstance_1($this->weblisketSession->getUserName_0())->getDefault_0();
            if (($streetAddress !== null)) {
                $shippingAddressesEntityFactory->getInstance_1($this->weblisketSession->getUserName_0())->add_1($streetAddress);
            } else {
                return 'No Shipping Address';
            }
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        } catch (\Throwable $jxN93391) {
            $jcN93391 = \JR::caught($jxN93391);
            if (($jcN93391 instanceof \java\lang\Exception)) {
                $e = $jcN93391;
            $error = 'Failed to Set Billing address to Shipping Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setToShippingAddress()', $e);
            }
            return $error;
            } else {
                throw $jxN93391;
            }
        }
    }
    public function delete_0() {
        try {
            $success = 'Successfully Removed Billing Address';
            \org\allbinary\data\tables\user\address\billing\BillingAddressesEntityFactory::getInstance_0()->getInstance_1($this->weblisketSession->getUserName_0())->remove_1(\JR::box('Integer', $this->streetAddress->getId_0()));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return $success;
        } catch (\Throwable $jxN93876) {
            $jcN93876 = \JR::caught($jxN93876);
            if (($jcN93876 instanceof \java\lang\Exception)) {
                $e = $jcN93876;
            $error = 'Failed to remove Billing Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN93876;
            }
        }
    }
    public function set_0() {
        try {
            $success = 'Successfully Set Billing Address';
            \org\allbinary\data\tables\user\address\billing\BillingAddressesEntityFactory::getInstance_0()->getInstance_1($this->weblisketSession->getUserName_0())->setDefault_1($this->streetAddress->getId_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'set()');
            }
            return $success;
        } catch (\Throwable $jxN94355) {
            $jcN94355 = \JR::caught($jxN94355);
            if (($jcN94355 instanceof \java\lang\Exception)) {
                $e = $jcN94355;
            $error = 'Failed to set billing Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'set()', $e);
            }
            return $error;
            } else {
                throw $jxN94355;
            }
        }
    }
}

\admin\taghelpers\BillingAddressHelper::jclinit();

