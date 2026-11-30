<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicOptionItemsRequestHelper extends \admin\taghelpers\ModifyTable {
    public $logUtil = null;
    public $basicItemData = null;
    public $request = null;
    public $id = null;
    public $optionOneTitle = null;
    public $defaultOptionItem = null;
    public $defaultOptionValue = null;
    public $optionItem = null;
    public $optionValue = null;
    public $timeEntered = null;
    public $lastModified = null;
    public static $jci_BasicOptionItemsRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_BasicOptionItemsRequestHelper) {
            return;
        }
        self::$jci_BasicOptionItemsRequestHelper = true;
    }

    public function initFields_BasicOptionItemsRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        return $this;
    }
    public function jinit_BasicOptionItemsRequestHelper_2($hashMap, $pageContext) {
        $this->jinit_ModifyTable_0();
        $this->initFields_BasicOptionItemsRequestHelper();
        $this->request = $pageContext->getRequest_0();
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $this->optionItem = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->optionValue = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->id = $this->request->getParameter_1($this->basicItemData->ID);
        $this->optionOneTitle = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_TITLE);
        $this->defaultOptionItem = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$DEFAULT_OPTION_ITEM);
        $this->defaultOptionValue = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$DEFAULT_OPTION_VALUE);
        $this->optionItem->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_ONE_ITEM));
        $this->optionValue->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_ONE_VALUE));
        $this->optionItem->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_TWO_ITEM));
        $this->optionValue->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_TWO_VALUE));
        $this->optionItem->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_THREE_ITEM));
        $this->optionValue->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_THREE_VALUE));
        $this->optionItem->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_FOUR_ITEM));
        $this->optionValue->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_FOUR_VALUE));
        $this->optionItem->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_FIVE_ITEM));
        $this->optionValue->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_FIVE_VALUE));
        $this->optionItem->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_SIX_ITEM));
        $this->optionValue->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_SIX_VALUE));
        $this->optionItem->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_SEVEN_ITEM));
        $this->optionValue->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_SEVEN_VALUE));
        $this->optionItem->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_EIGHT_ITEM));
        $this->optionValue->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_EIGHT_VALUE));
        $this->optionItem->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_NINE_ITEM));
        $this->optionValue->add_1($this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_NINE_VALUE));
        $this->timeEntered = $this->request->getParameter_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED);
        $this->lastModified = $this->request->getParameter_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED);
    }
    public function getHashMap_0() {
        $values = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $values->put_2($this->basicItemData->ID, $this->id);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_ONE_ITEM, $this->optionItem->get_1(0));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_ONE_VALUE, $this->optionValue->get_1(0));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_TWO_ITEM, $this->optionItem->get_1(1));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_TWO_VALUE, $this->optionValue->get_1(1));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_THREE_ITEM, $this->optionItem->get_1(2));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_THREE_VALUE, $this->optionValue->get_1(2));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_FOUR_ITEM, $this->optionItem->get_1(3));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_FOUR_VALUE, $this->optionValue->get_1(3));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_FIVE_ITEM, $this->optionItem->get_1(4));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_FIVE_VALUE, $this->optionValue->get_1(4));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_SIX_ITEM, $this->optionItem->get_1(5));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_SIX_VALUE, $this->optionValue->get_1(5));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_SEVEN_ITEM, $this->optionItem->get_1(6));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_SEVEN_VALUE, $this->optionValue->get_1(6));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_EIGHT_ITEM, $this->optionItem->get_1(7));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_EIGHT_VALUE, $this->optionValue->get_1(7));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_NINE_ITEM, $this->optionItem->get_1(8));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\option\BasicOptionItemData::$OPTION_ONE_NINE_VALUE, $this->optionValue->get_1(8));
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
            $size = $this->optionValue->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $values->add_1($this->optionValue->get_1($index));
                $values->add_1($this->optionItem->get_1($index));
            }
            $values->add_1($time);
            $values->add_1($time);
            \org\allbinary\data\tables\user\commerce\inventory\item\options\BasicOptionItemsEntityFactory::getInstance_0()->getBasicOptionItemsEntityInstance_0()->insert_1($values);
            $success = (('Successfully inserted ' . \JR::s($this->id)) . ' into items table');
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'insert()');
            }
            return $success;
        } catch (\Throwable $jxN74911) {
            $jcN74911 = \JR::caught($jxN74911);
            if (($jcN74911 instanceof \java\lang\Exception)) {
                $e = $jcN74911;
            $error = (('Failed to insert ' . \JR::s($this->id)) . ' into items table');
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'inserts()', $e);
            }
            return $error;
            } else {
                throw $jxN74911;
            }
        }
    }
    public function delete_0() {
        try {
            \org\allbinary\data\tables\user\commerce\inventory\item\options\BasicOptionItemsEntityFactory::getInstance_0()->getBasicOptionItemsEntityInstance_0()->delete_1($this->id);
            $success = 'Successfully deleted';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return $success;
        } catch (\Throwable $jxN75908) {
            $jcN75908 = \JR::caught($jxN75908);
            if (($jcN75908 instanceof \java\lang\Exception)) {
                $e = $jcN75908;
            $error = 'Failed to delete';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN75908;
            }
        }
    }
    public function update_0() {
        try {
            $success = 'Update Pricing Successful';
            $values = $this->getHashMap_0();
            \org\allbinary\data\tables\user\commerce\inventory\item\options\BasicOptionItemsEntityFactory::getInstance_0()->getBasicOptionItemsEntityInstance_0()->update_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->id)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($success)->toString_0(), $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN76342) {
            $jcN76342 = \JR::caught($jxN76342);
            if (($jcN76342 instanceof \java\lang\Exception)) {
                $e = $jcN76342;
            $error = ('Failed to update: ' . \JR::s($this->id));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN76342;
            }
        }
    }
}

\admin\taghelpers\BasicOptionItemsRequestHelper::jclinit();

