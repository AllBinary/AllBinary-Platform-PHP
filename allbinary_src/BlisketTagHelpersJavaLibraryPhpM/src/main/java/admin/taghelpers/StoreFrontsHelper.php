<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StoreFrontsHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $portion = null;
    public $commonPhoneStrings = null;
    public static $jci_StoreFrontsHelper = false;
    public static $CLASS = 'class';
    public static $TEXT = 'text';

    public static function jclinit() {
        if (self::$jci_StoreFrontsHelper) {
            return;
        }
        self::$jci_StoreFrontsHelper = true;
    }

    public function initFields_StoreFrontsHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonPhoneStrings = \org\allbinary\string\CommonPhoneStrings::getInstance_0();
        return $this;
    }
    public function jinit_StoreFrontsHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_StoreFrontsHelper();
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function drop_0() {
        try {
            $success = \org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntityFactory::getInstance_0()->getStoreFrontsEntityInstance_0()->dropTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN70762) {
            $jcN70762 = \JR::caught($jxN70762);
            if (($jcN70762 instanceof \java\lang\Exception)) {
                $e = $jcN70762;
            $error = 'Failed to drop storefronts table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN70762;
            }
        }
    }
    public function create_0() {
        try {
            $success = \org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntityFactory::getInstance_0()->getStoreFrontsEntityInstance_0()->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN71204) {
            $jcN71204 = \JR::caught($jxN71204);
            if (($jcN71204 instanceof \java\lang\Exception)) {
                $e = $jcN71204;
            $error = 'Failed to create new storefronts table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN71204;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2(\org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntityFactory::getInstance_0()->getStoreFrontsEntityInstance_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN71613) {
            $jcN71613 = \JR::caught($jxN71613);
            if (($jcN71613 instanceof \java\lang\Exception)) {
                $e = $jcN71613;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN71613;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntityFactory::getInstance_0()->getStoreFrontsEntityInstance_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN72097) {
            $jcN72097 = \JR::caught($jxN72097);
            if (($jcN72097 instanceof \java\lang\Exception)) {
                $e = $jcN72097;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN72097;
            }
        }
    }
    public function generateSelect_0() {
        try {
            $success = \org\allbinary\string\CommonSeps::getInstance_0()->SPACE;
            $storeNamesVector = \org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntityFactory::getInstance_0()->getStoreFrontsEntityInstance_0()->getStoreFrontNames_0();
            $storeSelect = (new \org\allbinary\logic\visual\dhtml\html\select\HtmlSelect())->jinit_HtmlSelect_4(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, $this->commonPhoneStrings->ONE, \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->SELECTSTORENAME, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $storeSelect->addAttribute_2(self::$CLASS, self::$TEXT);
            $size = $storeNamesVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $storeName = $storeNamesVector->get_1($index);
                $storeSelect->addOption_1($storeName);
            }
            $success = (\JR::str($success) . \JR::str($storeSelect));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'generateSelect()');
            }
            return $success;
        } catch (\Throwable $jxN72704) {
            $jcN72704 = \JR::caught($jxN72704);
            if (($jcN72704 instanceof \java\lang\Exception)) {
                $e = $jcN72704;
            $error = 'Failed to generate storefronts select';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'generateSelect()', $e);
            }
            return $error;
            } else {
                throw $jxN72704;
            }
        }
    }
}

\admin\taghelpers\StoreFrontsHelper::jclinit();

