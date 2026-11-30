<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison;

class ImageComparisonResult extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $bufferedImages = null;
    public $name = null;
    public $isSameHeight = false;
    public $isSameWidth = false;
    public $imageHeight = 0;
    public $imageWidth = 0;
    public $nonMatchingPixelVector = null;
    public $frameOne = null;
    public $frameTwo = null;
    public $pixelsThatMatch = 0;
    public $pixelsIgnored = 0;
    public $tolerance = 0;
    public $matchingPercent = 0.0;
    public static $jci_ImageComparisonResult = false;

    public static function jclinit() {
        if (self::$jci_ImageComparisonResult) {
            return;
        }
        self::$jci_ImageComparisonResult = true;
    }

    public function initFields_ImageComparisonResult() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->bufferedImages = \JR::newArray(2, null);
        $this->matchingPercent = \JR::f32(-1);
        return $this;
    }
    public function jinit_ImageComparisonResult_6($name, $bufferedImage, $bufferedImage2, $frameOne, $frameTwo, $tolerance) {
        $this->jinit_Object_0();
        $this->initFields_ImageComparisonResult();
        $this->name = $name;
        $this->nonMatchingPixelVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->bufferedImages[0] = $bufferedImage;
        $this->bufferedImages[1] = $bufferedImage2;
        $this->frameOne = $frameOne;
        $this->frameTwo = $frameTwo;
        $this->setTolerance_1(0);
        $imageHeight = $bufferedImage->getHeight_0();
        $imageWidth = $bufferedImage->getWidth_0();
        if (($bufferedImage->getHeight_0() != $bufferedImage2->getHeight_0())) {
            $this->isSameHeight = false;
            if (($imageHeight > $bufferedImage2->getHeight_0())) {
                $imageHeight = $bufferedImage2->getHeight_0();
            }
        } else {
            $this->isSameHeight = true;
        }
        if (($bufferedImage->getWidth_0() != $bufferedImage2->getWidth_0())) {
            $this->isSameWidth = false;
            if (($imageWidth > $bufferedImage2->getWidth_0())) {
                $imageWidth = $bufferedImage2->getWidth_0();
            }
        } else {
            $this->isSameWidth = true;
        }
        $this->imageWidth = $imageWidth;
        $this->imageHeight = $imageHeight;
        if (((!$this->isSameWidth) || (!$this->isSameHeight))) {
            $imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
            $this->logUtil->putF_3('Images were not the same size? Most likely a resolution change.', $this, $this->commonStrings->CONSTRUCTOR);
            $this->logUtil->putF_3(('1: ' . \JR::s($imageUtil->toString_1($bufferedImage))), $this, $this->commonStrings->CONSTRUCTOR);
            $this->logUtil->putF_3(('2: ' . \JR::s($imageUtil->toString_1($bufferedImage2))), $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function getMatchingPercent_0() {
        if (($this->matchingPercent == \JR::f32(-1))) {
            $this->matchingPercent = \JR::f32(\JR::ddiv(\JR::f32($this->pixelsThatMatch), \JR::f32((\JR::i32($this->imageWidth * $this->imageHeight)))));
        }
        return $this->matchingPercent;
    }
    public function add_1($pixel) {
        $this->nonMatchingPixelVector->add_1($pixel);
    }
    public function getNonMatchingPixelVector_0() {
        return $this->nonMatchingPixelVector;
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('ImageComparisonInfo: ')->append_1($this->name)->append_1(' Number Of Matching Pixels: ')->appendint_1($this->pixelsThatMatch)->append_1("\nNumber Of Non-Matching Pixels: ")->appendint_1($this->getNonMatchingPixelVector_0()->size_0())->append_1("\nNumber Of Pixels Ignored: ")->appendint_1($this->pixelsIgnored)->append_1("\nMatching Percentage: ")->appendfloat_1($this->getMatchingPercent_0())->toString_0();
    }
    public function getBufferedImages_0() {
        return $this->bufferedImages;
    }
    public function getTolerance_0() {
        return $this->tolerance;
    }
    public function setTolerance_1($tolerance) {
        $this->tolerance = $tolerance;
    }
    public function getFrameOne_0() {
        return $this->frameOne;
    }
    public function getFrameTwo_0() {
        return $this->frameTwo;
    }
}

\org\allbinary\media\image\comparison\ImageComparisonResult::jclinit();

