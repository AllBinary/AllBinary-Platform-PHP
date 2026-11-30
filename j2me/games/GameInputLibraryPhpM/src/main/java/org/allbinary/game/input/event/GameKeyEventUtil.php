<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class GameKeyEventUtil extends \java\lang\Object_ {
    public static $jci_GameKeyEventUtil = false;

    public static function jclinit() {
        if (self::$jci_GameKeyEventUtil) {
            return;
        }
        self::$jci_GameKeyEventUtil = true;
    }

    public function initFields_GameKeyEventUtil() {
        return $this;
    }
    public function jinit_GameKeyEventUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GameKeyEventUtil();
        return $this;
    }
    public static function getKey_1($anyType) {
        $gameKeyEvent = $anyType;
        return $gameKeyEvent->getKey_0();
    }
}

\org\allbinary\game\input\event\GameKeyEventUtil::jclinit();

