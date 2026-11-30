<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSScrollSelectionFormFactory extends \java\lang\Object_ {
    public static $jci_RTSScrollSelectionFormFactory = false;

    public static function jclinit() {
        if (self::$jci_RTSScrollSelectionFormFactory) {
            return;
        }
        self::$jci_RTSScrollSelectionFormFactory = true;
    }

    public function initFields_RTSScrollSelectionFormFactory() {
        return $this;
    }

    public function jinit_RTSScrollSelectionFormFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RTSScrollSelectionFormFactory();
        return $this;
    }
    public static function getInstance_2($formLabel, $items) {
        $basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $touchButtonLocationHelper = (new \org\allbinary\input\motion\button\TouchButtonLocationHelper())->jinit_TouchButtonLocationHelper_0();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $menuX = \JR::i32(\org\allbinary\input\motion\button\CommonButtons::getInstance_0()->STANDARD_BUTTON_SIZE + $touchButtonLocationHelper->getColumnsRemainderHalf_0());
        $width = \JR::i32($displayInfo->getLastWidth_0() - (\JR::i32($menuX * 2)));
        $menuRectangle = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($menuX, 16), $width, \org\allbinary\input\motion\button\CommonButtons::getInstance_0()->STANDARD_BUTTON_SIZE);
        return \org\allbinary\graphics\form\MultipleScrollSelectionHorizontalForm::createForm_7($formLabel, $items, $menuRectangle, \org\allbinary\graphics\form\FormTypeFactory::getInstance_0()->HORIZONTAL_FORM, 0, $basicColorFactory->BLACK, $basicColorFactory->WHITE);
    }
}

\org\allbinary\game\layer\RTSScrollSelectionFormFactory::jclinit();

