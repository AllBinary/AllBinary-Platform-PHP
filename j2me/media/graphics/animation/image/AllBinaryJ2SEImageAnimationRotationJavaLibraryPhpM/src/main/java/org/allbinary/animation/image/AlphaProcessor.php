<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AlphaProcessor extends \org\allbinary\animation\image\ModifierBaseProcessor {
    public static $jci_AlphaProcessor = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_AlphaProcessor) {
            return;
        }
        self::$jci_AlphaProcessor = true;
        self::$instanceC = (new \org\allbinary\animation\image\AlphaProcessor())->jinit_AlphaProcessor_0();
    }

    public function initFields_AlphaProcessor() {
        return $this;
    }

    public function jinit_AlphaProcessor_0() {
        $this->jinit_ModifierBaseProcessor_0();
        $this->initFields_AlphaProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function updateAlpha_5($imageModifierUtil, $originalImage, $imageToShow, $index, $alpha) {
        $imageModifierUtil->setAlpha_4($originalImage, $imageToShow, $index, $alpha);
    }
}

\org\allbinary\animation\image\AlphaProcessor::jclinit();

