<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class FormInputProcessor extends \org\allbinary\game\input\InputProcessor {
    public $logUtil = null;
    public $commonStrings = null;
    public $gameKeyEventFactory = null;
    public $downKeyEventHandler = null;
    public $upGameKeyEventHandler = null;
    public $inputFactory = null;
    public $platformKeyFactory = null;
    public $allBinaryGameCanvas = null;
    public static $jci_FormInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_FormInputProcessor) {
            return;
        }
        self::$jci_FormInputProcessor = true;
    }

    public function initFields_FormInputProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->gameKeyEventFactory = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0();
        $this->downKeyEventHandler = \org\allbinary\game\input\event\DownKeyEventHandler::getInstance_0();
        $this->upGameKeyEventHandler = \org\allbinary\game\input\event\UpGameKeyEventHandler::getInstance_0();
        $this->inputFactory = \org\allbinary\game\input\InputFactory::getInstance_0();
        $this->platformKeyFactory = \org\allbinary\game\input\PlatformKeyFactory::getInstance_0();
        return $this;
    }
    public function jinit_FormInputProcessor_1($allBinaryGameCanvas) {
        $this->jinit_InputProcessor_0();
        $this->initFields_FormInputProcessor();
        $this->allBinaryGameCanvas = $allBinaryGameCanvas;
        return $this;
    }
    public function keyPressedByDevice_2($keyCode, $deviceId) {
        try {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->inputFactory->KEY_CODE_LABEL)->appendint_1($keyCode)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->inputFactory->DEVICE_ID_LABEL)->appendint_1($deviceId)->toString_0(), $this, $this->gameInputStrings->KEY_PRESSED);
            $input = $this->inputFactory->getInstanceById_1($keyCode);
            $gameKeyEvent = $this->gameKeyEventFactory->getInstanceForInput_2($this->allBinaryGameCanvas, $input);
            $this->downKeyEventHandler->fireEventForGameKeyEvent_1($gameKeyEvent);
        } catch (\Throwable $jxN83893) {
            $jcN83893 = \JR::caught($jxN83893);
            if (($jcN83893 instanceof \java\lang\Exception)) {
                $e = $jcN83893;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->ADD_KEY_EVENT, $e);
            } else {
                throw $jxN83893;
            }
        }
    }
    public function keyReleasedByDevice_3($canvas, $keyCode, $deviceId) {
        try {
            $input = $this->inputFactory->getInstanceById_1($keyCode);
            if ($this->platformKeyFactory->isEnter_1($input)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->inputFactory->KEY_CODE_LABEL)->appendint_1($keyCode)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->inputFactory->DEVICE_ID_LABEL)->appendint_1($deviceId)->toString_0(), $this, $this->gameInputStrings->KEY_RELEASED);
                $gameKey = \org\allbinary\game\input\GameKeyFactory::getInstance_0()->KEY_NUM0;
                $gameKeyEventSourceInterface = $canvas;
                $gameKeyEvent = $this->gameKeyEventFactory->getInstanceForInput_2($gameKeyEventSourceInterface, $gameKey);
                $this->upGameKeyEventHandler->fireEvent_1($gameKeyEvent);
                $this->upGameKeyEventHandler->getInstanceForDevice_1($deviceId)->fireEvent_1($gameKeyEvent);
            }
        } catch (\Throwable $jxN84461) {
            $jcN84461 = \JR::caught($jxN84461);
            if (($jcN84461 instanceof \java\lang\Exception)) {
                $e = $jcN84461;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->ADD_KEY_EVENT, $e);
            } else {
                throw $jxN84461;
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\FormInputProcessor::jclinit();

