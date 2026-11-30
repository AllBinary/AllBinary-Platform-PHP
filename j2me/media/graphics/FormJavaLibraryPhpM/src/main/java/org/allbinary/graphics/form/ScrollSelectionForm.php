<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class ScrollSelectionForm extends \org\allbinary\graphics\form\PaintableForm {
    public $rectangleCollisionUtil = null;
    public $border = 0;
    public $halfBorder = 0;
    public $buttonBasicColor = null;
    public $scrollSelectionFormFormTypeItemIndexPaintable = null;
    public $formTypeItemIndexDx = null;
    public $paintable = null;
    public $adjustedExtraBorder = 0;
    public static $jci_ScrollSelectionForm = false;
    public static $NULL_SCROLL_SELECTION_FORM = null;
    public static $NULL_SCROLL_SELECTION_HORIZONTAL_FORM = null;
    public static $INSIDE_FORM = ' inside form';
    public static $IS_IN_FORM = 'isInForm';
    public static $GET_SELECTED_INDEX = 'getSelectedIndexForPoint';

    public static function jclinit() {
        if (self::$jci_ScrollSelectionForm) {
            return;
        }
        self::$jci_ScrollSelectionForm = true;
        self::$NULL_SCROLL_SELECTION_FORM = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
        self::$NULL_SCROLL_SELECTION_HORIZONTAL_FORM = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_ScrollSelectionForm() {
        $this->rectangleCollisionUtil = \org\allbinary\math\RectangleCollisionUtil::getInstance_0();
        $this->scrollSelectionFormFormTypeItemIndexPaintable = \org\allbinary\graphics\form\ItemIndexPaintable::getInstance_0();
        $this->formTypeItemIndexDx = \org\allbinary\graphics\form\ItemIndexDx::getInstance_0();
        $this->paintable = \org\allbinary\graphics\form\ItemPaintableFactory::getInstance_0();
        return $this;
    }
    public static function createForm_6($title, $items, $formPaintableFactory, $border, $backgroundBasicColor, $foregroundBasicColor) {
        try {
            if ((\JR::same($formPaintableFactory, \org\allbinary\graphics\form\ItemPaintableFactory::getInstance_0()))) {
                return (new \org\allbinary\graphics\form\ScrollSelectionForm())->jinit_ScrollSelectionForm_7($title, $items, $formPaintableFactory, $border, -3, $backgroundBasicColor, $foregroundBasicColor);
            } else {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
                $logUtil->putF_3($commonStrings->EXCEPTION, $logUtil, $commonStrings->EXCEPTION);
                return \org\allbinary\graphics\form\PaintableForm::getNullPaintableForm_0();
            }
        } catch (\Throwable $jxN80205) {
            $jcN80205 = \JR::caught($jxN80205);
            if (($jcN80205 instanceof \java\lang\Exception)) {
                $e = $jcN80205;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $logUtil->put_4($commonStrings->EXCEPTION, $logUtil, $commonStrings->EXCEPTION, $e);
            return \org\allbinary\graphics\form\PaintableForm::getNullPaintableForm_0();
            } else {
                throw $jxN80205;
            }
        }
    }
    public static function getNullScrollSelectionForm_0() {
        if ((\JR::same(self::$NULL_SCROLL_SELECTION_FORM, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_SCROLL_SELECTION_FORM = \org\allbinary\graphics\form\ScrollSelectionForm::createForm_6(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \JR::newArray(0, null), \org\allbinary\graphics\form\ItemPaintableFactory::getInstance_0(), 0, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        }
        return self::$NULL_SCROLL_SELECTION_FORM;
    }
    public static function getNullScrollSelectionFormHorizontal_0() {
        if ((\JR::same(self::$NULL_SCROLL_SELECTION_HORIZONTAL_FORM, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_SCROLL_SELECTION_HORIZONTAL_FORM = \org\allbinary\graphics\form\ScrollSelectionForm::createForm_6(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \JR::newArray(0, null), \org\allbinary\graphics\form\ItemPaintableFactory::getInstance_0(), 0, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        }
        return self::$NULL_SCROLL_SELECTION_HORIZONTAL_FORM;
    }
    public function jinit_ScrollSelectionForm_7($title, $items, $formPaintableFactory, $border, $adjustedExtraBorder, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_PaintableForm_4($title, $items, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_ScrollSelectionForm();
        $this->adjustedExtraBorder = $adjustedExtraBorder;
        $this->buttonBasicColor = $foregroundBasicColor;
        $this->border = $border;
        $this->halfBorder = (\JR::shr($border, 1));
        $this->paintable = $formPaintableFactory->getInstanceItemPaintable_1($this);
        return $this;
    }
    public function init_2($rectangle, $formType) {
        parent::init_2($rectangle, $formType);
        $formTypeFactory = \org\allbinary\graphics\form\FormTypeFactory::getInstance_0();
        if ((\JR::same($formType, $formTypeFactory->HORIZONTAL_FORM))) {
            $this->scrollSelectionFormFormTypeItemIndexPaintable = (new \org\allbinary\graphics\form\ScrollSelectionFormHorizontalPaintable())->jinit_ScrollSelectionFormHorizontalPaintable_1($this);
            $this->formTypeItemIndexDx = (new \org\allbinary\graphics\form\ScrollSelectionFormHorizontalDx())->jinit_ScrollSelectionFormHorizontalDx_1($this);
        } else if ((\JR::same($formType, $formTypeFactory->VERTICAL_CENTER_FORM))) {
            $this->scrollSelectionFormFormTypeItemIndexPaintable = (new \org\allbinary\graphics\form\ScrollSelectionFormVerticalPaintable())->jinit_ScrollSelectionFormVerticalPaintable_1($this);
            $this->formTypeItemIndexDx = (new \org\allbinary\graphics\form\ScrollSelectionFormVericalDx())->jinit_ScrollSelectionFormVericalDx_1($this);
        } else if ((\JR::same($formType, $formTypeFactory->TEMP_HORIZONTAL_FORM))) {
            $this->scrollSelectionFormFormTypeItemIndexPaintable = (new \org\allbinary\graphics\form\ScrollSelectionFormTempHorizontalPaintable())->jinit_ScrollSelectionFormTempHorizontalPaintable_1($this);
            $this->formTypeItemIndexDx = (new \org\allbinary\graphics\form\ScrollSelectionFormTempHorizontalDx())->jinit_ScrollSelectionFormTempHorizontalDx_1($this);
        } else if ((\JR::same($formType, $formTypeFactory->NULL_FORM_TYPE))) {
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($formTypeFactory->UNK));
        }
    }
    public function paintItemHorizontal_5($graphics, $index, $item, $x, $y) {
        $width = $item->getMinimumWidth_0();
        return \JR::i32(\JR::i32($x + $width) + $this->border);
    }
    public function paintItemVertical_5($graphics, $index, $item, $x, $y) {
        $height = $item->getMinimumHeight_0();
        return \JR::i32(\JR::i32($y + $height) + $this->border);
    }
    public function paintItemTempHorizontal_5($graphics, $index, $item, $x, $y) {
        return 0;
    }
    public function getSelectedIndexForPointHorizontalDx_4($index, $item, $dx, $dy) {
        return \JR::i32($dx - $this->halfBorder);
    }
    public function getSelectedIndexForPointVerticalDx_4($index, $item, $dx, $dy) {
        return \JR::i32($dx + $this->getDiffX_1($item));
    }
    public function getSelectedIndexForPointTempHorizontalDx_4($index, $item, $dx, $dy) {
        return \JR::i32($dx + $this->getDiffX_1($item));
    }
    public function append_1($item) {
        return parent::append_1($item);
    }
    public function getSelectedItem_1($point) {
        $index = $this->getSelectedIndexForPoint_1($point);
        if (($index != -1)) {
            return $this->get_1($index);
        } else {
            return \org\allbinary\graphics\form\item\ABCustomItem::getNullInstance_0();
        }
    }
    public function getItemIndex_1($item) {
        $nextItem = null;
        $size = $this->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextItem = $this->get_1($index);
            if (($nextItem === $item)) {
                return $index;
            }
        }
        return -1;
    }
    public function getStartIndex_0() {
        return 0;
    }
    public function getSelectedIndexForPoint_1($point) {
        $start = $this->getStartIndex_0();
        $size = $this->size_0();
        $dx = $this->getDx_0();
        $dy = $this->getDy_0();
        $formTypeFactory = \org\allbinary\graphics\form\FormTypeFactory::getInstance_0();
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($commonLabels->START_LABEL);
        $stringBuffer->appendint_1($start);
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1($commonLabels->TOTAL_LABEL);
        $stringBuffer->appendint_1($size);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, self::$GET_SELECTED_INDEX);
        $item = null;
        $width = 0;
        $height = 0;
        $diffX = 0;
        $index = $start;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $this->get_1($index);
            $width = $item->getMinimumWidth_0();
            $height = $item->getMinimumHeight_0();
            $diffX = $this->formTypeItemIndexDx->getDx_4($index, $item, $dx, $dy);
            if ($this->rectangleCollisionUtil->isInside_6($diffX, \JR::i32($dy - $this->halfBorder), \JR::i32(\JR::i32($diffX + $width) + $this->border), \JR::i32(\JR::i32(\JR::i32($dy + $height) + $this->halfBorder) + 1), $point->getX_0(), $point->getY_0())) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1($commonLabels->ITEM_LABEL);
                $stringBuffer->append_1($item->getLabel_0());
                $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
                $stringBuffer->append_1($commonLabels->INDEX_LABEL);
                $stringBuffer->appendint_1($index);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, self::$GET_SELECTED_INDEX);
                return $index;
            }
            if ((\JR::same($this->formType, $formTypeFactory->HORIZONTAL_FORM))) {
                $dx = \JR::i32(\JR::i32($dx + $width) + $this->border);
                if (($dx > $this->rectangle->getMaxX_0())) {
                    break;
                }
            } else if ((\JR::same($this->formType, $formTypeFactory->VERTICAL_CENTER_FORM))) {
                $dy = \JR::i32(\JR::i32($dy + $height) + $this->border);
                if (($dy > $this->rectangle->getMaxY_0())) {
                    break;
                }
            } else if ((\JR::same($this->formType, $formTypeFactory->NULL_FORM_TYPE))) {
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($formTypeFactory->UNK));
            }
        }
        return -1;
    }
    public function processInputKey_1($gameKeyCode) {
        $formTypeFactory = \org\allbinary\graphics\form\FormTypeFactory::getInstance_0();
        if (($this->size_0() == 0)) {
            return -1;
        }
        $index = $this->getSelectedIndex_0();
        if (((\JR::same($this->formType, $formTypeFactory->HORIZONTAL_FORM)) || (\JR::same($this->formType, $formTypeFactory->TEMP_HORIZONTAL_FORM)))) {
            if (($gameKeyCode == \javax\microedition\lcdui\Canvas::$RIGHT)) {
                $index = \JR::i32($index + 1);
            } else if (($gameKeyCode == \javax\microedition\lcdui\Canvas::$LEFT)) {
                $index = \JR::i32($index - 1);
            }
        } else if ((\JR::same($this->formType, $formTypeFactory->VERTICAL_CENTER_FORM))) {
            if (($gameKeyCode == \javax\microedition\lcdui\Canvas::$DOWN)) {
                $index = \JR::i32($index + 1);
            } else if (($gameKeyCode == \javax\microedition\lcdui\Canvas::$UP)) {
                $index = \JR::i32($index - 1);
            }
        } else if ((\JR::same($this->formType, $formTypeFactory->NULL_FORM_TYPE))) {
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($formTypeFactory->UNK));
        }
        $max = \JR::i32($this->size_0() - 1);
        if (($index < 0)) {
            $this->setSelectedIndex_1(0);
        } else if (($index > $max)) {
            $this->setSelectedIndex_1($max);
        } else {
            $this->setSelectedIndex_1($index);
        }
        return -1;
    }
    public function isInForm_1($point) {
        if ($this->rectangleCollisionUtil->isInside_6($this->x, \JR::arith('MINUS', $this->y, $this->halfBorder), \JR::i32($this->rectangle->getMaxX_0() + $this->border), \JR::i32($this->rectangle->getMaxY_0() + $this->border), $point->getX_0(), $point->getY_0())) {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($point))->append_1(self::$INSIDE_FORM)->toString_0(), $this, self::$IS_IN_FORM);
            return true;
        }
        return false;
    }
    public function paintItem_5($graphics, $index, $item, $x, $y) {
        $item->paintXY_3($graphics, $x, $y);
        $width = $item->getMinimumWidth_0();
        $height = $item->getMinimumHeight_0();
        $graphics->setColor_1($this->getButtonBasicColor_0()->intValue_0());
        $adjustedBorder = 3;
        $graphics->drawRect_4(\JR::i32(\JR::i32($x - $this->halfBorder) - $adjustedBorder), \JR::i32(\JR::i32($y - $this->halfBorder) - $adjustedBorder), \JR::i32(\JR::i32($width + $this->border) + $this->adjustedExtraBorder), \JR::i32(\JR::i32($height + $this->border) + $this->adjustedExtraBorder));
        return $this->scrollSelectionFormFormTypeItemIndexPaintable->paint_5($graphics, $index, $item, $x, $y);
    }
    public function paintUnselectedItem_5($graphics, $index, $item, $x, $y) {
        $graphics->setColor_1($this->getButtonBasicColor_0()->intValue_0());
        $item->paintUnselected_3($graphics, $x, $y);
        return $this->scrollSelectionFormFormTypeItemIndexPaintable->paint_5($graphics, $index, $item, $x, $y);
    }
    public function getDiffX_1($item) {
        return 0;
    }
    public function getDx_0() {
        return $this->x;
    }
    public function getDy_0() {
        return $this->y;
    }
    public function setButtonBasicColor_1($buttonBasicColor) {
        $this->buttonBasicColor = $buttonBasicColor;
    }
    public function getButtonBasicColor_0() {
        return $this->buttonBasicColor;
    }
}

\org\allbinary\graphics\form\ScrollSelectionForm::jclinit();

