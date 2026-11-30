<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion\api1;

class GameInputMotionInfoAPI1 extends \org\allbinary\android\input\motion\GameInputMotionInfo {
    public static $jci_GameInputMotionInfoAPI1 = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameInputMotionInfoAPI1) {
            return;
        }
        self::$jci_GameInputMotionInfoAPI1 = true;
        self::$instance = (new \org\allbinary\android\input\motion\api1\GameInputMotionInfoAPI1())->jinit_GameInputMotionInfoAPI1_0();
    }

    public function initFields_GameInputMotionInfoAPI1() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GameInputMotionInfoAPI1_0() {
        $this->jinit_GameInputMotionInfo_2(4, 1);
        $this->initFields_GameInputMotionInfoAPI1();
        return $this;
    }
}

\org\allbinary\android\input\motion\api1\GameInputMotionInfoAPI1::jclinit();

