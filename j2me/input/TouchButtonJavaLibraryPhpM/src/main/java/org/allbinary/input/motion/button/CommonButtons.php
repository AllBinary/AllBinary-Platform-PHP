<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class CommonButtons extends \java\lang\Object_ {
    public $STANDARD_BUTTON_SIZE = 0;
    public $NORMAL_BUTTON = null;
    public $LARGE_BUTTON = null;
    public static $jci_CommonButtons = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CommonButtons) {
            return;
        }
        self::$jci_CommonButtons = true;
        self::$instance = (new \org\allbinary\input\motion\button\CommonButtons())->jinit_CommonButtons_0();
    }

    public function initFields_CommonButtons() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_CommonButtons_0() {
        $this->jinit_Object_0();
        $this->initFields_CommonButtons();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $commonButtonSize = 128;
        while (($commonButtonSize > 64)) {
            $totalColumns = \JR::idiv($displayInfo->getLastWidth_0(), $commonButtonSize);
            $totalRows = \JR::idiv($displayInfo->getLastHeight_0(), $commonButtonSize);
            $max = $totalColumns;
            if (($totalRows > $max)) {
                $max = $totalRows;
            }
            if (($max > 9)) {
                break;
            }
            $commonButtonSize = \JR::shr($commonButtonSize, 1);
        }
        $this->STANDARD_BUTTON_SIZE = $commonButtonSize;
        $this->NORMAL_BUTTON = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, $this->STANDARD_BUTTON_SIZE, $this->STANDARD_BUTTON_SIZE);
        $this->LARGE_BUTTON = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, \JR::shl($this->STANDARD_BUTTON_SIZE, 1), \JR::shl($this->STANDARD_BUTTON_SIZE, 1));
        return $this;
    }
}

\org\allbinary\input\motion\button\CommonButtons::jclinit();

