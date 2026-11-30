<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class BasicTouchButtonCellPositionFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $TOP_RIGHT = null;
    public $TOP_LEFT = null;
    public $SECOND_FROM_TOP_LEFT = null;
    public $SECOND_FROM_TOP_RIGHT = null;
    public $TOP_SECOND_FROM_LEFT = null;
    public $TOP_SECOND_FROM_RIGHT = null;
    public $BOTTOM_RIGHT = null;
    public $BOTTOM_SECOND_FROM_RIGHT = null;
    public $SECOND_FROM_BOTTOM_RIGHT = null;
    public $THIRD_FROM_BOTTOM_RIGHT = null;
    public $FOURTH_FROM_BOTTOM_RIGHT = null;
    public $SECOND_FROM_BOTTOM_SECOND_FROM_RIGHT = null;
    public $SECOND_FROM_BOTTOM_THIRD_FROM_RIGHT = null;
    public $SECOND_FROM_BOTTOM_FOURTH_FROM_RIGHT = null;
    public $BOTTOM_THIRD_FROM_RIGHT = null;
    public $BOTTOM_FOURTH_FROM_RIGHT = null;
    public $BOTTOM_SECOND_FROM_LEFT = null;
    public $SECOND_FROM_BOTTOM_LEFT = null;
    public $THIRD_FROM_BOTTOM_LEFT = null;
    public $BOTTOM_LEFT = null;
    public $SECOND_FROM_BOTTOM_SECOND_FROM_LEFT = null;
    public static $jci_BasicTouchButtonCellPositionFactory = false;

    public static function jclinit() {
        if (self::$jci_BasicTouchButtonCellPositionFactory) {
            return;
        }
        self::$jci_BasicTouchButtonCellPositionFactory = true;
    }

    public function initFields_BasicTouchButtonCellPositionFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_BasicTouchButtonCellPositionFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicTouchButtonCellPositionFactory();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $touchButtonLocationHelper = (new \org\allbinary\input\motion\button\TouchButtonLocationHelper())->jinit_TouchButtonLocationHelper_0();
        $cellPositionFactory = \org\allbinary\graphics\CellPositionFactory::getInstance_0();
        $cellPositionFactory->init_2($touchButtonLocationHelper->getTotalColumns_0(), $touchButtonLocationHelper->getTotalRows_0());
        $this->TOP_LEFT = $cellPositionFactory->getInstanceColRow_2(0, 0);
        $this->TOP_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 1), 0);
        $this->BOTTOM_LEFT = $cellPositionFactory->getInstanceColRow_2(0, \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 1));
        $this->BOTTOM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 1), \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 1));
        $this->BOTTOM_SECOND_FROM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 2), \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 1));
        $this->SECOND_FROM_BOTTOM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 1), \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 2));
        $this->SECOND_FROM_BOTTOM_SECOND_FROM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 2), \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 2));
        $this->BOTTOM_SECOND_FROM_LEFT = $cellPositionFactory->getInstanceColRow_2(1, \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 1));
        $this->SECOND_FROM_BOTTOM_LEFT = $cellPositionFactory->getInstanceColRow_2(0, \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 2));
        $this->SECOND_FROM_BOTTOM_SECOND_FROM_LEFT = $cellPositionFactory->getInstanceColRow_2(1, \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 2));
        if (($touchButtonLocationHelper->getTotalRows_0() > 2)) {
            $this->SECOND_FROM_TOP_LEFT = $cellPositionFactory->getInstanceColRow_2(0, 1);
            $this->SECOND_FROM_TOP_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 1), 1);
        } else {
            $this->SECOND_FROM_TOP_LEFT = $cellPositionFactory->NONE;
            $this->SECOND_FROM_TOP_RIGHT = $cellPositionFactory->NONE;
        }
        if (($touchButtonLocationHelper->getTotalRows_0() >= 4)) {
            $this->THIRD_FROM_BOTTOM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 1), \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 3));
            $this->FOURTH_FROM_BOTTOM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 1), \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 4));
            $this->THIRD_FROM_BOTTOM_LEFT = $cellPositionFactory->getInstanceColRow_2(0, \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 3));
        } else {
            $this->THIRD_FROM_BOTTOM_RIGHT = $cellPositionFactory->NONE;
            $this->FOURTH_FROM_BOTTOM_RIGHT = $cellPositionFactory->NONE;
            $this->THIRD_FROM_BOTTOM_LEFT = $cellPositionFactory->NONE;
        }
        if (($touchButtonLocationHelper->getTotalColumns_0() >= 4)) {
            $this->SECOND_FROM_BOTTOM_THIRD_FROM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 3), \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 2));
            $this->SECOND_FROM_BOTTOM_FOURTH_FROM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 4), \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 2));
            $this->BOTTOM_THIRD_FROM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 3), \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 1));
            $this->BOTTOM_FOURTH_FROM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 4), \JR::i32($touchButtonLocationHelper->getTotalRows_0() - 1));
            $this->TOP_SECOND_FROM_LEFT = $cellPositionFactory->getInstanceColRow_2(1, 0);
            $this->TOP_SECOND_FROM_RIGHT = $cellPositionFactory->getInstanceColRow_2(\JR::i32($touchButtonLocationHelper->getTotalColumns_0() - 2), 0);
        } else {
            $this->SECOND_FROM_BOTTOM_THIRD_FROM_RIGHT = $cellPositionFactory->NONE;
            $this->SECOND_FROM_BOTTOM_FOURTH_FROM_RIGHT = $cellPositionFactory->NONE;
            $this->BOTTOM_THIRD_FROM_RIGHT = $cellPositionFactory->NONE;
            $this->BOTTOM_FOURTH_FROM_RIGHT = $cellPositionFactory->NONE;
            $this->TOP_SECOND_FROM_LEFT = $cellPositionFactory->NONE;
            $this->TOP_SECOND_FROM_RIGHT = $cellPositionFactory->NONE;
        }
        return $this;
    }
}

\org\allbinary\input\motion\button\BasicTouchButtonCellPositionFactory::jclinit();

