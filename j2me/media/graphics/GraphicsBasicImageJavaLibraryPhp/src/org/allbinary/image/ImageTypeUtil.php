<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class ImageTypeUtil extends \java\lang\Object_ {
    public $PNG = null;
    public $JPG = null;
    public $GIF = null;
    public $list = null;
    public static $jci_ImageTypeUtil = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_ImageTypeUtil) {
            return;
        }
        self::$jci_ImageTypeUtil = true;
        self::$SINGLETON = (new \org\allbinary\image\ImageTypeUtil())->jinit_ImageTypeUtil_0();
    }

    public function initFields_ImageTypeUtil() {
        $this->PNG = 'png';
        $this->JPG = 'jpg';
        $this->GIF = 'gif';
        $this->list = (new \org\allbinary\image\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_ImageTypeUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageTypeUtil();
        $this->list->add_1($this->JPG);
        $this->list->add_1($this->GIF);
        $this->list->add_1($this->PNG);
        return $this;
    }
    public function isSupported_1($mediaFileType) {
        $mediaFileType = \JS::toLowerCase_0($mediaFileType);
        $index = \JR::i32($this->list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $name = $this->list->objectArray[$index];
            if ((\JS::compareTo_1($mediaFileType, $name) == 0)) {
                return true;
            }
        }
        return false;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\image\ImageTypeUtil::jclinit();

