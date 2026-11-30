<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\touch\action;

class LeftTouchInputToGameKeyEventAction extends \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent {
    public static $jci_LeftTouchInputToGameKeyEventAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LeftTouchInputToGameKeyEventAction) {
            return;
        }
        self::$jci_LeftTouchInputToGameKeyEventAction = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_LeftTouchInputToGameKeyEventAction() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\touch\action\LeftTouchInputToGameKeyEventAction())->jinit_LeftTouchInputToGameKeyEventAction_0();
        }
        return self::$instance;
    }
    public function jinit_LeftTouchInputToGameKeyEventAction_0() {
        $this->jinit_GameKeyCompleteMotionGestureInputEvent_3('Left Action', \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->LEFT, \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
        $this->initFields_LeftTouchInputToGameKeyEventAction();
        return $this;
    }
}

\org\allbinary\input\motion\touch\action\LeftTouchInputToGameKeyEventAction::jclinit();

