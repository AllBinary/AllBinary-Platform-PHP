<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\api3;

class VirtualKeyboardAPI3 extends \org\allbinary\android\input\VirtualKeyboard implements \org\allbinary\input\event\VirtualKeyboardEventListenerInterface {
    public $virtualKeyboard = false;
    public $activity = null;
    public $showVirtualKeyboardRunnable = null;
    public $hideVirtualKeyboardRunnable = null;
    public static $jci_VirtualKeyboardAPI3 = false;
    public static $MAX_API = 0;
    public static $MIN_API = 3;

    public static function jclinit() {
        if (self::$jci_VirtualKeyboardAPI3) {
            return;
        }
        self::$jci_VirtualKeyboardAPI3 = true;
        self::$MAX_API = \java\lang\Integer::$MAX_VALUE;
    }

    public function initFields_VirtualKeyboardAPI3() {
        return $this;
    }
    public function jinit_VirtualKeyboardAPI3_1($activity) {
        $this->jinit_VirtualKeyboard_0();
        $this->initFields_VirtualKeyboardAPI3();
        $this->activity = $activity;
        $this->showVirtualKeyboardRunnable = (new \org\allbinary\android\input\api3\ShowVirtualKeyboardRunnable())->jinit_ShowVirtualKeyboardRunnable_1($this->activity);
        $this->hideVirtualKeyboardRunnable = (new \org\allbinary\android\input\api3\HideVirtualKeyboardRunnable())->jinit_HideVirtualKeyboardRunnable_1($this->activity);
        $virtualKeyboardEventHandler = \org\allbinary\input\event\VirtualKeyboardEventHandler::getInstance_0();
        $virtualKeyboardEventHandler->removeAllListeners_0();
        $virtualKeyboardEventHandler->addListenerInterface_1($this);
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onVirtualKeyboardEvent_1($virtualKeyboardEvent) {
        $isShow = $virtualKeyboardEvent->getSource_0();
        if (\JN::booleanValue_0($isShow)) {
            $this->showVirtualKeyboard_0();
        } else {
            $this->hideVirtualKeyboard_0();
        }
    }
    public function forceHide_0() {
        $this->hideVirtualKeyboard_0();
    }
    public function hide_0() {
        if ($this->virtualKeyboard) {
            $this->forceHide_0();
        }
    }
    public function showVirtualKeyboard_0() {
        $this->activity->runOnUiThread_1($this->showVirtualKeyboardRunnable);
        $this->virtualKeyboard = true;
    }
    public function hideVirtualKeyboard_0() {
        $this->activity->runOnUiThread_1($this->hideVirtualKeyboardRunnable);
        $this->virtualKeyboard = false;
    }
}

\org\allbinary\android\input\api3\VirtualKeyboardAPI3::jclinit();

