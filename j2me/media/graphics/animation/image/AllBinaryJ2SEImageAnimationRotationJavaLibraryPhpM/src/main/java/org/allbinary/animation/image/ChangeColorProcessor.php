<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ChangeColorProcessor extends \org\allbinary\animation\image\ModifierBaseProcessor {
    public static $jci_ChangeColorProcessor = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_ChangeColorProcessor) {
            return;
        }
        self::$jci_ChangeColorProcessor = true;
        self::$instanceC = (new \org\allbinary\animation\image\ChangeColorProcessor())->jinit_ChangeColorProcessor_0();
    }

    public function initFields_ChangeColorProcessor() {
        return $this;
    }

    public function jinit_ChangeColorProcessor_0() {
        $this->jinit_ModifierBaseProcessor_0();
        $this->initFields_ChangeColorProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function updateColor_5($imageModifierUtil, $originalImage, $imageToShow, $index, $basicColor) {
        $imageModifierUtil->changeColor_4($originalImage, $imageToShow, $index, $basicColor);
    }
}

\org\allbinary\animation\image\ChangeColorProcessor::jclinit();

