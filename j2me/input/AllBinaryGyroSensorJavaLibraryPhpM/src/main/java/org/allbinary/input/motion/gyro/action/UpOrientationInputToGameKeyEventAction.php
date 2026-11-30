<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gyro\action;

class UpOrientationInputToGameKeyEventAction extends \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent {
    public static $jci_UpOrientationInputToGameKeyEventAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_UpOrientationInputToGameKeyEventAction) {
            return;
        }
        self::$jci_UpOrientationInputToGameKeyEventAction = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_UpOrientationInputToGameKeyEventAction() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\gyro\action\UpOrientationInputToGameKeyEventAction())->jinit_UpOrientationInputToGameKeyEventAction_0();
        }
        return self::$instance;
    }
    public function jinit_UpOrientationInputToGameKeyEventAction_0() {
        $this->jinit_GameKeyCompleteMotionGestureInputEvent_3('Up Action', \org\allbinary\input\gyro\OrientationMotionGestureFactory::getInstance_0()->UP, \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
        $this->initFields_UpOrientationInputToGameKeyEventAction();
        return $this;
    }
}

\org\allbinary\input\motion\gyro\action\UpOrientationInputToGameKeyEventAction::jclinit();

