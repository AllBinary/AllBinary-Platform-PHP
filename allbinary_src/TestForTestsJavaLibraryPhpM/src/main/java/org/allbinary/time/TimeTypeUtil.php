<?php
// Generated Code Do Not Modify
namespace org\allbinary\time;

class TimeTypeUtil extends \java\lang\Object_ {
    public $NIGHT = null;
    public $DAY = null;
    public static $jci_TimeTypeUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TimeTypeUtil) {
            return;
        }
        self::$jci_TimeTypeUtil = true;
        self::$instance = (new \org\allbinary\time\TimeTypeUtil())->jinit_TimeTypeUtil_0();
    }

    public function initFields_TimeTypeUtil() {
        $this->NIGHT = 'Night';
        $this->DAY = 'Day';
        return $this;
    }

    public function jinit_TimeTypeUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_TimeTypeUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isNight_0() {
        $hoursOfDay = $this->getHourOfDay_0();
        return (($hoursOfDay < 6) || ($hoursOfDay > 18));
    }
    public function getHourOfDay_0() {
        $calendar = \java\util\Calendar::getInstance_0();
        return $calendar->get_1(\java\util\Calendar::$HOUR_OF_DAY);
    }
    public function getNightOrDay_0() {
        return ($this->isNight_0() ? $this->NIGHT : $this->DAY);
    }
    public function getHourOfDay_1($timeInMillis) {
        $calendar = \java\util\Calendar::getInstance_0();
        $calendar->setTimeInMillis_1($timeInMillis);
        return $calendar->get_1(\java\util\Calendar::$HOUR_OF_DAY);
    }
    public function isNight_1($timeInMillis) {
        $hoursOfDay = $this->getHourOfDay_1($timeInMillis);
        return (($hoursOfDay < 6) || ($hoursOfDay > 18));
    }
    public function getNightOrDay_1($timeInMillis) {
        return ($this->isNight_1($timeInMillis) ? $this->NIGHT : $this->DAY);
    }
}

\org\allbinary\time\TimeTypeUtil::jclinit();

