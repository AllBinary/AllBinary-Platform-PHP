<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gyro\action;

class LeftOrientationInputToGameKeyEventAction extends \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent {
    public static $jci_LeftOrientationInputToGameKeyEventAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LeftOrientationInputToGameKeyEventAction) {
            return;
        }
        self::$jci_LeftOrientationInputToGameKeyEventAction = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_LeftOrientationInputToGameKeyEventAction() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\gyro\action\LeftOrientationInputToGameKeyEventAction())->jinit_LeftOrientationInputToGameKeyEventAction_0();
        }
        return self::$instance;
    }
    public function jinit_LeftOrientationInputToGameKeyEventAction_0() {
        $this->jinit_GameKeyCompleteMotionGestureInputEvent_3('Left Action', \org\allbinary\input\gyro\OrientationMotionGestureFactory::getInstance_0()->LEFT, \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
        $this->initFields_LeftOrientationInputToGameKeyEventAction();
        return $this;
    }
}

\org\allbinary\input\motion\gyro\action\LeftOrientationInputToGameKeyEventAction::jclinit();

