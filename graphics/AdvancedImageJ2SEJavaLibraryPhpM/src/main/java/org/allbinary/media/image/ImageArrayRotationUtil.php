<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageArrayRotationUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $TOTAL_ANGLE = null;
    public static $jci_ImageArrayRotationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageArrayRotationUtil) {
            return;
        }
        self::$jci_ImageArrayRotationUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageArrayRotationUtil())->jinit_ImageArrayRotationUtil_0();
    }

    public function initFields_ImageArrayRotationUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->TOTAL_ANGLE = 'totalAngle: ';
        return $this;
    }

    public function jinit_ImageArrayRotationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageArrayRotationUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_3($imageProcessorInput, $input, $visitor) {
        $totalAngle = null;
        if ((\JR::same($input, $this->commonStrings->UP))) {
            $totalAngle = \java\lang\Integer::valueOf_1(-90);
        } else if ((\JR::same($input, $this->commonStrings->DOWN))) {
            $totalAngle = \java\lang\Integer::valueOf_1(90);
        } else {
            $totalAngle = \java\lang\Integer::valueOf_1($input);
        }
        $generatedBufferedImage = null;
        $bufferedImageArray = $imageProcessorInput->getBufferedImageArray_0();
        $index = 0;
        for (; ($index < \count($bufferedImageArray)); $index = \JR::i32($index + 1)) {
            $this->logUtil->putF_3((\JR::s($this->TOTAL_ANGLE) . \JR::str($totalAngle)), $this, $this->commonStrings->RUN);
            $generatedBufferedImage = \org\allbinary\media\image\ImageJ2SERotationUtil::getInstance_0()->getRotatedImage_2($bufferedImageArray[$index], \JN::intValue_0($totalAngle));
            $visitor->visit_3($generatedBufferedImage, $input, $index);
        }
    }
}

\org\allbinary\media\image\ImageArrayRotationUtil::jclinit();

