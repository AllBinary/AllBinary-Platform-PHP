<?php
// Generated Code Do Not Modify
namespace org\allbinary\persistance;

class PlatformRecordIdUtil extends \java\lang\Object_ {
    public $PLATFORM_SHORT_NAME = null;
    public static $jci_PlatformRecordIdUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PlatformRecordIdUtil) {
            return;
        }
        self::$jci_PlatformRecordIdUtil = true;
        self::$instance = (new \org\allbinary\persistance\PlatformRecordIdUtil())->jinit_PlatformRecordIdUtil_0();
    }

    public function initFields_PlatformRecordIdUtil() {
        $this->PLATFORM_SHORT_NAME = 'HTML';
        return $this;
    }

    public function jinit_PlatformRecordIdUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PlatformRecordIdUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getRecordId_2($abeClientInformation, $baseRecordId) {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($abeClientInformation->toShortString_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->UNDERSCORE)->append_1($this->PLATFORM_SHORT_NAME)->append_1($baseRecordId)->toString_0();
    }
}

\org\allbinary\persistance\PlatformRecordIdUtil::jclinit();

