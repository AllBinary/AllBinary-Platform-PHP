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
        } catch (\Throwable $jxN91699) {
            $jcN91699 = \JR::caught($jxN91699);
            if (($jcN91699 instanceof \java\lang\Exception)) {
                $e = $jcN91699;
            $error = 'Failed to drop Admin table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN91699;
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
        } catch (\Throwable $jxN92151) {
            $jcN92151 = \JR::caught($jxN92151);
            if (($jcN92151 instanceof \java\lang\Exception)) {
                $e = $jcN92151;
            $error = 'Failed to create user table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN92151;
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
        } catch (\Throwable $jxN92573) {
            $jcN92573 = \JR::caught($jxN92573);
            if (($jcN92573 instanceof \java\lang\Exception)) {
                $e = $jcN92573;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN92573;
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
        } catch (\Throwable $jxN93117) {
            $jcN93117 = \JR::caught($jxN93117);
            if (($jcN93117 instanceof \java\lang\Exception)) {
                $e = $jcN93117;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN93117;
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
        } catch (\Throwable $jxN93608) {
            $jcN93608 = \JR::caught($jxN93608);
            if (($jcN93608 instanceof \java\lang\Exception)) {
                $e = $jcN93608;
            $error = 'Failed to add Billing Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'add()', $e);
            }
            return $error;
            } else {
                throw $jxN93608;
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
        } catch (\Throwable $jxN94064) {
            $jcN94064 = \JR::caught($jxN94064);
            if (($jcN94064 instanceof \java\lang\Exception)) {
                $e = $jcN94064;
            $error = 'Failed update of a User Billing Address Table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN94064;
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
        } catch (\Throwable $jxN94516) {
            $jcN94516 = \JR::caught($jxN94516);
            if (($jcN94516 instanceof \java\lang\Exception)) {
                $e = $jcN94516;
            $error = 'Failed to Set Billing address to Shipping Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setToShippingAddress()', $e);
            }
            return $error;
            } else {
                throw $jxN94516;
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
        } catch (\Throwable $jxN95001) {
            $jcN95001 = \JR::caught($jxN95001);
            if (($jcN95001 instanceof \java\lang\Exception)) {
                $e = $jcN95001;
            $error = 'Failed to remove Billing Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN95001;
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
        } catch (\Throwable $jxN95480) {
            $jcN95480 = \JR::caught($jxN95480);
            if (($jcN95480 instanceof \java\lang\Exception)) {
                $e = $jcN95480;
            $error = 'Failed to set billing Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'set()', $e);
            }
            return $error;
            } else {
                throw $jxN95480;
            }
        }
    }
}

\admin\taghelpers\BillingAddressHelper::jclinit();

