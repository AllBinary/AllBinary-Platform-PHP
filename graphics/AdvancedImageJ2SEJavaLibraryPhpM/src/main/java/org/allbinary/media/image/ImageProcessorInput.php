<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageProcessorInput extends \java\lang\Object_ {
    public $bufferedImageArray = null;
    public $files = null;
    public static $jci_ImageProcessorInput = false;

    public static function jclinit() {
        if (self::$jci_ImageProcessorInput) {
            return;
        }
        self::$jci_ImageProcessorInput = true;
    }

    public function initFields_ImageProcessorInput() {
        return $this;
    }
    public function jinit_ImageProcessorInput_2($files, $bufferedImageArray) {
        $this->jinit_Object_0();
        $this->initFields_ImageProcessorInput();
        $this->bufferedImageArray = $bufferedImageArray;
        $this->files = $files;
        return $this;
    }
    public function getBufferedImageArray_0() {
        return $this->bufferedImageArray;
    }
    public function getFiles_0() {
        return $this->files;
    }
}

\org\allbinary\media\image\ImageProcessorInput::jclinit();

