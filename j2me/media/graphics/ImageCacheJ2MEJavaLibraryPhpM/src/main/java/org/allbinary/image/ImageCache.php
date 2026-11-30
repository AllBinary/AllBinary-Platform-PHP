<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class ImageCache extends \org\allbinary\image\ImageCacheBase {
    public $commonStrings = null;
    public $tsUtil = null;
    public static $jci_ImageCache = false;
    public static $NULL_IMAGE_CACHE = null;

    public static function jclinit() {
        if (self::$jci_ImageCache) {
            return;
        }
        self::$jci_ImageCache = true;
        self::$NULL_IMAGE_CACHE = (new \org\allbinary\image\ImageCache())->jinit_ImageCache_0();
    }

    public function initFields_ImageCache() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        return $this;
    }
    public function jinit_ImageCache_0() {
        $this->jinit_ImageCacheBase_0();
        $this->initFields_ImageCache();
        return $this;
    }
    public function addListener_1($renderer) {
    }
    public function getIndex_1($key) {
        $gdResources = \org\allbinary\game\gd\resource\GDResources::getInstance_0();
        $resourceStringArray = $gdResources->resourceStringArray;
        $size = \count($resourceStringArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if (($resourceStringArray[$index] === $key)) {
                return $index;
            }
        }
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('unable to find key: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($key))->toString_0(), $this, $this->commonStrings->RUN);
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function get_3($caller, $width, $height) {
        $foundIndex = $this->getIndexWH_2($width, $height);
        $image = $this->getFromAvailable_3($foundIndex, $width, $height);
        if ((\JR::same($image, \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
            $this->volume = \JR::arith('PLUS', $this->volume, \JR::i32($width * $height));
            if (($this->volume > 32000)) {
                $this->tsUtil->gc_0();
                $this->volume = 0;
            }
            $image = $this->createImage_3($caller, $width, $height);
            $widths = $this->widths;
            if (($this->nextIndex > \JR::i32(\count($widths) - 1))) {
                if (($foundIndex == -1)) {
                    $foundIndex = $this->nextIndex;
                    $widths[$this->nextIndex] = $width;
                    $this->heights[$this->nextIndex] = $height;
                    $this->nextIndex = ($this->nextIndex + 1);
                }
                $this->listOfList[$foundIndex]->add_1($image);
            }
        }
        return $image;
    }
    public function getWithKey_1($key) {
        $image = $this->getImage_1($key);
        if ((\JR::same($image, \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
            $resourceUtil = \org\allbinary\data\resource\ResourceUtil::getInstance_0();
            $resourceInputStream = $resourceUtil->getResourceAsStream_1($key);
            if (($resourceInputStream === null)) {
                throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Image resource is not available for key: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($key))->toString_0()));
            }
            try {
                $image = $this->createImageFromInputStream_2($key, $resourceInputStream);
            } catch (\Throwable $jxN76783) {
                $jcN76783 = \JR::caught($jxN76783);
                if (($jcN76783 instanceof \java\lang\Exception)) {
                    $e = $jcN76783;
                $this->logUtil->put_4('Exception: Trying Again After GC', $this, $this->commonStrings->GET, $e);
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('InputStream: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($resourceInputStream))->toString_0(), $this, $this->commonStrings->GET);
                $this->tsUtil->gc_0();
                $this->tsUtil->gc_0();
                $this->logUtil->putF_3(\org\allbinary\system\Memory::getInfo_0(), $this, $this->commonStrings->GET);
                \java\lang\Thread::sleep_1(100);
                $image = $this->createImageFromInputStream_2($key, $resourceInputStream);
                } else {
                    throw $jxN76783;
                }
            }
            if (\org\allbinary\J2MEUtil::isHTML_0()) {
            } else {
                $resourceInputStream->close_0();
            }
            $this->hashtable->put_2($key, $image);
        }
        return $image;
    }
    public function loadImageForAnimation_0() {
    }
    public function progressEnded_0() {
    }
    public function runTask_0() {
    }
    public function isLazy_0() {
        return false;
    }
}

\org\allbinary\image\ImageCache::jclinit();

