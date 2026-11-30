<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PermissionItemsRequestHelper extends \admin\taghelpers\ModifyTable {
    public $logUtil = null;
    public $basicItemData = null;
    public $request = null;
    public $id = null;
    public $enabled = null;
    public $number = null;
    public $who = null;
    public $what = null;
    public $type = null;
    public $remoteAddr = null;
    public $startTime = null;
    public $endTime = null;
    public $price = null;
    public $timeEntered = null;
    public $lastModified = null;
    public static $jci_PermissionItemsRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_PermissionItemsRequestHelper) {
            return;
        }
        self::$jci_PermissionItemsRequestHelper = true;
    }

    public function initFields_PermissionItemsRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        return $this;
    }
    public function jinit_PermissionItemsRequestHelper_2($hashMap, $pageContext) {
        $this->jinit_ModifyTable_0();
        $this->initFields_PermissionItemsRequestHelper();
        $this->request = $pageContext->getRequest_0();
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $this->id = $this->request->getParameter_1($this->basicItemData->ID);
        $this->number = $this->request->getParameter_1($this->basicItemData->NUMBER);
        $this->enabled = $this->request->getParameter_1(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE);
        $this->who = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$WHO);
        $this->what = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$WHAT);
        $this->type = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$TYPE);
        $this->remoteAddr = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$REMOTE_ADDR);
        $this->startTime = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$START_TIME);
        $this->endTime = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$END_TIME);
        $this->price = $this->request->getParameter_1($this->basicItemData->PRICE);
        $this->timeEntered = $this->request->getParameter_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED);
        $this->lastModified = $this->request->getParameter_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED);
    }
    public function getHashMap_0() {
        $values = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $values->put_2($this->basicItemData->ID, $this->id);
        $values->put_2($this->basicItemData->NUMBER, $this->number);
        $values->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE, $this->enabled);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$WHO, $this->who);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$WHAT, $this->what);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$TYPE, $this->type);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$REMOTE_ADDR, $this->remoteAddr);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$START_TIME, $this->startTime);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$END_TIME, $this->endTime);
        $values->put_2($this->basicItemData->PRICE, $this->price);
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
        $values->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED, $time);
        return $values;
    }
    public function insert_0() {
        try {
            $calendar = \java\util\Calendar::getInstance_0();
            $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
            $values = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $values->add_1($this->id);
            $values->add_1($this->number);
            $values->add_1($this->enabled);
            $values->add_1($this->who);
            $values->add_1($this->what);
            $values->add_1($this->type);
            $values->add_1($this->remoteAddr);
            $values->add_1($this->startTime);
            $values->add_1($this->endTime);
            $values->add_1($this->price);
            $values->add_1($time);
            $values->add_1($time);
            \org\allbinary\data\tables\user\commerce\inventory\item\permissions\PermissionItemsEntityFactory::getInstance_0()->getPermissionItemsEntityInstance_0()->insert_1($values);
            $success = (('Successfully inserted ' . \JR::s($this->id)) . ' into items table');
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'insert()');
            }
            return $success;
        } catch (\Throwable $jxN73386) {
            $jcN73386 = \JR::caught($jxN73386);
            if (($jcN73386 instanceof \java\lang\Exception)) {
                $e = $jcN73386;
            $error = (('Failed to insert ' . \JR::s($this->id)) . ' into items table');
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'inserts()', $e);
            }
            return $error;
            } else {
                throw $jxN73386;
            }
        }
    }
    public function delete_0() {
        try {
            \org\allbinary\data\tables\user\commerce\inventory\item\permissions\PermissionItemsEntityFactory::getInstance_0()->getPermissionItemsEntityInstance_0()->delete_1($this->id);
            $success = 'Successfully deleted';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return $success;
        } catch (\Throwable $jxN74432) {
            $jcN74432 = \JR::caught($jxN74432);
            if (($jcN74432 instanceof \java\lang\Exception)) {
                $e = $jcN74432;
            $error = 'Failed to delete';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN74432;
            }
        }
    }
    public function update_0() {
        try {
            $success = 'Update Pricing Successful';
            $values = $this->getHashMap_0();
            \org\allbinary\data\tables\user\commerce\inventory\item\permissions\PermissionItemsEntityFactory::getInstance_0()->getPermissionItemsEntityInstance_0()->update_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->id)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($success)->toString_0(), $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN74866) {
            $jcN74866 = \JR::caught($jxN74866);
            if (($jcN74866 instanceof \java\lang\Exception)) {
                $e = $jcN74866;
            $error = ('Failed to update: ' . \JR::s($this->id));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN74866;
            }
        }
    }
}

\admin\taghelpers\PermissionItemsRequestHelper::jclinit();

