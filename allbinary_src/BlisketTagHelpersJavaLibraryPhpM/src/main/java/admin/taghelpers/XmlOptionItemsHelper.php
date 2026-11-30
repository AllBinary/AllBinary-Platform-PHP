<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class XmlOptionItemsHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $portion = null;
    public static $jci_XmlOptionItemsHelper = false;

    public static function jclinit() {
        if (self::$jci_XmlOptionItemsHelper) {
            return;
        }
        self::$jci_XmlOptionItemsHelper = true;
    }

    public function initFields_XmlOptionItemsHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_XmlOptionItemsHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_XmlOptionItemsHelper();
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function create_0() {
        try {
            $success = \org\allbinary\data\tables\user\commerce\inventory\item\options\XmlOptionItemsEntityFactory::getInstance_0()->getXmlOptionItemsEntityInstance_0()->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN69849) {
            $jcN69849 = \JR::caught($jxN69849);
            if (($jcN69849 instanceof \java\lang\Exception)) {
                $e = $jcN69849;
            $error = 'Failed to create table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN69849;
            }
        }
    }
    public function drop_0() {
        try {
            $success = \org\allbinary\data\tables\user\commerce\inventory\item\options\XmlOptionItemsEntityFactory::getInstance_0()->getXmlOptionItemsEntityInstance_0()->dropTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN70261) {
            $jcN70261 = \JR::caught($jxN70261);
            if (($jcN70261 instanceof \java\lang\Exception)) {
                $e = $jcN70261;
            $error = 'Failed to drop pricing tables';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN70261;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2(\org\allbinary\data\tables\user\commerce\inventory\item\options\XmlOptionItemsEntityFactory::getInstance_0()->getXmlOptionItemsEntityInstance_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN70703) {
            $jcN70703 = \JR::caught($jxN70703);
            if (($jcN70703 instanceof \java\lang\Exception)) {
                $e = $jcN70703;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN70703;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\user\commerce\inventory\item\options\XmlOptionItemsEntityFactory::getInstance_0()->getXmlOptionItemsEntityInstance_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN71187) {
            $jcN71187 = \JR::caught($jxN71187);
            if (($jcN71187 instanceof \java\lang\Exception)) {
                $e = $jcN71187;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN71187;
            }
        }
    }
}

\admin\taghelpers\XmlOptionItemsHelper::jclinit();

