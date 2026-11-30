<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class MultipleScrollSelectionHorizontalForm extends \org\allbinary\graphics\form\ScrollSelectionForm implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $rectPaintable = null;
    public $multipleScrollSelectionHorizontalFormTypeItemIndexPaintable = null;
    public $backgroundColor = 0;
    public $myFontProcessor = null;
    public $logged = false;
    public $fontHeight = 0;
    public static $jci_MultipleScrollSelectionHorizontalForm = false;

    public static function jclinit() {
        if (self::$jci_MultipleScrollSelectionHorizontalForm) {
            return;
        }
        self::$jci_MultipleScrollSelectionHorizontalForm = true;
    }

    public function initFields_MultipleScrollSelectionHorizontalForm() {
        $this->rectPaintable = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        $this->multipleScrollSelectionHorizontalFormTypeItemIndexPaintable = \org\allbinary\graphics\form\ItemIndexPaintable::getInstance_0();
        $this->backgroundColor = \JV::intValue_0(\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->TRANSPARENT_GREY);
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->logged = false;
        $this->fontHeight = 0;
        return $this;
    }
    public static function createForm_7($title, $items, $rectangle, $formType, $border, $backgroundBasicColor, $foregroundBasicColor) {
        $scrollSelectionForm = (new \org\allbinary\graphics\form\MultipleScrollSelectionHorizontalForm())->jinit_MultipleScrollSelectionHorizontalForm_6($title, $items, \org\allbinary\graphics\form\ItemPaintableFactory::getInstance_0(), $border, $backgroundBasicColor, $foregroundBasicColor);
        $scrollSelectionForm->init_2($rectangle, $formType);
        return $scrollSelectionForm;
    }
    public function jinit_MultipleScrollSelectionHorizontalForm_6($title, $items, $formPaintableFactory, $border, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ScrollSelectionForm_7($title, $items, $formPaintableFactory, $border, 3, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_MultipleScrollSelectionHorizontalForm();
        if ((\org\allbinary\J2MEUtil::isJ2ME_0() || \org\allbinary\J2MEUtil::isHTML_0())) {
        } else {
            $this->rectPaintable = (new \org\allbinary\graphics\form\MultipleScrollSelectionFormRectPaintable())->jinit_MultipleScrollSelectionFormRectPaintable_1($this);
        }
        return $this;
    }
    public function fillRect_1($graphics) {
        $graphics->setColor_1($this->backgroundColor);
        $graphics->fillRect_4($this->x, $this->y, $this->rectangle->getWidth_0(), $this->rectangle->getHeight_0());
    }
    public function init_2($rectangle, $formType) {
        parent::init_2($rectangle, $formType);
        $formTypeFactory = \org\allbinary\graphics\form\FormTypeFactory::getInstance_0();
        if ((\JR::same($formType, $formTypeFactory->HORIZONTAL_FORM))) {
            $this->multipleScrollSelectionHorizontalFormTypeItemIndexPaintable = (new \org\allbinary\graphics\form\MultipleScrollSelectionFormHorizontalPaintable())->jinit_MultipleScrollSelectionFormHorizontalPaintable_1($this);
        } else if ((\JR::same($formType, $formTypeFactory->VERTICAL_CENTER_FORM))) {
            $this->multipleScrollSelectionHorizontalFormTypeItemIndexPaintable = (new \org\allbinary\graphics\form\MultipleScrollSelectionFormVerticalPaintable())->jinit_MultipleScrollSelectionFormVerticalPaintable_1($this);
        } else if ((\JR::same($formType, $formTypeFactory->NULL_FORM_TYPE))) {
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($formTypeFactory->UNK));
        }
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->fontHeight = $font->getHeight_0();
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function paintHorizontal_5($graphics, $index, $item, $dx, $dy) {
        $dx2 = \JR::arith('PLUS', $this->paintItem_5($graphics, $index, $item, $dx, $dy), $this->border);
        $this->paintable->paint_4($graphics, $index, $dx, $dy);
        $dx = $dx2;
        return $dx;
    }
    public function paintVertical_5($graphics, $index, $item, $dx, $dy) {
        $this->paintItem_5($graphics, $index, $item, $dx, $dy);
        $this->paintable->paint_4($graphics, $index, $dx, $dy);
        return $dx;
    }
    public function getStartIndex_0() {
        return $this->getSelectedIndex_0();
    }
    public function paint_1($graphics) {
        try {
            $this->myFontProcessor->process_1($graphics);
            $start = $this->getStartIndex_0();
            $size = $this->size_0();
            $dx = $this->x;
            $dy = $this->y;
            $this->rectPaintable->paint_1($graphics);
            $graphics->drawString_4($this->getTitle_0(), $this->x, \JR::arith('MINUS', $this->y, $this->fontHeight), 0);
            $item = null;
            $index = $start;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $item = $this->get_1($index);
                if (($dx >= $this->rectangle->getMaxX_0())) {
                    if ($this->logged) {
                    } else {
                        $this->logged = true;
                        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('painting beyond maxx: ')->appendint_1($this->rectangle->getMaxX_0())->toString_0(), $this, $this->canvasStrings->PAINT);
                    }
                }
                $dx = $this->multipleScrollSelectionHorizontalFormTypeItemIndexPaintable->paint_5($graphics, $index, $item, $dx, $dy);
            }
        } catch (\Throwable $jxN77210) {
            $jcN77210 = \JR::caught($jxN77210);
            if (($jcN77210 instanceof \java\lang\Exception)) {
                $e = $jcN77210;
            \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->commonStrings->EXCEPTION, $this, $this->canvasStrings->PAINT);
            } else {
                throw $jxN77210;
            }
        }
    }
}

\org\allbinary\graphics\form\MultipleScrollSelectionHorizontalForm::jclinit();

