<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AlphaBaseProcessor extends \java\lang\Object_ {
    public static $jci_AlphaBaseProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AlphaBaseProcessor) {
            return;
        }
        self::$jci_AlphaBaseProcessor = true;
        self::$instance = (new \org\allbinary\animation\image\AlphaBaseProcessor())->jinit_AlphaBaseProcessor_0();
    }

    public function initFields_AlphaBaseProcessor() {
        return $this;
    }

    public function jinit_AlphaBaseProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_AlphaBaseProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setAlpha_4($imageModifierUtil, $originalImage, $imageToShow, $alpha) {
    }
}

\org\allbinary\animation\image\AlphaBaseProcessor::jclinit();

