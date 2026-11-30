<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class CancelTouchButtonInputFactory extends \java\lang\Object_ {
    public $cancelInputArray = null;
    public static $jci_CancelTouchButtonInputFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CancelTouchButtonInputFactory) {
            return;
        }
        self::$jci_CancelTouchButtonInputFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_CancelTouchButtonInputFactory() {
        $this->cancelInputArray = \JR::newArray(\org\allbinary\game\input\InputFactory::getInstance_0()->MAX, null);
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\button\CancelTouchButtonInputFactory())->jinit_CancelTouchButtonInputFactory_0();
        }
        return self::$instance;
    }
    public function jinit_CancelTouchButtonInputFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CancelTouchButtonInputFactory();
        $basicTouchInputFactory = \org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0();
        $index = \JR::i32(\count($this->cancelInputArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->cancelInputArray[$index] = $basicTouchInputFactory->NONE;
        }
        $this->cancelInputArray[$basicTouchInputFactory->UP->getSourceId_0()] = $basicTouchInputFactory->DOWN;
        $this->cancelInputArray[$basicTouchInputFactory->DOWN->getSourceId_0()] = $basicTouchInputFactory->UP;
        $this->cancelInputArray[$basicTouchInputFactory->LEFT->getSourceId_0()] = $basicTouchInputFactory->RIGHT;
        $this->cancelInputArray[$basicTouchInputFactory->RIGHT->getSourceId_0()] = $basicTouchInputFactory->LEFT;
        return $this;
    }
    public function getCancel_1($touchButtonInput) {
        return $this->cancelInputArray[$touchButtonInput->getSourceId_0()];
    }
}

\org\allbinary\input\motion\button\CancelTouchButtonInputFactory::jclinit();

