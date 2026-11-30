<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ScaleProcessor extends \org\allbinary\animation\image\ScaleBaseProcessor {
    public $logUtil = null;
    public $commonStrings = null;
    public $imageScaleUtil = null;
    public static $jci_ScaleProcessor = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_ScaleProcessor) {
            return;
        }
        self::$jci_ScaleProcessor = true;
        self::$instanceC = (new \org\allbinary\animation\image\ScaleProcessor())->jinit_ScaleProcessor_0();
    }

    public function initFields_ScaleProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->imageScaleUtil = \org\allbinary\media\image\ImageScaleUtil::getInstance_0();
        return $this;
    }

    public function jinit_ScaleProcessor_0() {
        $this->jinit_ScaleBaseProcessor_0();
        $this->initFields_ScaleProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function update_8($originalImage, $originalImageArray, $ximageToShowArray, $unused, $scaleX, $scaleY, $maxScaleX, $maxScaleY) {
        try {
            $this->imageScaleUtil->scale2_8($originalImage, $originalImageArray, $ximageToShowArray, $unused, $scaleX, $scaleY, $maxScaleX, $maxScaleY);
        } catch (\Throwable $jxN72485) {
            $jcN72485 = \JR::caught($jxN72485);
            if (($jcN72485 instanceof \java\lang\Exception)) {
                $e = $jcN72485;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->UPDATE, $e);
            } else {
                throw $jxN72485;
            }
        }
    }
}

\org\allbinary\animation\image\ScaleProcessor::jclinit();

