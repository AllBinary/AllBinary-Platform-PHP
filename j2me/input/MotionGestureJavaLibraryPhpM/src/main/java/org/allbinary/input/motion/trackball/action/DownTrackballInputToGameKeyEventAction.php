<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\trackball\action;

class DownTrackballInputToGameKeyEventAction extends \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent {
    public static $jci_DownTrackballInputToGameKeyEventAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DownTrackballInputToGameKeyEventAction) {
            return;
        }
        self::$jci_DownTrackballInputToGameKeyEventAction = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_DownTrackballInputToGameKeyEventAction() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\trackball\action\DownTrackballInputToGameKeyEventAction())->jinit_DownTrackballInputToGameKeyEventAction_0();
        }
        return self::$instance;
    }
    public function jinit_DownTrackballInputToGameKeyEventAction_0() {
        $this->jinit_GameKeyCompleteMotionGestureInputEvent_3('Down Action', \org\allbinary\input\motion\gesture\TrackballMotionGestureFactory::getInstance_0()->DOWN, \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
        $this->initFields_DownTrackballInputToGameKeyEventAction();
        return $this;
    }
}

\org\allbinary\input\motion\trackball\action\DownTrackballInputToGameKeyEventAction::jclinit();

