<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class SetColorProcessor extends \org\allbinary\animation\image\ModifierBaseProcessor {
    public static $jci_SetColorProcessor = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_SetColorProcessor) {
            return;
        }
        self::$jci_SetColorProcessor = true;
        self::$instanceC = (new \org\allbinary\animation\image\SetColorProcessor())->jinit_SetColorProcessor_0();
    }

    public function initFields_SetColorProcessor() {
        return $this;
    }

    public function jinit_SetColorProcessor_0() {
        $this->jinit_ModifierBaseProcessor_0();
        $this->initFields_SetColorProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function updateColor_5($imageModifierUtil, $originalImage, $imageToShow, $index, $basicColor) {
        $imageModifierUtil->setColor_4($originalImage, $imageToShow, $index, $basicColor);
    }
}

\org\allbinary\animation\image\SetColorProcessor::jclinit();

