<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageRotationUtil extends \java\lang\Object_ {
    public $anchor = 0;
    public static $jci_ImageRotationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageRotationUtil) {
            return;
        }
        self::$jci_ImageRotationUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageRotationUtil())->jinit_ImageRotationUtil_0();
    }

    public function initFields_ImageRotationUtil() {
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageRotationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageRotationUtil();
        return $this;
    }
    public function createRotatedImage_2($originalImage, $rotationInDegrees) {
        return $originalImage;
    }
}

\org\allbinary\media\image\ImageRotationUtil::jclinit();

