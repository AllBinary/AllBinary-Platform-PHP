<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameEventHandlerUtil extends \java\lang\Object_ {
    public static $jci_GameEventHandlerUtil = false;

    public static function jclinit() {
        if (self::$jci_GameEventHandlerUtil) {
            return;
        }
        self::$jci_GameEventHandlerUtil = true;
    }

    public function initFields_GameEventHandlerUtil() {
        return $this;
    }

    public function jinit_GameEventHandlerUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GameEventHandlerUtil();
        return $this;
    }
    public static function removeAllListeners_0() {
        \org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::getInstance_0()->removeAllListeners_0();
        \org\allbinary\game\input\event\GameKeyEventHandler::getInstance_0()->removeAllListeners_0();
        \org\allbinary\android\input\motion\GameInputMotionEventProcessorFactory::getInstance_0()->addListener_0();
    }
}

\org\allbinary\game\displayable\canvas\GameEventHandlerUtil::jclinit();

