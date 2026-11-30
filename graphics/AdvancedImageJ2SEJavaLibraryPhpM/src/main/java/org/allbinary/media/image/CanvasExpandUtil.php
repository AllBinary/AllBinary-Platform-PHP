<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class CanvasExpandUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $stringUtil = null;
    public static $jci_CanvasExpandUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CanvasExpandUtil) {
            return;
        }
        self::$jci_CanvasExpandUtil = true;
        self::$instance = (new \org\allbinary\media\image\CanvasExpandUtil())->jinit_CanvasExpandUtil_0();
    }

    public function initFields_CanvasExpandUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        return $this;
    }

    public function jinit_CanvasExpandUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_CanvasExpandUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_4($imageProcessorInput, $increaseX, $increaseY, $visitor) {
        $imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
        $bufferedImageArray = $imageProcessorInput->getBufferedImageArray_0();
        $subBufferedImageArray = \JR::newArray(\count($bufferedImageArray), null);
        $size = \count($bufferedImageArray);
        $bufferedImage = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $bufferedImage = $bufferedImageArray[$index];
            $subBufferedImageArray[$index] = $imageUtil->createBufferedImage_4($bufferedImage, \JR::i32($bufferedImage->getWidth_0() + $increaseX), \JR::i32($bufferedImage->getHeight_0() + $increaseY), false);
            $visitor->visit_3($subBufferedImageArray[$index], $this->stringUtil->EMPTY_STRING, $index);
        }
    }
}

\org\allbinary\media\image\CanvasExpandUtil::jclinit();

