<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\search;

class ImageComparisonSearch extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $isSameHeight = false;
    public $isSameWidth = false;
    public $pixelsThatMatch = 0;
    public $pixelsIgnored = 0;
    public $imageHeight = 0;
    public $imageWidth = 0;
    public $tolerance = 0;
    public $nonMatchingPixelVector = null;
    public $bufferedImages = null;
    public $matchingPercent = 0.0;
    public static $jci_ImageComparisonSearch = false;

    public static function jclinit() {
        if (self::$jci_ImageComparisonSearch) {
            return;
        }
        self::$jci_ImageComparisonSearch = true;
    }

    public function initFields_ImageComparisonSearch() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->matchingPercent = \JR::f32(-1);
        return $this;
    }
    public function jinit_ImageComparisonSearch_3($bufferedImage, $bufferedImage2, $tolerance) {
        $this->jinit_Object_0();
        $this->initFields_ImageComparisonSearch();
        $this->nonMatchingPixelVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->setBufferedImages_1(\JR::newArray(2, null));
        $this->getBufferedImages_0()[0] = $bufferedImage;
        $this->getBufferedImages_0()[1] = $bufferedImage2;
        $this->imageHeight = $bufferedImage->getHeight_0();
        $this->imageWidth = $bufferedImage->getWidth_0();
        if (($bufferedImage->getHeight_0() != $bufferedImage2->getHeight_0())) {
            $this->isSameHeight = false;
            if (($this->imageHeight > $bufferedImage2->getHeight_0())) {
                $this->imageHeight = $bufferedImage2->getHeight_0();
            }
        } else {
            $this->isSameHeight = true;
        }
        if (($bufferedImage->getWidth_0() != $bufferedImage2->getWidth_0())) {
            $this->isSameWidth = false;
            if (($this->imageWidth > $bufferedImage2->getWidth_0())) {
                $this->imageWidth = $bufferedImage2->getWidth_0();
            }
        } else {
            $this->isSameWidth = true;
        }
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
        return (((((((('ImageComparisonInfo: ' . ' Number Of Matching Pixels: ') . ($this->pixelsThatMatch)) . "\nNumber Of Non-Matching Pixels: ") . ($this->getNonMatchingPixelVector_0()->size_0())) . "\nNumber Of Pixels Ignored: ") . ($this->pixelsIgnored)) . "\nMatching Percentage: ") . \JR::fstr($this->getMatchingPercent_0()));
    }
    public function getBufferedImages_0() {
        return $this->bufferedImages;
    }
    public function setBufferedImages_1($bufferedImages) {
        $this->bufferedImages = $bufferedImages;
    }
    public function getTolerance_0() {
        return $this->tolerance;
    }
    public function setTolerance_1($tolerance) {
        $this->tolerance = $tolerance;
    }
}

\org\allbinary\media\image\search\ImageComparisonSearch::jclinit();

