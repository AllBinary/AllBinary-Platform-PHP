<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class PaintableForm extends \org\allbinary\graphics\form\ABCustomForm {
    public $canvasStrings = null;
    public $rectangle = null;
    public $x = 0;
    public $y = 0;
    public $formType = null;
    public static $jci_PaintableForm = false;
    public static $NULL_PAINTABLE_FORM = null;

    public static function jclinit() {
        if (self::$jci_PaintableForm) {
            return;
        }
        self::$jci_PaintableForm = true;
        self::$NULL_PAINTABLE_FORM = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_PaintableForm() {
        $this->canvasStrings = \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0();
        $this->rectangle = \org\allbinary\graphics\RectangleFactory::$SINGLETON;
        $this->formType = \org\allbinary\graphics\form\FormTypeFactory::getInstance_0()->NULL_FORM_TYPE;
        return $this;
    }
    public static function getNullPaintableForm_0() {
        if ((\JR::same(self::$NULL_PAINTABLE_FORM, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_PAINTABLE_FORM = (new \org\allbinary\graphics\form\PaintableForm())->jinit_PaintableForm_4(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \JR::newArray(0, null), \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        }
        return self::$NULL_PAINTABLE_FORM;
    }
    public function jinit_PaintableForm_4($title, $items, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ABCustomForm_4($title, $items, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_PaintableForm();
        $this->setSelectedIndex_1(0);
        return $this;
    }
    public function init_2($rectangle, $formType) {
        $this->rectangle = $rectangle;
        $point = $this->rectangle->getPoint_0();
        $this->x = $point->getX_0();
        $this->y = $point->getY_0();
        $this->formType = $formType;
    }
    public function getWidth_0() {
        return $this->rectangle->getWidth_0();
    }
}

\org\allbinary\graphics\form\PaintableForm::jclinit();

