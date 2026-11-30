<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class GameStatisticsFactory extends \org\allbinary\canvas\BaseGameStatistics {
    public static $jci_GameStatisticsFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameStatisticsFactory) {
            return;
        }
        self::$jci_GameStatisticsFactory = true;
        self::$instance = (new \org\allbinary\canvas\GameStatisticsFactory())->jinit_GameStatisticsFactory_0();
    }

    public function initFields_GameStatisticsFactory() {
        return $this;
    }

    public function jinit_GameStatisticsFactory_0() {
        $this->jinit_BaseGameStatistics_0();
        $this->initFields_GameStatisticsFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function add_1($string) {
    }
    public function toString_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\canvas\GameStatisticsFactory::jclinit();

