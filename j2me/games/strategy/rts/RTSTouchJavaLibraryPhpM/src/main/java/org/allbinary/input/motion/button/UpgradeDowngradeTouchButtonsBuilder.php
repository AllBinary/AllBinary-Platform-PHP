<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class UpgradeDowngradeTouchButtonsBuilder extends \org\allbinary\input\motion\button\BaseTouchInput {
    public $logUtil = null;
    public static $jci_UpgradeDowngradeTouchButtonsBuilder = false;

    public static function jclinit() {
        if (self::$jci_UpgradeDowngradeTouchButtonsBuilder) {
            return;
        }
        self::$jci_UpgradeDowngradeTouchButtonsBuilder = true;
    }

    public function initFields_UpgradeDowngradeTouchButtonsBuilder() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_UpgradeDowngradeTouchButtonsBuilder_0() {
        $this->jinit_BaseTouchInput_0();
        $this->initFields_UpgradeDowngradeTouchButtonsBuilder();
        return $this;
    }
    public function getList_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
            $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $touchButtonLocationHelper = (new \org\allbinary\input\motion\button\TouchButtonLocationHelper())->jinit_TouchButtonLocationHelper_0();
            $cellPositionFactory = \org\allbinary\graphics\CellPositionFactory::getInstance_0();
            $basicTouchButtonCellPositionFactory = (new \org\allbinary\input\motion\button\BasicTouchButtonCellPositionFactory())->jinit_BasicTouchButtonCellPositionFactory_0();
            if (((!\JR::same($basicTouchButtonCellPositionFactory->SECOND_FROM_TOP_LEFT, $cellPositionFactory->NONE)) && (!\JR::same($basicTouchButtonCellPositionFactory->SECOND_FROM_TOP_RIGHT, $cellPositionFactory->NONE)))) {
                $commonButtons = \org\allbinary\input\motion\button\CommonButtons::getInstance_0();
                $UP = \org\allbinary\input\motion\button\TouchButton::createButton_6(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->SPECIAL_BUTTON_TWO, \org\allbinary\game\input\resource\TouchButtonUpgradeResource::getInstance_0(), $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->SECOND_FROM_TOP_LEFT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
                $DOWN = \org\allbinary\input\motion\button\TouchButton::createButton_6(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->SPECIAL_BUTTON_ONE, \org\allbinary\game\input\resource\TouchButtonDowngradeResource::getInstance_0(), $commonButtons->NORMAL_BUTTON, $basicTouchButtonCellPositionFactory->SECOND_FROM_TOP_RIGHT, $touchButtonLocationHelper->getColumnsRemainderHalf_0(), $touchButtonLocationHelper->getRowsRemainderHalf_0());
                $list->add_1($UP);
                $list->add_1($DOWN);
            }
            return $list;
        } catch (\Throwable $jxN69356) {
            $jcN69356 = \JR::caught($jxN69356);
            if (($jcN69356 instanceof \java\lang\Exception)) {
                $e = $jcN69356;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
            } else {
                throw $jxN69356;
            }
        }
    }
}

\org\allbinary\input\motion\button\UpgradeDowngradeTouchButtonsBuilder::jclinit();

