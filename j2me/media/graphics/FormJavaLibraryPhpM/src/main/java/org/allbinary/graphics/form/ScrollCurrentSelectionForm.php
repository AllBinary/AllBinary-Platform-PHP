<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ScrollCurrentSelectionForm extends \org\allbinary\graphics\form\ScrollSelectionForm implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $moveForSmallScreen = false;
    public $updateMyFontProcessor = null;
    public $myFontProcessor = null;
    public $processor = null;
    public $preItemIndexDx = null;
    public $dx = 0;
    public $dy = 0;
    public $maxWidth = 0;
    public static $jci_ScrollCurrentSelectionForm = false;

    public static function jclinit() {
        if (self::$jci_ScrollCurrentSelectionForm) {
            return;
        }
        self::$jci_ScrollCurrentSelectionForm = true;
    }

    public function initFields_ScrollCurrentSelectionForm() {
        $this->updateMyFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->myFontProcessor = $this->updateMyFontProcessor;
        $this->processor = \org\allbinary\canvas\Processor::getInstance_0();
        $this->preItemIndexDx = \org\allbinary\graphics\form\ItemIndexDx::getInstance_0();
        $this->maxWidth = 0;
        return $this;
    }
    public function jinit_ScrollCurrentSelectionForm_8($title, $items, $formPaintableFactory, $border, $adjustedExtraBorder, $moveForSmallScreen, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ScrollSelectionForm_7($title, $items, $formPaintableFactory, $border, $adjustedExtraBorder, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_ScrollCurrentSelectionForm();
        $this->moveForSmallScreen = $moveForSmallScreen;
        return $this;
    }
    public function init_2($rectangle, $formType) {
        parent::init_2($rectangle, $formType);
        $formTypeFactory = \org\allbinary\graphics\form\FormTypeFactory::getInstance_0();
        if ((\JR::same($formType, $formTypeFactory->TEMP_HORIZONTAL_FORM))) {
            $this->processor = (new \org\allbinary\graphics\form\TempHorizontalFormProcessor())->jinit_TempHorizontalFormProcessor_1($this);
            $this->preItemIndexDx = (new \org\allbinary\graphics\form\TempHorizontalItemIndexDx())->jinit_TempHorizontalItemIndexDx_1($this);
        } else if ((\JR::same($formType, $formTypeFactory->HORIZONTAL_FORM))) {
            $this->processor = (new \org\allbinary\graphics\form\HorizontalFormProcessor())->jinit_HorizontalFormProcessor_1($this);
            $this->preItemIndexDx = (new \org\allbinary\graphics\form\HorizontalItemIndexDx())->jinit_HorizontalItemIndexDx_1($this);
        } else if ((\JR::same($formType, $formTypeFactory->VERTICAL_CENTER_FORM))) {
            $this->processor = (new \org\allbinary\graphics\form\VerticalFormProcessor())->jinit_VerticalFormProcessor_1($this);
            $this->preItemIndexDx = (new \org\allbinary\graphics\form\VerticalItemIndexDx())->jinit_VerticalItemIndexDx_1($this);
        } else if ((\JR::same($formType, $formTypeFactory->NULL_FORM_TYPE))) {
        } else {
            $this->logUtil->putF_3($formTypeFactory->UNK, $this, $this->commonStrings->INIT);
        }
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function updateMeasurement_1($graphics) {
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function processTempHorizontalForm_0() {
        $this->dx = \JR::arith('PLUS', \JR::arith('MINUS', $this->x, 30), (\JR::shr($this->rectangle->getWidth_0(), 1)));
        $this->dy = $this->y;
    }
    public function processHorizontalForm_0() {
        $size = $this->size_0();
        $totalWidth = 0;
        $item = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $this->get_1($index);
            $totalWidth = \JR::i32($totalWidth + \JR::arith('PLUS', $item->getMinimumWidth_0(), $this->border));
        }
        $this->dx = \JR::arith('MINUS', \JR::arith('PLUS', $this->x, (\JR::shr($this->rectangle->getWidth_0(), 1))), (\JR::shr($totalWidth, 1)));
        $this->dy = \JR::arith('PLUS', $this->y, (\JR::shr($this->rectangle->getHeight_0(), 1)));
        if ($this->moveForSmallScreen) {
            $maxTitleHeight = 175;
            if (($this->dy < $maxTitleHeight)) {
                $this->dy = $maxTitleHeight;
            }
        }
    }
    public function processVerticalForm_0() {
        $totalHeight = 0;
        $size = $this->size_0();
        $item2 = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item2 = $this->get_1($index);
            if (($this->maxWidth < $item2->getMinimumWidth_0())) {
                $this->maxWidth = $item2->getMinimumWidth_0();
            }
            $totalHeight = \JR::i32($totalHeight + \JR::arith('PLUS', $item2->getMinimumHeight_0(), $this->border));
        }
        $this->dx = (\JR::idiv((\JR::i32($this->rectangle->getWidth_0() - $this->maxWidth)), 2));
        if (($this->size_0() > 0)) {
            $this->dy = \JR::arith('PLUS', $this->y, (\JR::idiv((\JR::i32($this->rectangle->getHeight_0() - $totalHeight)), 2)));
            if ($this->moveForSmallScreen) {
                $maxTitleHeight = 175;
                if (($this->dy < $maxTitleHeight)) {
                    $this->dy = $maxTitleHeight;
                }
            }
        } else {
            $this->dy = $this->y;
        }
    }
    public function getXTempHorizontalForm_4($index, $item, $dx, $dy) {
        return $this->getDiffX_1($item);
    }
    public function getXHorizontalForm_4($index, $item, $dx, $dy) {
        return 0;
    }
    public function getXVerticalForm_4($index, $item, $dx, $dy) {
        return \JR::arith('PLUS', $this->getDiffX_1($item), $this->halfBorder);
    }
    public function getDiffX_1($item) {
        return (\JR::shr((\JR::i32($this->maxWidth - $item->getMinimumWidth_0())), 1));
    }
    public function getDx_0() {
        return $this->dx;
    }
    public function getDy_0() {
        return $this->dy;
    }
    public function paint_1($graphics) {
        try {
            $this->processor->process_0();
            $delta = 0;
            $deltaX = $this->getDx_0();
            $deltaY = $this->getDy_0();
            $size = $this->size_0();
            $formTypeFactory = \org\allbinary\graphics\form\FormTypeFactory::getInstance_0();
            $item = null;
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $item = $this->get_1($index);
                $diffX = $this->preItemIndexDx->getDx_4($index, $item, $this->dx, $this->dy);
                if (($index == $this->getSelectedIndex_0())) {
                    $delta = $this->paintItem_5($graphics, $index, $item, \JR::i32($deltaX + $diffX), $deltaY);
                    $this->paintable->paint_4($graphics, $index, \JR::i32($deltaX + $diffX), $deltaY);
                } else {
                    $delta = $this->paintUnselectedItem_5($graphics, $index, $item, \JR::i32($deltaX + $diffX), $deltaY);
                    $this->paintable->paint_4($graphics, $index, \JR::i32($deltaX + $diffX), $deltaY);
                }
                if ((\JR::same($this->formType, $formTypeFactory->TEMP_HORIZONTAL_FORM))) {
                } else if ((\JR::same($this->formType, $formTypeFactory->HORIZONTAL_FORM))) {
                    $deltaX = $delta;
                } else if ((\JR::same($this->formType, $formTypeFactory->VERTICAL_CENTER_FORM))) {
                    $deltaY = $delta;
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($formTypeFactory->UNK));
                }
            }
        } catch (\Throwable $jxN76866) {
            $jcN76866 = \JR::caught($jxN76866);
            if (($jcN76866 instanceof \java\lang\Exception)) {
                $e = $jcN76866;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->canvasStrings->PAINT, $e);
            } else {
                throw $jxN76866;
            }
        }
    }
}

\org\allbinary\graphics\form\ScrollCurrentSelectionForm::jclinit();

