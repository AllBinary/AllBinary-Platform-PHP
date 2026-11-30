<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\touch\action;

class UpTouchInputToGameKeyEventAction extends \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent {
    public static $jci_UpTouchInputToGameKeyEventAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_UpTouchInputToGameKeyEventAction) {
            return;
        }
        self::$jci_UpTouchInputToGameKeyEventAction = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_UpTouchInputToGameKeyEventAction() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\touch\action\UpTouchInputToGameKeyEventAction())->jinit_UpTouchInputToGameKeyEventAction_0();
        }
        return self::$instance;
    }
    public function jinit_UpTouchInputToGameKeyEventAction_0() {
        $this->jinit_GameKeyCompleteMotionGestureInputEvent_3('Up Action', \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->UP, \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
        $this->initFields_UpTouchInputToGameKeyEventAction();
        return $this;
    }
}

\org\allbinary\input\motion\touch\action\UpTouchInputToGameKeyEventAction::jclinit();

