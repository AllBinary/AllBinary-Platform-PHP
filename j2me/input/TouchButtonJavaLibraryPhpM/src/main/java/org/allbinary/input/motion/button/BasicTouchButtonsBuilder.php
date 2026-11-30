<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class BasicTouchButtonsBuilder extends \org\allbinary\input\motion\button\BaseTouchInput {
    public $logUtil = null;
    public static $jci_BasicTouchButtonsBuilder = false;

    public static function jclinit() {
        if (self::$jci_BasicTouchButtonsBuilder) {
            return;
        }
        self::$jci_BasicTouchButtonsBuilder = true;
    }

    public function initFields_BasicTouchButtonsBuilder() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_BasicTouchButtonsBuilder_0() {
        $this->jinit_BaseTouchInput_0();
        $this->initFields_BasicTouchButtonsBuilder();
        return $this;
    }
    public function getList_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
            $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $commonButtons = \org\allbinary\input\motion\button\CommonButtons::getInstance_0();
            $touchButtonLocationHelper = (new \org\allbinary\input\motion\button\TouchButtonLocationHelper())->jinit_TouchButtonLocationHelper_0();
            $basicTouchButtonCellPositionFactory = (new \org\allbinary\input\motion\button\BasicTouchButtonCellPositionFactory())->jinit_BasicTouchButtonCellPositionFactory_0();
            $UP = \org\allbinary\input\motion\button\TouchButton::createButton_6(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->UP, \org\allbinary\input\motion\button\TouchButtonUpResource::getInstance_0(), $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->SECOND_FROM_BOTTOM_LEFT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $DOWN = \org\allbinary\input\motion\button\TouchButton::createButton_6(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->DOWN, \org\allbinary\input\motion\button\TouchButtonDownResource::getInstance_0(), $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->BOTTOM_LEFT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $LEFT = \org\allbinary\input\motion\button\TouchButton::createButton_6(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->SPECIAL_BUTTON_FOUR, \org\allbinary\input\motion\button\TouchButtonTurnLeftResource::getInstance_0(), $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->BOTTOM_SECOND_FROM_RIGHT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $RIGHT = \org\allbinary\input\motion\button\TouchButton::createButton_6(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->SPECIAL_BUTTON_THREE, \org\allbinary\input\motion\button\TouchButtonTurnRightResource::getInstance_0(), $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->BOTTOM_RIGHT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $list->add_1($UP);
            $list->add_1($LEFT);
            $list->add_1($RIGHT);
            $list->add_1($DOWN);
            return $list;
        } catch (\Throwable $jxN69239) {
            $jcN69239 = \JR::caught($jxN69239);
            if (($jcN69239 instanceof \java\lang\Exception)) {
                $e = $jcN69239;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_LIST, $e);
            return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            } else {
                throw $jxN69239;
            }
        }
    }
}

\org\allbinary\input\motion\button\BasicTouchButtonsBuilder::jclinit();

