<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\cache;

class BufferedImageCacheable extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterface {
    public $key = null;
    public $bufferedImage = null;
    public static $jci_BufferedImageCacheable = false;

    public static function jclinit() {
        if (self::$jci_BufferedImageCacheable) {
            return;
        }
        self::$jci_BufferedImageCacheable = true;
    }

    public function initFields_BufferedImageCacheable() {
        return $this;
    }
    public function jinit_BufferedImageCacheable_1($key) {
        $this->jinit_Object_0();
        $this->initFields_BufferedImageCacheable();
        $this->key = $key;
        $this->setBufferedImage_1((new \java\awt\image\BufferedImage())->jinit_BufferedImage_3($key->getWidth_0(), $key->getHeight_0(), $key->getType_0()));
        return $this;
    }
    public function getKey_0() {
        return $this->key;
    }
    public function getBufferedImage_0() {
        return $this->bufferedImage;
    }
    public function setBufferedImage_1($bufferedImage) {
        $this->bufferedImage = $bufferedImage;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\JR::getClass($this)->getName_0());
        $stringBuffer->append_1(' ');
        $stringBuffer->append_1(\JV::toString_0($this->getKey_0()));
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\media\image\cache\BufferedImageCacheable::jclinit();

