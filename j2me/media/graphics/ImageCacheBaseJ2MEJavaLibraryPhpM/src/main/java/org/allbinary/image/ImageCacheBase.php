<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class ImageCacheBase extends \java\lang\Object_ {
    public $logUtil = null;
    public $imageFactory = null;
    public $hashtable = null;
    public $SIZE = 0;
    public $widths = null;
    public $heights = null;
    public $listOfList = null;
    public $availableListOfList = null;
    public $volume = 0;
    public $nextIndex = 0;
    public static $jci_ImageCacheBase = false;

    public static function jclinit() {
        if (self::$jci_ImageCacheBase) {
            return;
        }
        self::$jci_ImageCacheBase = true;
    }

    public function initFields_ImageCacheBase() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->imageFactory = \org\allbinary\image\ImageFactory::getInstance_0();
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        $this->SIZE = 128;
        $this->widths = \JR::newArray($this->SIZE, 0);
        $this->heights = \JR::newArray($this->SIZE, 0);
        $this->listOfList = \JR::newArray($this->SIZE, null);
        $this->availableListOfList = \JR::newArray($this->SIZE, null);
        $this->volume = 0;
        $this->nextIndex = 0;
        return $this;
    }
    public function jinit_ImageCacheBase_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageCacheBase();
        $index = \JR::i32(\count($this->listOfList) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->listOfList[$index] = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        }
        $index = \JR::i32(\count($this->availableListOfList) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->availableListOfList[$index] = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        }
        return $this;
    }
    public function getImage_1($resourceId) {
        $imageCanBeNull = $this->hashtable->get_1($resourceId);
        if (($imageCanBeNull === null)) {
            return \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
        }
        return $imageCanBeNull;
    }
    public function releaseAll_0() {
        $index = \JR::i32(\count($this->listOfList) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->availableListOfList[$index]->clear_0();
            $this->availableListOfList[$index]->addAllList_1($this->listOfList[$index]);
        }
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('ImageCache: ')->append_1($this->toString_0())->toString_0(), $this, 'releaseAll');
    }
    public function getIndexWH_2($width, $height) {
        $foundIndex = -1;
        $size = \count($this->widths);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if ((($this->widths[$index] == $width) && ($this->heights[$index] == $height))) {
                $foundIndex = $index;
                return $foundIndex;
            }
        }
        return $foundIndex;
    }
    public function getFromAvailable_3($foundIndex, $width, $height) {
        if (($foundIndex != -1)) {
            if (($this->availableListOfList[$foundIndex]->size_0() > 0)) {
                $list = $this->availableListOfList[$foundIndex];
                return $list->removeAt_1(\JR::i32($list->size_0() - 1));
            }
        }
        return \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
    }
    public function get_3($caller, $width, $height) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getWithKey_1($key) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function createImage_3($caller, $width, $height) {
        return $this->imageFactory->createImage_3($caller, $width, $height);
    }
    public function createImageFromInputStream_2($key, $inputStream) {
        return $this->imageFactory->createImageFromInputStream_2($key, $inputStream);
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $index = \JR::i32($this->nextIndex - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $width = $this->widths[$index];
            $height = $this->heights[$index];
            $total = $this->listOfList[$index]->size_0();
            $totalAvailable = $this->availableListOfList[$index]->size_0();
            $stringBuffer->append_1(' w: ');
            $stringBuffer->appendint_1($width);
            $stringBuffer->append_1(' h: ');
            $stringBuffer->appendint_1($height);
            $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
            $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->TOTAL_LABEL);
            $stringBuffer->appendint_1($total);
            $stringBuffer->append_1(' available: ');
            $stringBuffer->appendint_1($totalAvailable);
        }
        return $stringBuffer->toString_0();
    }
    public function getHashtableP_0() {
        return $this->hashtable;
    }
    public function init_1($image) {
    }
    public function initProgress_0() {
    }
}

\org\allbinary\image\ImageCacheBase::jclinit();

