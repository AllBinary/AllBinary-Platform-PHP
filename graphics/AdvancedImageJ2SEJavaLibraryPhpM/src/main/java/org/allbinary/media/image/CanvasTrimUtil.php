<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class CanvasTrimUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $stringUtil = null;
    public static $jci_CanvasTrimUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CanvasTrimUtil) {
            return;
        }
        self::$jci_CanvasTrimUtil = true;
        self::$instance = (new \org\allbinary\media\image\CanvasTrimUtil())->jinit_CanvasTrimUtil_0();
    }

    public function initFields_CanvasTrimUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        return $this;
    }

    public function jinit_CanvasTrimUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_CanvasTrimUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_6($imageProcessorInput, $cutCanvasFromLeftReduction, $cutCanvasFromTopReduction, $cutCanvasFromRightReduction, $cutCanvasFromBottomReduction, $visitor) {
        $bufferedImageArray = $imageProcessorInput->getBufferedImageArray_0();
        $subBufferedImageArray = \JR::newArray(\count($bufferedImageArray), null);
        $size = \count($bufferedImageArray);
        $bufferedImage = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $bufferedImage = $bufferedImageArray[$index];
            $subBufferedImageArray[$index] = $bufferedImage->getSubimage_4($cutCanvasFromLeftReduction, $cutCanvasFromTopReduction, \JR::arith('MINUS', \JR::arith('MINUS', $bufferedImage->getWidth_0(), $cutCanvasFromLeftReduction), $cutCanvasFromRightReduction), \JR::arith('MINUS', \JR::arith('MINUS', $bufferedImage->getHeight_0(), $cutCanvasFromTopReduction), $cutCanvasFromBottomReduction));
            $visitor->visit_3($subBufferedImageArray[$index], $this->stringUtil->EMPTY_STRING, $index);
        }
    }
}

\org\allbinary\media\image\CanvasTrimUtil::jclinit();

