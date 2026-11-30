<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ModifierBaseProcessor extends \java\lang\Object_ {
    public static $jci_ModifierBaseProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ModifierBaseProcessor) {
            return;
        }
        self::$jci_ModifierBaseProcessor = true;
        self::$instance = (new \org\allbinary\animation\image\ModifierBaseProcessor())->jinit_ModifierBaseProcessor_0();
    }

    public function initFields_ModifierBaseProcessor() {
        return $this;
    }

    public function jinit_ModifierBaseProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_ModifierBaseProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function updateColor_5($imageModifierUtil, $originalImage, $imageToShow, $index, $basicColor) {
    }
    public function updateAlpha_5($imageModifierUtil, $originalImage, $imageToShow, $index, $alpha) {
    }
}

\org\allbinary\animation\image\ModifierBaseProcessor::jclinit();

