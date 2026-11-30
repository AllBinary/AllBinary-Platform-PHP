<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\touch\action;

class RightTouchInputToGameKeyEventAction extends \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent {
    public static $jci_RightTouchInputToGameKeyEventAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RightTouchInputToGameKeyEventAction) {
            return;
        }
        self::$jci_RightTouchInputToGameKeyEventAction = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_RightTouchInputToGameKeyEventAction() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\touch\action\RightTouchInputToGameKeyEventAction())->jinit_RightTouchInputToGameKeyEventAction_0();
        }
        return self::$instance;
    }
    public function jinit_RightTouchInputToGameKeyEventAction_0() {
        $this->jinit_GameKeyCompleteMotionGestureInputEvent_3('Right Action', \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->RIGHT, \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
        $this->initFields_RightTouchInputToGameKeyEventAction();
        return $this;
    }
}

\org\allbinary\input\motion\touch\action\RightTouchInputToGameKeyEventAction::jclinit();

