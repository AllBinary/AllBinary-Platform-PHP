<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class PreGameScrollSelectionTouchButtonsBuilder extends \org\allbinary\input\motion\button\BaseTouchInput {
    public $logUtil = null;
    public static $jci_PreGameScrollSelectionTouchButtonsBuilder = false;

    public static function jclinit() {
        if (self::$jci_PreGameScrollSelectionTouchButtonsBuilder) {
            return;
        }
        self::$jci_PreGameScrollSelectionTouchButtonsBuilder = true;
    }

    public function initFields_PreGameScrollSelectionTouchButtonsBuilder() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_PreGameScrollSelectionTouchButtonsBuilder_0() {
        $this->jinit_BaseTouchInput_0();
        $this->initFields_PreGameScrollSelectionTouchButtonsBuilder();
        return $this;
    }
    public function getList_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->GET_LIST);
            $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $touchButtonLocationHelper = (new \org\allbinary\input\motion\button\TouchButtonLocationHelper())->jinit_TouchButtonLocationHelper_0();
            $commonButtons = \org\allbinary\input\motion\button\CommonButtons::getInstance_0();
            $basicTouchButtonCellPositionFactory = (new \org\allbinary\input\motion\button\BasicTouchButtonCellPositionFactory())->jinit_BasicTouchButtonCellPositionFactory_0();
            $LEFT = \org\allbinary\input\motion\button\TouchButton::createButton_6(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->LEFT, \org\allbinary\input\motion\button\TouchButtonStrafeLeftResource::getInstance_0(), $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->TOP_LEFT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $RIGHT = \org\allbinary\input\motion\button\TouchButton::createButton_6(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->RIGHT, \org\allbinary\input\motion\button\TouchButtonStrafeRightResource::getInstance_0(), $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->TOP_RIGHT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $START = \org\allbinary\input\motion\button\TouchButton::createButton_6(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->SPECIAL_BUTTON_FIVE, \org\allbinary\input\motion\button\TouchButtonStartResource::getInstance_0(), $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->BOTTOM_RIGHT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
            $list->add_1($LEFT);
            $list->add_1($RIGHT);
            $list->add_1($START);
            return $list;
        } catch (\Throwable $jxN69206) {
            $jcN69206 = \JR::caught($jxN69206);
            if (($jcN69206 instanceof \java\lang\Exception)) {
                $e = $jcN69206;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_LIST, $e);
            return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            } else {
                throw $jxN69206;
            }
        }
    }
}

\org\allbinary\input\motion\button\PreGameScrollSelectionTouchButtonsBuilder::jclinit();

