<?php
// Generated Code Do Not Modify
namespace org\allbinary\time;

class TimeStampUtil extends \java\lang\Object_ {
    public static $jci_TimeStampUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TimeStampUtil) {
            return;
        }
        self::$jci_TimeStampUtil = true;
        self::$instance = (new \org\allbinary\time\TimeStampUtil())->jinit_TimeStampUtil_0();
    }

    public function initFields_TimeStampUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TimeStampUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_TimeStampUtil();
        return $this;
    }
    public function getAsString_0() {
        $calendar = \java\util\Calendar::getInstance_0();
        $date = $calendar->getTime_0();
        return $date->toString_0();
    }
}

\org\allbinary\time\TimeStampUtil::jclinit();

