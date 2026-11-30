<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class MotionEventFactory extends \java\lang\Object_ implements \org\allbinary\logic\util\event\AllBinaryEventObjectFactoryInterface {
    public $source = null;
    public $id = 0;
    public static $jci_MotionEventFactory = false;
    public static $index = 0;

    public static function jclinit() {
        if (self::$jci_MotionEventFactory) {
            return;
        }
        self::$jci_MotionEventFactory = true;
    }

    public function initFields_MotionEventFactory() {
        return $this;
    }
    public function jinit_MotionEventFactory_2($source, $id) {
        $this->jinit_Object_0();
        $this->initFields_MotionEventFactory();
        $this->source = $source;
        $this->id = $id;
        self::$index = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->LAST_MOTION->getId_0();
        return $this;
    }
    public function getInstance_0() {
        $inputFactory = \org\allbinary\game\input\InputFactory::getInstance_0();
        $input = $inputFactory->getInstanceById_1(\JR::postInc(self::$index, +1, 'INT'));
        if ((\JR::same($input, $inputFactory->NO_INPUT))) {
            return (new \org\allbinary\input\motion\gesture\observer\MotionGestureEvent())->jinit_MotionGestureEvent_3($this->source, $this->id, \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->NO_MOTION);
        } else {
            return (new \org\allbinary\input\motion\gesture\observer\MotionGestureEvent())->jinit_MotionGestureEvent_3($this->source, $this->id, $input);
        }
    }
}

\org\allbinary\input\motion\gesture\observer\MotionEventFactory::jclinit();

