<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\trackball\action;

class UpTrackballInputToGameKeyEventAction extends \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent {
    public static $jci_UpTrackballInputToGameKeyEventAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_UpTrackballInputToGameKeyEventAction) {
            return;
        }
        self::$jci_UpTrackballInputToGameKeyEventAction = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_UpTrackballInputToGameKeyEventAction() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\trackball\action\UpTrackballInputToGameKeyEventAction())->jinit_UpTrackballInputToGameKeyEventAction_0();
        }
        return self::$instance;
    }
    public function jinit_UpTrackballInputToGameKeyEventAction_0() {
        $this->jinit_GameKeyCompleteMotionGestureInputEvent_3('Up Action', \org\allbinary\input\motion\gesture\TrackballMotionGestureFactory::getInstance_0()->UP, \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
        $this->initFields_UpTrackballInputToGameKeyEventAction();
        return $this;
    }
}

\org\allbinary\input\motion\trackball\action\UpTrackballInputToGameKeyEventAction::jclinit();

