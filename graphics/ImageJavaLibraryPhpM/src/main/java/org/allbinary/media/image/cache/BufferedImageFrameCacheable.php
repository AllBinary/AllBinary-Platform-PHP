<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\cache;

class BufferedImageFrameCacheable extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterface {
    public $frame = null;
    public $bufferedImage = null;
    public static $jci_BufferedImageFrameCacheable = false;

    public static function jclinit() {
        if (self::$jci_BufferedImageFrameCacheable) {
            return;
        }
        self::$jci_BufferedImageFrameCacheable = true;
    }

    public function initFields_BufferedImageFrameCacheable() {
        return $this;
    }
    public function jinit_BufferedImageFrameCacheable_2($bufferedImage, $frame) {
        $this->jinit_Object_0();
        $this->initFields_BufferedImageFrameCacheable();
        $this->frame = $frame;
        $this->setBufferedImage_1($bufferedImage);
        return $this;
    }
    public function getKey_0() {
        return $this->frame;
    }
    public function getBufferedImage_0() {
        return $this->bufferedImage;
    }
    public function setBufferedImage_1($bufferedImage) {
        $this->bufferedImage = $bufferedImage;
    }
    public function getFrame_0() {
        return $this->frame;
    }
    public function setFrame_1($frame) {
        $this->frame = $frame;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\JR::getClass($this)->getName_0());
        $stringBuffer->append_1(' Frame: ');
        $stringBuffer->appendlong_1($this->getFrame_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\media\image\cache\BufferedImageFrameCacheable::jclinit();

