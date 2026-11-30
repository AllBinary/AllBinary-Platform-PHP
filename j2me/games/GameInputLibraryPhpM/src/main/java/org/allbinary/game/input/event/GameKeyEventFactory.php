<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class GameKeyEventFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $TOUCH_BUTTON_SOURCE_ID = 0;
    public $MOTION_GESTURE_SOURCE_ID = 0;
    public $MAX_SOURCES = 0;
    public $ARRAY = null;
    public static $jci_GameKeyEventFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameKeyEventFactory) {
            return;
        }
        self::$jci_GameKeyEventFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_GameKeyEventFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->TOUCH_BUTTON_SOURCE_ID = 2;
        $this->MOTION_GESTURE_SOURCE_ID = 3;
        $this->MAX_SOURCES = 4;
        $this->ARRAY = \JR::newArray2($this->MAX_SOURCES, \org\allbinary\game\input\InputFactory::getInstance_0()->MAX, null);
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\input\event\GameKeyEventFactory())->jinit_GameKeyEventFactory_0();
        }
        return self::$instance;
    }
    public function jinit_GameKeyEventFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameKeyEventFactory();
        return $this;
    }
    public function init_0() {
        $nullUtil = \org\allbinary\logic\NullUtil::getInstance_0();
        $size = \org\allbinary\game\input\InputFactory::getInstance_0()->MAX;
        $index = $this->MAX_SOURCES;
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $index2 = $size;
            for (; (\JR::preInc($index2, -1, 'INT') >= 0); ) {
                $this->ARRAY[$index][$index2] = \org\allbinary\game\input\event\GameKeyEvent::createEvent_3($nullUtil->NULL_OBJECT, $index, $index2);
            }
        }
    }
    public function getInstanceForKey_2($anyType, $key) {
        $gameKeyEvent = $this->ARRAY[$anyType->getSourceId_0()][$key];
        return $gameKeyEvent;
    }
    public function getInstanceForInput_2($anyType, $input) {
        $gameKeyEvent = $this->ARRAY[$anyType->getSourceId_0()][$input->getId_0()];
        return $gameKeyEvent;
    }
}

\org\allbinary\game\input\event\GameKeyEventFactory::jclinit();

