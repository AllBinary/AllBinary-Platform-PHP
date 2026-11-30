<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item\download;

class DownloadItemData extends \java\lang\Object_ {
    public static $jci_DownloadItemData = false;
    public static $NAME = 'DOWNLOADITEM_NAME';
    public static $ID = 'DOWNLOADITEM_ID';
    public static $SYSTEM = 'DOWNLOADITEM_SYSTEM';
    public static $PLATFORM = 'DOWNLOADITEM_PLATFORM';
    public static $SPECIAL_NAME = 'DOWNLOADITEM_SPECIAL_NAME';
    public static $VERSION = 'DOWNLOADITEM_VERSION';
    public static $CHANGES = 'DOWNLOADITEM_CHANGES';
    public static $LICENSE_FILE = 'DOWNLOADITEM_LICENSE_FILE';
    public static $FILE = 'DOWNLOADITEM_FILE';
    public static $EXTRA_FILES = 'DOWNLOADITEM_EXTRA_FILES';
    public static $SIZE = 'DOWNLOADITEM_SIZE';
    public static $VALID_TIME = 'DOWNLOADITEM_VALID_TIME';
    public static $VALID_TIME_YEARS = 'DOWNLOADITEM_VALID_TIME_YEAR';
    public static $VALID_TIME_MONTHS = 'DOWNLOADITEM_VALID_TIME_MONTH';
    public static $VALID_TIME_DAYS = 'DOWNLOADITEM_VALID_TIME_DAY';
    public static $VALID_TIME_HOURS = 'DOWNLOADITEM_VALID_TIME_HOUR';
    public static $VALID_TIME_MINUTES = 'DOWNLOADITEM_VALID_TIME_MINUTES';
    public static $VALID_TIME_SECONDS = 'DOWNLOADITEM_VALID_TIME_SECONDS';
    public static $RETRIES = 'DOWNLOADITEM_RETRIES';

    public static function jclinit() {
        if (self::$jci_DownloadItemData) {
            return;
        }
        self::$jci_DownloadItemData = true;
    }

    public function initFields_DownloadItemData() {
        return $this;
    }

    public function jinit_DownloadItemData_0() {
        $this->jinit_Object_0();
        $this->initFields_DownloadItemData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::jclinit();

