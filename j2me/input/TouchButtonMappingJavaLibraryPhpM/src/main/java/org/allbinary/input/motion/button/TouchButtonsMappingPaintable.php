<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonsMappingPaintable extends \org\allbinary\graphics\paint\Paintable {
    public $logUtil = null;
    public $foregroundColor = 0;
    public $paintableTable = null;
    public $touchButtonLocationHelper = null;
    public static $jci_TouchButtonsMappingPaintable = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonsMappingPaintable) {
            return;
        }
        self::$jci_TouchButtonsMappingPaintable = true;
    }

    public function initFields_TouchButtonsMappingPaintable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->paintableTable = \JR::newArray2(0, 0, null);
        $this->touchButtonLocationHelper = (new \org\allbinary\input\motion\button\TouchButtonLocationHelper())->jinit_TouchButtonLocationHelper_0();
        return $this;
    }
    public function jinit_TouchButtonsMappingPaintable_1($basicColor) {
        $this->jinit_Paintable_0();
        $this->initFields_TouchButtonsMappingPaintable();
        $this->foregroundColor = $basicColor->intValue_0();
        $this->init_0();
        return $this;
    }
    public function init_0() {
        try {
            $this->paintableTable = $this->createPaintableTable_0();
        } catch (\Throwable $jxN69928) {
            $jcN69928 = \JR::caught($jxN69928);
            if (($jcN69928 instanceof \java\lang\Exception)) {
                $e = $jcN69928;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'updateRectangle', $e);
            } else {
                throw $jxN69928;
            }
        }
    }
    public function createPaintableTable_0() {
        $totalColumns = $this->touchButtonLocationHelper->getTotalColumns_0();
        $totalRows = $this->touchButtonLocationHelper->getTotalRows_0();
        $paintableTable = \JR::newArray2($totalColumns, $totalRows, null);
        $cellPositionFactory = \org\allbinary\graphics\CellPositionFactory::getInstance_0();
        $commonButtons = \org\allbinary\input\motion\button\CommonButtons::getInstance_0();
        $index = \JR::i32($totalColumns - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $rowIndex = \JR::i32($totalRows - 1);
            for (; ($rowIndex >= 0); $rowIndex = \JR::i32($rowIndex - 1)) {
                $this->paintableTable[$index][$rowIndex] = \org\allbinary\input\motion\button\TouchButton::createButton_6(\org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0()->NONE, \org\allbinary\input\motion\button\TouchButtonBlankResource::getInstance_0(), $commonButtons->NORMAL_BUTTON, $cellPositionFactory->getInstanceColRow_2($index, $rowIndex), $this->touchButtonLocationHelper->getColumnsRemainderHalf_0(), $this->touchButtonLocationHelper->getRowsRemainderHalf_0());
            }
        }
        return $paintableTable;
    }
    public function paint_1($graphics) {
        $totalColumns = $this->touchButtonLocationHelper->getTotalColumns_0();
        $totalRows = $this->touchButtonLocationHelper->getTotalRows_0();
        $index = \JR::i32($totalColumns - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $rowIndex = \JR::i32($totalRows - 1);
            for (; ($rowIndex >= 0); $rowIndex = \JR::i32($rowIndex - 1)) {
                $this->paintableTable[$index][$rowIndex]->paint_1($graphics);
            }
        }
    }
}

\org\allbinary\input\motion\button\TouchButtonsMappingPaintable::jclinit();

