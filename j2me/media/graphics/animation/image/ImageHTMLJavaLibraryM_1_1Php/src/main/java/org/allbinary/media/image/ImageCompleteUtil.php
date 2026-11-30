<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageCompleteUtil extends \java\lang\Object_ {
    public $ISREADY = null;
    public $COMPLETE = null;
    public static $jci_ImageCompleteUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageCompleteUtil) {
            return;
        }
        self::$jci_ImageCompleteUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageCompleteUtil())->jinit_ImageCompleteUtil_0();
    }

    public function initFields_ImageCompleteUtil() {
        $this->ISREADY = 'isReady';
        $this->COMPLETE = 'Image loading complete for: ';
        return $this;
    }

    public function jinit_ImageCompleteUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageCompleteUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function waitForImage_2($image, $name) {
    }
    public function isReady_3($image, $name, $timeDelayHelper) {
        $playnImage = $image;
        $playnCoreImage = $playnImage->getImage_0();
        if (((!$playnCoreImage->isReady_0()) || (\JR::arith('PLUS', $playnCoreImage->width_0(), $playnCoreImage->height_0()) <= 0))) {
            $this->handleTimeout_1($name);
            return false;
        }
        if ((!$image->isReady_0())) {
            $image->init_1($image->getImage_0());
            if ((!$image->isReady_0())) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Waiting for Not Ready Image: ' . \JR::s($image->getName_0())), $this, $this->ISREADY);
            }
        }
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        \org\allbinary\logic\communication\log\PreLogUtil::put_3((\JR::s($this->COMPLETE) . \JR::s($image->getName_0())), $this, $commonStrings->SUCCESS);
        return true;
    }
    public function handleTimeout_1($name) {
    }
    public function waitForAll_0() {
    }
}

\org\allbinary\media\image\ImageCompleteUtil::jclinit();

