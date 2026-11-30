<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameCanvasInputProcessor extends \org\allbinary\game\input\InputProcessor {
    public $logUtil = null;
    public $allBinaryGameCanvas = null;
    public $downGameKeyEventHandler = null;
    public $upGameKeyEventHandler = null;
    public $downKeyEventHandler = null;
    public $smallIntegerSingletonFactory = null;
    public $inputToGameKeyMapping = null;
    public $NONE = null;
    public $gameKeyEventFactory = null;
    public static $jci_GameCanvasInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_GameCanvasInputProcessor) {
            return;
        }
        self::$jci_GameCanvasInputProcessor = true;
    }

    public function initFields_GameCanvasInputProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->downGameKeyEventHandler = \org\allbinary\game\input\event\DownGameKeyEventHandler::getInstance_0();
        $this->upGameKeyEventHandler = \org\allbinary\game\input\event\UpGameKeyEventHandler::getInstance_0();
        $this->downKeyEventHandler = \org\allbinary\game\input\event\DownKeyEventHandler::getInstance_0();
        $this->smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $this->inputToGameKeyMapping = \org\allbinary\game\input\PlatformInputMappingFactory::getInstance_0()->getPersistentInputMappingInstance_0()->getInputMapping_0();
        $this->NONE = \org\allbinary\game\input\GameKeyFactory::getInstance_0()->NONE;
        $this->gameKeyEventFactory = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0();
        return $this;
    }
    public function jinit_GameCanvasInputProcessor_1($allBinaryGameCanvas) {
        $this->jinit_InputProcessor_0();
        $this->initFields_GameCanvasInputProcessor();
        $this->allBinaryGameCanvas = $allBinaryGameCanvas;
        $this->inputToGameKeyMapping->init_1($this->allBinaryGameCanvas);
        return $this;
    }
    public function keyPressedByDevice_2($keyCode, $deviceId) {
        try {
            $gameKey = $this->inputToGameKeyMapping->getInstanceForCanvas_2($this->allBinaryGameCanvas, $keyCode);
            if (($gameKey !== $this->NONE)) {
                $gameKeyEvent = $this->gameKeyEventFactory->getInstanceForInput_2($this->allBinaryGameCanvas, $gameKey);
                $this->downGameKeyEventHandler->fireEvent_1($gameKeyEvent);
                $this->downGameKeyEventHandler->getInstanceForDevice_1($deviceId)->fireEvent_1($gameKeyEvent);
            } else {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->gameInputStrings->NO_KEY)->appendint_1($keyCode)->toString_0(), $this, $this->gameInputStrings->ADD_KEY_EVENT);
            }
            $keyCodeAsInteger = $this->smallIntegerSingletonFactory->getAtNoThrow_1($keyCode);
            $this->downKeyEventHandler->fireEventI_1($keyCodeAsInteger);
            $this->downKeyEventHandler->getInstanceForDevice_1($deviceId)->fireEventI_1($keyCodeAsInteger);
        } catch (\Throwable $jxN83863) {
            $jcN83863 = \JR::caught($jxN83863);
            if (($jcN83863 instanceof \java\lang\Exception)) {
                $e = $jcN83863;
            $this->logUtil->put_4('Key Event Error', $this, $this->gameInputStrings->ADD_KEY_EVENT, $e);
            } else {
                throw $jxN83863;
            }
        }
    }
    public function keyReleasedByDevice_3($canvas, $keyCode, $deviceId) {
        $this->removeGameKeyEvent_4($canvas, $keyCode, $deviceId, false);
    }
    public function removeGameKeyEvent_4($canvas, $keyCode, $deviceId, $repeated) {
        try {
            $gameKey = $this->inputToGameKeyMapping->getInstanceForCanvas_2($canvas, $keyCode);
            if (($gameKey !== $this->NONE)) {
                $gameKeyEventSourceInterface = $canvas;
                $gameKeyEvent = $this->gameKeyEventFactory->getInstanceForInput_2($gameKeyEventSourceInterface, $gameKey);
                $this->upGameKeyEventHandler->fireEvent_1($gameKeyEvent);
                $this->upGameKeyEventHandler->getInstanceForDevice_1($deviceId)->fireEvent_1($gameKeyEvent);
            } else {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->gameInputStrings->NO_KEY)->appendint_1($keyCode)->toString_0(), $this, $this->gameInputStrings->REMOVE_KEY_EVENT);
            }
        } catch (\Throwable $jxN84754) {
            $jcN84754 = \JR::caught($jxN84754);
            if (($jcN84754 instanceof \java\lang\Exception)) {
                $e = $jcN84754;
            $this->logUtil->put_4('Key Event Error', $this, $this->gameInputStrings->REMOVE_KEY_EVENT, $e);
            } else {
                throw $jxN84754;
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\GameCanvasInputProcessor::jclinit();

