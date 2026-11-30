<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class ResolveCompleteMotionGestureListener extends \java\lang\Object_ implements \org\allbinary\input\motion\gesture\observer\CompleteMotionGestureListenerInterface {
    public $logUtil = null;
    public static $jci_ResolveCompleteMotionGestureListener = false;

    public static function jclinit() {
        if (self::$jci_ResolveCompleteMotionGestureListener) {
            return;
        }
        self::$jci_ResolveCompleteMotionGestureListener = true;
    }

    public function initFields_ResolveCompleteMotionGestureListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ResolveCompleteMotionGestureListener_0() {
        $this->jinit_Object_0();
        $this->initFields_ResolveCompleteMotionGestureListener();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3('MotionGesture to CompleteMotionGesture Reciever', $this, $commonStrings->CONSTRUCTOR);
        \org\allbinary\game\input\CompleteMotionGestureInputEventHandler::getInstance_0()->addListener_1((new \org\allbinary\game\input\motion\action\GameKeyFromMotionGestureEventListener())->jinit_GameKeyFromMotionGestureEventListener_0());
        return $this;
    }
    public function onMotionGestureCompleted_1($list) {
        $configuration = \org\allbinary\input\motion\gesture\configuration\MotionGestureConfigurationFactory::getInstance_0();
        $commandActionsList = $configuration->getAssociateCommandActionsList_0();
        $size = $commandActionsList->size_0();
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $association = $commandActionsList->objectArray[$index];
            if (($association->isMotionGestureArrayEquals_1($list) == true)) {
                $completeMotionGestureInputEvent = $association->getCommandAction_0();
                \org\allbinary\game\input\CompleteMotionGestureInputEventHandler::getInstance_0()->fireEvent_1($completeMotionGestureInputEvent);
                break;
            }
        }
    }
}

\org\allbinary\input\motion\gesture\observer\ResolveCompleteMotionGestureListener::jclinit();

