<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\trackball\action;

class LeftTrackballInputToGameKeyEventAction extends \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent {
    public static $jci_LeftTrackballInputToGameKeyEventAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LeftTrackballInputToGameKeyEventAction) {
            return;
        }
        self::$jci_LeftTrackballInputToGameKeyEventAction = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_LeftTrackballInputToGameKeyEventAction() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\trackball\action\LeftTrackballInputToGameKeyEventAction())->jinit_LeftTrackballInputToGameKeyEventAction_0();
        }
        return self::$instance;
    }
    public function jinit_LeftTrackballInputToGameKeyEventAction_0() {
        $this->jinit_GameKeyCompleteMotionGestureInputEvent_3('Left Action', \org\allbinary\input\motion\gesture\TrackballMotionGestureFactory::getInstance_0()->LEFT, \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
        $this->initFields_LeftTrackballInputToGameKeyEventAction();
        return $this;
    }
}

\org\allbinary\input\motion\trackball\action\LeftTrackballInputToGameKeyEventAction::jclinit();

