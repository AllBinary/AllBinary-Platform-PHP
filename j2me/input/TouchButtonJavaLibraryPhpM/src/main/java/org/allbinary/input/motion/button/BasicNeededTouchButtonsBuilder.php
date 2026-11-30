<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class BasicNeededTouchButtonsBuilder extends \org\allbinary\input\motion\button\BaseTouchInput {
    public $logUtil = null;
    public static $jci_BasicNeededTouchButtonsBuilder = false;

    public static function jclinit() {
        if (self::$jci_BasicNeededTouchButtonsBuilder) {
            return;
        }
        self::$jci_BasicNeededTouchButtonsBuilder = true;
    }

    public function initFields_BasicNeededTouchButtonsBuilder() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_BasicNeededTouchButtonsBuilder_0() {
        $this->jinit_BaseTouchInput_0();
        $this->initFields_BasicNeededTouchButtonsBuilder();
        return $this;
    }
    public function getList_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
            $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $touchButtonLocationHelper = (new \org\allbinary\input\motion\button\TouchButtonLocationHelper())->jinit_TouchButtonLocationHelper_0();
            $basicTouchButtonCellPositionFactory = (new \org\allbinary\input\motion\button\BasicTouchButtonCellPositionFactory())->jinit_BasicTouchButtonCellPositionFactory_0();
            $commonButtons = \org\allbinary\input\motion\button\CommonButtons::getInstance_0();
            $animationInterface = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
            $UP = (new \org\allbinary\input\motion\button\TouchButton())->jinit_TouchButton_7(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->UP, $animationInterface, $animationInterface, $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->SECOND_FROM_BOTTOM_LEFT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $DOWN = (new \org\allbinary\input\motion\button\TouchButton())->jinit_TouchButton_7(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->DOWN, $animationInterface, $animationInterface, $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->BOTTOM_LEFT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $LEFT = (new \org\allbinary\input\motion\button\TouchButton())->jinit_TouchButton_7(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->LEFT, $animationInterface, $animationInterface, $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->BOTTOM_SECOND_FROM_RIGHT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $RIGHT = (new \org\allbinary\input\motion\button\TouchButton())->jinit_TouchButton_7(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->RIGHT, $animationInterface, $animationInterface, $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->BOTTOM_RIGHT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $list->add_1($UP);
            $list->add_1($DOWN);
            $list->add_1($LEFT);
            $list->add_1($RIGHT);
            return $list;
        } catch (\Throwable $jxN69393) {
            $jcN69393 = \JR::caught($jxN69393);
            if (($jcN69393 instanceof \java\lang\Exception)) {
                $e = $jcN69393;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_LIST, $e);
            return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            } else {
                throw $jxN69393;
            }
        }
    }
}

\org\allbinary\input\motion\button\BasicNeededTouchButtonsBuilder::jclinit();

