<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\touch\action;

class ReleaseTouchInputToGameKeyEventAction extends \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent {
    public $NONE = null;
    public static $jci_ReleaseTouchInputToGameKeyEventAction = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ReleaseTouchInputToGameKeyEventAction) {
            return;
        }
        self::$jci_ReleaseTouchInputToGameKeyEventAction = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_ReleaseTouchInputToGameKeyEventAction() {
        $this->NONE = \org\allbinary\game\input\GameKeyFactory::getInstance_0()->NONE;
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\touch\action\ReleaseTouchInputToGameKeyEventAction())->jinit_ReleaseTouchInputToGameKeyEventAction_0();
        }
        return self::$instance;
    }
    public function jinit_ReleaseTouchInputToGameKeyEventAction_0() {
        $this->jinit_GameKeyCompleteMotionGestureInputEvent_3('Release Action', \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->RELEASED, \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0());
        $this->initFields_ReleaseTouchInputToGameKeyEventAction();
        try {
            $this->setGameKey_1($this->NONE);
            $this->setGameKeyEvent_1(\org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0()->getInstanceForInput_2($this, $this->NONE));
        } catch (\Throwable $jxN68238) {
            $jcN68238 = \JR::caught($jxN68238);
            if (($jcN68238 instanceof \java\lang\Exception)) {
                $e = $jcN68238;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN68238;
            }
        }
        return $this;
    }
    public function update_0() {
    }
}

\org\allbinary\input\motion\touch\action\ReleaseTouchInputToGameKeyEventAction::jclinit();

