<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion\api5;

class GameInputMotionInfoAPI5 extends \org\allbinary\android\input\motion\GameInputMotionInfo {
    public static $jci_GameInputMotionInfoAPI5 = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameInputMotionInfoAPI5) {
            return;
        }
        self::$jci_GameInputMotionInfoAPI5 = true;
        self::$instance = (new \org\allbinary\android\input\motion\api5\GameInputMotionInfoAPI5())->jinit_GameInputMotionInfoAPI5_0();
    }

    public function initFields_GameInputMotionInfoAPI5() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GameInputMotionInfoAPI5_0() {
        $this->jinit_GameInputMotionInfo_2(\java\lang\Integer::$MAX_VALUE, 10);
        $this->initFields_GameInputMotionInfoAPI5();
        return $this;
    }
}

\org\allbinary\android\input\motion\api5\GameInputMotionInfoAPI5::jclinit();

