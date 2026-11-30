<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison;

class ImageComparisonResultFrameCacheable extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterface {
    public $frame = null;
    public $imageComparisonResult = null;
    public static $jci_ImageComparisonResultFrameCacheable = false;

    public static function jclinit() {
        if (self::$jci_ImageComparisonResultFrameCacheable) {
            return;
        }
        self::$jci_ImageComparisonResultFrameCacheable = true;
    }

    public function initFields_ImageComparisonResultFrameCacheable() {
        return $this;
    }
    public function jinit_ImageComparisonResultFrameCacheable_2($imageComparisonResult, $frame) {
        $this->jinit_Object_0();
        $this->initFields_ImageComparisonResultFrameCacheable();
        $this->setImageComparisonResult_1($imageComparisonResult);
        $this->frame = $frame;
        return $this;
    }
    public function getKey_0() {
        return $this->frame;
    }
    public function getFrame_0() {
        return $this->frame;
    }
    public function setFrame_1($frame) {
        $this->frame = $frame;
    }
    public function getImageComparisonResult_0() {
        return $this->imageComparisonResult;
    }
    public function setImageComparisonResult_1($imageComparisonResult) {
        $this->imageComparisonResult = $imageComparisonResult;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\JR::getClass($this)->getName_0());
        $stringBuffer->append_1(' Frame: ');
        $stringBuffer->appendlong_1($this->getFrame_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\media\image\comparison\ImageComparisonResultFrameCacheable::jclinit();

