<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\time;

class TimeData extends \java\lang\Object_ {
    public $NAME = null;
    public $START = null;
    public $END = null;
    public static $jci_TimeData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TimeData) {
            return;
        }
        self::$jci_TimeData = true;
        self::$instance = (new \org\allbinary\business\time\TimeData())->jinit_TimeData_0();
    }

    public function initFields_TimeData() {
        $this->NAME = 'TIME_NAME';
        $this->START = 'TIME_START';
        $this->END = 'TIME_END';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TimeData_0() {
        $this->jinit_Object_0();
        $this->initFields_TimeData();
        return $this;
    }
}

\org\allbinary\business\time\TimeData::jclinit();

