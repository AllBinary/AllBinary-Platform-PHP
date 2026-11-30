<?php
// Generated Code Do Not Modify
namespace org\allbinary\input;

class DirectionalAnalogLocationInputProcessor extends \org\allbinary\android\input\motion\AnalogLocationInputProcessor implements \org\allbinary\game\input\GameKeyEventSourceInterface {
    public $logUtil = null;
    public $inputProcessorArray = null;
    public $gameKeyFactory = null;
    public $leftGameKeyEvent = null;
    public $rightGameKeyEvent = null;
    public $upGameKeyEvent = null;
    public $downGameKeyEvent = null;
    public $leftTriggerGameKeyEvent = null;
    public $rightTriggerGameKeyEvent = null;
    public static $jci_DirectionalAnalogLocationInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_DirectionalAnalogLocationInputProcessor) {
            return;
        }
        self::$jci_DirectionalAnalogLocationInputProcessor = true;
    }

    public function initFields_DirectionalAnalogLocationInputProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->gameKeyFactory = \org\allbinary\game\input\GameKeyFactory::getInstance_0();
        $this->leftGameKeyEvent = \org\allbinary\game\input\event\GameKeyEvent::$NONE;
        $this->rightGameKeyEvent = \org\allbinary\game\input\event\GameKeyEvent::$NONE;
        $this->upGameKeyEvent = \org\allbinary\game\input\event\GameKeyEvent::$NONE;
        $this->downGameKeyEvent = \org\allbinary\game\input\event\GameKeyEvent::$NONE;
        $this->leftTriggerGameKeyEvent = \org\allbinary\game\input\event\GameKeyEvent::$NONE;
        $this->rightTriggerGameKeyEvent = \org\allbinary\game\input\event\GameKeyEvent::$NONE;
        return $this;
    }
    public function jinit_DirectionalAnalogLocationInputProcessor_1($inputProcessorArray) {
        $this->jinit_AnalogLocationInputProcessor_0();
        $this->initFields_DirectionalAnalogLocationInputProcessor();
        $this->inputProcessorArray = $inputProcessorArray;
        try {
            $this->leftGameKeyEvent = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0()->getInstanceForInput_2($this, $this->gameKeyFactory->LEFT);
            $this->rightGameKeyEvent = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0()->getInstanceForInput_2($this, $this->gameKeyFactory->RIGHT);
            $this->upGameKeyEvent = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0()->getInstanceForInput_2($this, $this->gameKeyFactory->UP);
            $this->downGameKeyEvent = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0()->getInstanceForInput_2($this, $this->gameKeyFactory->DOWN);
            $this->leftTriggerGameKeyEvent = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0()->getInstanceForInput_2($this, $this->gameKeyFactory->KEY_NUM0);
            $this->rightTriggerGameKeyEvent = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0()->getInstanceForInput_2($this, $this->gameKeyFactory->KEY_NUM5);
        } catch (\Throwable $jxN70164) {
            $jcN70164 = \JR::caught($jxN70164);
            if (($jcN70164 instanceof \java\lang\Exception)) {
                $e = $jcN70164;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN70164;
            }
        }
        return $this;
    }
    public function process_2($allbinaryLayerManager, $analogLocationInput) {
        try {
            $customGPoint = null;
            $customGPoint = $analogLocationInput->getCustomGPoint_0();
            $x = $customGPoint->getX_0();
            $y = $customGPoint->getY_0();
            $leftTrigger = $analogLocationInput->getLeftTrigger_0();
            $rightTrigger = $analogLocationInput->getRightTrigger_0();
            if (($x < 0)) {
                $this->inputProcessorArray[$this->leftGameKeyEvent->getKey_0()]->processAnalog_3($allbinaryLayerManager, $this->leftGameKeyEvent, $x);
            } else if (($x > 0)) {
                $this->inputProcessorArray[$this->rightGameKeyEvent->getKey_0()]->processAnalog_3($allbinaryLayerManager, $this->rightGameKeyEvent, $x);
            }
            if (($y < 0)) {
                $this->inputProcessorArray[$this->downGameKeyEvent->getKey_0()]->processAnalog_3($allbinaryLayerManager, $this->downGameKeyEvent, $y);
            } else if (($y > 0)) {
                $this->inputProcessorArray[$this->upGameKeyEvent->getKey_0()]->processAnalog_3($allbinaryLayerManager, $this->upGameKeyEvent, $y);
            }
            if (($leftTrigger > 0)) {
                $this->inputProcessorArray[$this->leftTriggerGameKeyEvent->getKey_0()]->processAnalog_3($allbinaryLayerManager, $this->leftTriggerGameKeyEvent, $leftTrigger);
            }
            if (($rightTrigger > 0)) {
                $this->inputProcessorArray[$this->rightTriggerGameKeyEvent->getKey_0()]->processAnalog_3($allbinaryLayerManager, $this->rightTriggerGameKeyEvent, $rightTrigger);
            }
        } catch (\Throwable $jxN70787) {
            $jcN70787 = \JR::caught($jxN70787);
            if (($jcN70787 instanceof \java\lang\Exception)) {
                $e = $jcN70787;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4('Unable to process analog input', $this, $commonStrings->PROCESS, $e);
            } else {
                throw $jxN70787;
            }
        }
    }
    public function getSourceId_0() {
        return 0;
    }
}

\org\allbinary\input\DirectionalAnalogLocationInputProcessor::jclinit();

