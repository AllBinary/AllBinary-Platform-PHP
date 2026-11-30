<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ScaleBaseProcessor extends \java\lang\Object_ {
    public static $jci_ScaleBaseProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ScaleBaseProcessor) {
            return;
        }
        self::$jci_ScaleBaseProcessor = true;
        self::$instance = (new \org\allbinary\animation\image\ScaleBaseProcessor())->jinit_ScaleBaseProcessor_0();
    }

    public function initFields_ScaleBaseProcessor() {
        return $this;
    }

    public function jinit_ScaleBaseProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_ScaleBaseProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function update_8($originalImage, $originalImageArray, $imageToShowArray, $index, $scaleX, $scaleY, $maxScaleX, $maxScaleY) {
    }
}

\org\allbinary\animation\image\ScaleBaseProcessor::jclinit();

