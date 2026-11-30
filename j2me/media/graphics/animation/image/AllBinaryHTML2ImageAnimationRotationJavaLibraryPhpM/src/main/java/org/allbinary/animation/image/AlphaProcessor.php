<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AlphaProcessor extends \org\allbinary\animation\image\AlphaBaseProcessor {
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
        $this->jinit_AlphaBaseProcessor_0();
        $this->initFields_AlphaProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function setAlpha_4($imageModifierUtil, $originalImage, $imageToShow, $alpha) {
        $imageModifierUtil->setAlpha3_2($imageToShow, $alpha);
    }
}

\org\allbinary\animation\image\AlphaProcessor::jclinit();

