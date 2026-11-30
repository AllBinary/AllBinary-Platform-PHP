<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class GameStatisticsFactory extends \org\allbinary\canvas\AndroidGameStatistics {
    public $stringBuffer = null;
    public static $jci_GameStatisticsFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_GameStatisticsFactory) {
            return;
        }
        self::$jci_GameStatisticsFactory = true;
        self::$SINGLETON = (new \org\allbinary\canvas\GameStatisticsFactory())->jinit_GameStatisticsFactory_0();
    }

    public function initFields_GameStatisticsFactory() {
        $this->stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        return $this;
    }

    public function jinit_GameStatisticsFactory_0() {
        $this->jinit_AndroidGameStatistics_0();
        $this->initFields_GameStatisticsFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function add_1($string) {
        if (($this->stringBuffer->length_0() > 12000)) {
            $this->stringBuffer->delete_2(0, $this->stringBuffer->length_0());
            $this->stringBuffer->append_1('Old Stats Cleared');
        }
        $this->stringBuffer->append_1($string);
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(parent::toString_0())->append_1($this->stringBuffer->toString_0())->toString_0();
    }
}

\org\allbinary\canvas\GameStatisticsFactory::jclinit();

