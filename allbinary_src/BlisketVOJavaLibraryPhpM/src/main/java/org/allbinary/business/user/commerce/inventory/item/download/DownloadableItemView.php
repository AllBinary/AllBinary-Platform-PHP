<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item\download;

class DownloadableItemView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $downloadableItem = null;
    public static $jci_DownloadableItemView = false;

    public static function jclinit() {
        if (self::$jci_DownloadableItemView) {
            return;
        }
        self::$jci_DownloadableItemView = true;
    }

    public function initFields_DownloadableItemView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_DownloadableItemView_1($downloadableItem) {
        $this->jinit_Object_0();
        $this->initFields_DownloadableItemView();
        $this->downloadableItem = $downloadableItem;
        return $this;
    }
    public function toXmlNode_1($document) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRODUCTSEARCHLOGGING)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'toXmlNode');
        }
        $hashMap = $this->downloadableItem->toHashMap_0();
        $totalTime = \JV::longValue_0($this->downloadableItem->getValidTime_0());
        $calendar = \java\util\Calendar::getInstance_0();
        $year = $calendar->get_1(\java\util\Calendar::$YEAR);
        $month = $calendar->get_1(\java\util\Calendar::$MONTH);
        $day = $calendar->get_1(\java\util\Calendar::$DAY_OF_MONTH);
        $hour = $calendar->get_1(\java\util\Calendar::$HOUR);
        $minute = $calendar->get_1(\java\util\Calendar::$MINUTE);
        $second = $calendar->get_1(\java\util\Calendar::$SECOND);
        $calendar->setTimeInMillis_1(\JR::ladd($calendar->getTimeInMillis_0(), $totalTime));
        $yearDelta = $calendar->get_1(\java\util\Calendar::$YEAR);
        $monthDelta = $calendar->get_1(\java\util\Calendar::$MONTH);
        $dayDelta = $calendar->get_1(\java\util\Calendar::$DAY_OF_MONTH);
        $hourDelta = $calendar->get_1(\java\util\Calendar::$HOUR);
        $minuteDelta = $calendar->get_1(\java\util\Calendar::$MINUTE);
        $secondDelta = $calendar->get_1(\java\util\Calendar::$SECOND);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_YEARS, \java\lang\Integer::valueOf_1(\JR::i32($yearDelta - $year)));
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_MONTHS, \java\lang\Integer::valueOf_1(\JR::i32($monthDelta - $month)));
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_DAYS, \java\lang\Integer::valueOf_1(\JR::i32($dayDelta - $day)));
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_HOURS, \java\lang\Integer::valueOf_1(\JR::i32($hourDelta - $hour)));
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_MINUTES, \java\lang\Integer::valueOf_1(\JR::i32($minuteDelta - $minute)));
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_SECONDS, \java\lang\Integer::valueOf_1(\JR::i32($secondDelta - $second)));
        $keySet = $hashMap->keySet_0();
        $node = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$NAME);
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $nameArray = $keySet->toArray_0();
        $size = \count($nameArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $name = $nameArray[$index];
            $value = $hashMap->get_1($name);
            $value = $stringUtil->getNonNull_1($value);
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $name, $value));
        }
        return $node;
    }
    public function toXmlDoc_0() {
        return null;
    }
    public function view_0() {
        return null;
    }
}

\org\allbinary\business\user\commerce\inventory\item\download\DownloadableItemView::jclinit();

