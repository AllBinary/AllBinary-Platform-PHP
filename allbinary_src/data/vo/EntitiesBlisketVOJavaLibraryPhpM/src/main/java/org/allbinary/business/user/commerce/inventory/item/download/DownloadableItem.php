<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item\download;

class DownloadableItem extends \java\lang\Object_ {
    public $id = null;
    public $basicItemId = null;
    public $enabled = null;
    public $system = null;
    public $platform = null;
    public $specialName = null;
    public $version = null;
    public $changes = null;
    public $licenseFile = null;
    public $file = null;
    public $size = null;
    public $validTime = null;
    public $retries = null;
    public static $jci_DownloadableItem = false;

    public static function jclinit() {
        if (self::$jci_DownloadableItem) {
            return;
        }
        self::$jci_DownloadableItem = true;
    }

    public function initFields_DownloadableItem() {
        return $this;
    }
    public function jinit_DownloadableItem_1_String($id) {
        $this->jinit_Object_0();
        $this->initFields_DownloadableItem();
        $EMPTY_STRING = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->id = (new \org\allbinary\data\generator\ProductIdGenerator())->jinit_ProductIdGenerator_0()->getNext_0();
        $this->basicItemId = $id;
        $this->enabled = \org\allbinary\business\entry\EntryData::getInstance_0()->YES;
        $this->system = 'Java';
        $this->platform = 'Android';
        $this->specialName = $EMPTY_STRING;
        $this->version = $EMPTY_STRING;
        $this->changes = $EMPTY_STRING;
        $this->licenseFile = $EMPTY_STRING;
        $this->file = $EMPTY_STRING;
        $this->size = \java\lang\Long::valueOf_1(0);
        $this->validTime = \java\lang\Long::valueOf_1(0);
        $this->retries = $EMPTY_STRING;
        return $this;
    }
    public function jinit_DownloadableItem_1_HashMap($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_DownloadableItem();
        $this->id = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$ID);
        $this->basicItemId = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0()->ID);
        $this->enabled = $hashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE);
        $this->system = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$SYSTEM);
        $this->platform = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$PLATFORM);
        $this->specialName = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$SPECIAL_NAME);
        $this->version = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VERSION);
        $this->changes = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$CHANGES);
        $this->licenseFile = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$LICENSE_FILE);
        $this->file = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$FILE);
        $value = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$SIZE);
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($value))) {
            $this->size = \java\lang\Long::valueOf_1($value);
        } else {
            $this->size = \JR::box('Long', 0);
        }
        $validTime = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME);
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($validTime))) {
            $this->validTime = \java\lang\Long::valueOf_1($validTime);
        } else {
            $totalYears = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_YEARS);
            $totalMonths = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_MONTHS);
            $totalDays = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_DAYS);
            $totalHours = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_HOURS);
            $totalMinutes = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_MINUTES);
            $totalSeconds = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME_SECONDS);
            $totalTime = \org\allbinary\time\TimeUtil::getInstance_0()->getTotalTime_6($totalYears, $totalMonths, $totalDays, $totalHours, $totalMinutes, $totalSeconds);
            $this->validTime = \JR::box('Long', $totalTime);
        }
        $this->retries = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$RETRIES);
        return $this;
    }
    public function toVector_0() {
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0()));
        $values = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $values->add_1($this->getId_0());
        $values->add_1($this->basicItemId);
        $values->add_1($this->enabled);
        $values->add_1($this->getSpecialName_0());
        $values->add_1($this->getVersion_0());
        $values->add_1($this->getChanges_0());
        $values->add_1($this->getSystem_0());
        $values->add_1($this->getPlatform_0());
        $values->add_1($this->getLicenseFile_0());
        $values->add_1($this->getFile_0());
        $values->add_1(\JN::toString_0($this->getSize_0()));
        $values->add_1(\JN::toString_0($this->getValidTime_0()));
        $values->add_1($this->getRetries_0());
        $values->add_1($time);
        $values->add_1($time);
        return $values;
    }
    public function toHashMap_0() {
        $values = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$ID, $this->getId_0());
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0()->ID, $this->basicItemId);
        $values->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE, $this->enabled);
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$SYSTEM, $this->getSystem_0());
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$PLATFORM, $this->getPlatform_0());
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$SPECIAL_NAME, $this->getSpecialName_0());
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VERSION, $this->getVersion_0());
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$CHANGES, $this->getChanges_0());
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$LICENSE_FILE, $this->getLicenseFile_0());
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$FILE, $this->getFile_0());
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$SIZE, \JN::toString_0($this->getSize_0()));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$VALID_TIME, \JN::toString_0($this->getValidTime_0()));
        $values->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$RETRIES, $this->getRetries_0());
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
        $values->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED, $time);
        return $values;
    }
    public function getId_0() {
        return $this->id;
    }
    public function getSystem_0() {
        return $this->system;
    }
    public function getPlatform_0() {
        return $this->platform;
    }
    public function getSpecialName_0() {
        return $this->specialName;
    }
    public function getVersion_0() {
        return $this->version;
    }
    public function getChanges_0() {
        return $this->changes;
    }
    public function getLicenseFile_0() {
        return $this->licenseFile;
    }
    public function getFile_0() {
        return $this->file;
    }
    public function getSize_0() {
        return $this->size;
    }
    public function getValidTime_0() {
        return $this->validTime;
    }
    public function getRetries_0() {
        return $this->retries;
    }
    public function jinit_DownloadableItem_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->jinit_DownloadableItem_1_String($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_DownloadableItem_1_HashMap($a1);
        }
        return $this->jinit_DownloadableItem_1_String($a1);
    }
}

\org\allbinary\business\user\commerce\inventory\item\download\DownloadableItem::jclinit();

