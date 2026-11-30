<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonsPaintable extends \org\allbinary\graphics\paint\Paintable {
    public $foregroundBasicColor = null;
    public $foregroundColor = 0;
    public $basicSetColorUtil = null;
    public $touchButtonFactory = null;
    public static $jci_TouchButtonsPaintable = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonsPaintable) {
            return;
        }
        self::$jci_TouchButtonsPaintable = true;
    }

    public function initFields_TouchButtonsPaintable() {
        $this->basicSetColorUtil = \org\allbinary\graphics\color\BasicColorSetUtil::getInstance_0();
        $this->touchButtonFactory = \org\allbinary\input\motion\button\TouchButtonFactory::getInstance_0();
        return $this;
    }
    public function jinit_TouchButtonsPaintable_1($basicColor) {
        $this->jinit_Paintable_0();
        $this->initFields_TouchButtonsPaintable();
        $this->foregroundBasicColor = $basicColor;
        $this->foregroundColor = $basicColor->intValue_0();
        return $this;
    }
    public function paint_1($graphics) {
        $list = $this->touchButtonFactory->getList_0();
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->foregroundBasicColor, $this->foregroundColor);
        $touchButton = null;
        $index = $list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $touchButton = $list->objectArray[$index];
            $touchButton->paint_1($graphics);
        }
        $index = $list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $touchButton = $list->objectArray[$index];
            $touchButton->paintHint_1($graphics);
        }
    }
}

\org\allbinary\input\motion\button\TouchButtonsPaintable::jclinit();

