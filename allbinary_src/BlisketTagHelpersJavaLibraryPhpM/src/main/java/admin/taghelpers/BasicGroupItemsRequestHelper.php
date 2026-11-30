<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicGroupItemsRequestHelper extends \admin\taghelpers\ModifyTable {
    public $logUtil = null;
    public $basicItemData = null;
    public $request = null;
    public $id = null;
    public $itemOne = null;
    public $itemTwo = null;
    public $itemThree = null;
    public $itemFour = null;
    public $itemFive = null;
    public $itemSix = null;
    public $itemSeven = null;
    public $itemEight = null;
    public $itemNine = null;
    public $itemTen = null;
    public $timeEntered = null;
    public $lastModified = null;
    public static $jci_BasicGroupItemsRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_BasicGroupItemsRequestHelper) {
            return;
        }
        self::$jci_BasicGroupItemsRequestHelper = true;
    }

    public function initFields_BasicGroupItemsRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        return $this;
    }
    public function jinit_BasicGroupItemsRequestHelper_2($hashMap, $pageContext) {
        $this->jinit_ModifyTable_0();
        $this->initFields_BasicGroupItemsRequestHelper();
        $this->request = $pageContext->getRequest_0();
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $this->id = $this->request->getParameter_1($this->basicItemData->ID);
        $this->itemOne = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_ONE);
        $this->itemTwo = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_TWO);
        $this->itemThree = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_THREE);
        $this->itemFour = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_FOUR);
        $this->itemFive = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_FIVE);
        $this->itemSix = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_SIX);
        $this->itemSeven = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_SEVEN);
        $this->itemEight = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_EIGHT);
        $this->itemNine = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_NINE);
        $this->itemTen = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_TEN);
        $this->timeEntered = $this->request->getParameter_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED);
        $this->lastModified = $this->request->getParameter_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED);
    }
    public function getHashMap_0() {
        $values = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $values->put_2($this->basicItemData->ID, $this->id);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_ONE, $this->itemOne);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_TWO, $this->itemTwo);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_THREE, $this->itemThree);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_FOUR, $this->itemFour);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_FIVE, $this->itemFive);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_SIX, $this->itemSix);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_SEVEN, $this->itemSeven);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_EIGHT, $this->itemEight);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_NINE, $this->itemNine);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\group\BasicGroupItemData::$ITEM_TEN, $this->itemTen);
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
            $values->add_1($this->itemOne);
            $values->add_1($this->itemTwo);
            $values->add_1($this->itemThree);
            $values->add_1($this->itemFour);
            $values->add_1($this->itemFive);
            $values->add_1($this->itemSix);
            $values->add_1($this->itemSeven);
            $values->add_1($this->itemEight);
            $values->add_1($this->itemNine);
            $values->add_1($this->itemTen);
            $values->add_1($time);
            $values->add_1($time);
            \org\allbinary\data\tables\user\commerce\inventory\item\groups\BasicGroupItemsEntityFactory::getInstance_0()->getBasicGroupItemsEntityInstance_0()->insert_1($values);
            $success = (('Successfully inserted ' . \JR::s($this->id)) . ' into items table');
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'insert()');
            }
            return $success;
        } catch (\Throwable $jxN73530) {
            $jcN73530 = \JR::caught($jxN73530);
            if (($jcN73530 instanceof \java\lang\Exception)) {
                $e = $jcN73530;
            $error = (('Failed to insert ' . \JR::s($this->id)) . ' into items table');
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'inserts()', $e);
            }
            return $error;
            } else {
                throw $jxN73530;
            }
        }
    }
    public function delete_0() {
        try {
            \org\allbinary\data\tables\user\commerce\inventory\item\groups\BasicGroupItemsEntityFactory::getInstance_0()->getBasicGroupItemsEntityInstance_0()->delete_1($this->id);
            $success = 'Successfully deleted';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return $success;
        } catch (\Throwable $jxN74610) {
            $jcN74610 = \JR::caught($jxN74610);
            if (($jcN74610 instanceof \java\lang\Exception)) {
                $e = $jcN74610;
            $error = 'Failed to delete';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN74610;
            }
        }
    }
    public function update_0() {
        try {
            $success = 'Update Pricing Successful';
            $values = $this->getHashMap_0();
            \org\allbinary\data\tables\user\commerce\inventory\item\groups\BasicGroupItemsEntityFactory::getInstance_0()->getBasicGroupItemsEntityInstance_0()->update_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->id)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($success)->toString_0(), $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN75044) {
            $jcN75044 = \JR::caught($jxN75044);
            if (($jcN75044 instanceof \java\lang\Exception)) {
                $e = $jcN75044;
            $error = ('Failed to update: ' . \JR::s($this->id));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN75044;
            }
        }
    }
}

\admin\taghelpers\BasicGroupItemsRequestHelper::jclinit();

