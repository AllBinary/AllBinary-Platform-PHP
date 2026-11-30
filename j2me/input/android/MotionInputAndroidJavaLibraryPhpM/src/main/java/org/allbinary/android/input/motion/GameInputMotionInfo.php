<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion;

class GameInputMotionInfo extends \java\lang\Object_ {
    public $MAX_API = 0;
    public $MAX_POINTERS = 0;
    public static $jci_GameInputMotionInfo = false;

    public static function jclinit() {
        if (self::$jci_GameInputMotionInfo) {
            return;
        }
        self::$jci_GameInputMotionInfo = true;
    }

    public function initFields_GameInputMotionInfo() {
        return $this;
    }
    public function jinit_GameInputMotionInfo_2($maxApi, $maxPointers) {
        $this->jinit_Object_0();
        $this->initFields_GameInputMotionInfo();
        $this->MAX_API = $maxApi;
        $this->MAX_POINTERS = $maxPointers;
        return $this;
    }
}

\org\allbinary\android\input\motion\GameInputMotionInfo::jclinit();

