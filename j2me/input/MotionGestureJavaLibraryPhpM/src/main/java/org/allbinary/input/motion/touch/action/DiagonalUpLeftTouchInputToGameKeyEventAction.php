<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\touch\action;

class DiagonalUpLeftTouchInputToGameKeyEventAction extends \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent {
    public static $jci_DiagonalUpLeftTouchInputToGameKeyEventAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DiagonalUpLeftTouchInputToGameKeyEventAction) {
            return;
        }
        self::$jci_DiagonalUpLeftTouchInputToGameKeyEventAction = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_DiagonalUpLeftTouchInputToGameKeyEventAction() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\touch\action\DiagonalUpLeftTouchInputToGameKeyEventAction())->jinit_DiagonalUpLeftTouchInputToGameKeyEventAction_0();
        }
        return self::$instance;
    }
    public function jinit_DiagonalUpLeftTouchInputToGameKeyEventAction_0() {
        $this->jinit_GameKeyCompleteMotionGestureInputEvent_3('Diagonal Up Left Action', \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->DIAGONAL_UP_LEFT, \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
        $this->initFields_DiagonalUpLeftTouchInputToGameKeyEventAction();
        return $this;
    }
}

\org\allbinary\input\motion\touch\action\DiagonalUpLeftTouchInputToGameKeyEventAction::jclinit();

