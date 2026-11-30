<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class SwtOpenGLESImageBridge extends \java\lang\Object_ {
    public static $jci_SwtOpenGLESImageBridge = false;

    public static function jclinit() {
        if (self::$jci_SwtOpenGLESImageBridge) {
            return;
        }
        self::$jci_SwtOpenGLESImageBridge = true;
    }

    public function initFields_SwtOpenGLESImageBridge() {
        return $this;
    }
    public function jinit_SwtOpenGLESImageBridge_0() {
        $this->jinit_Object_0();
        $this->initFields_SwtOpenGLESImageBridge();
        return $this;
    }
    public static function addImage_2($util, $image) {
        return $util->addImage_1($image);
    }
    public static function isCustomScaling_2($util, $image) {
        return $util->isCustomScaling_1($image);
    }
    public static function getOpenGLESImage_1($image) {
        return $image;
    }
    public static function getBitmapImage_1($image) {
        return $image->openGLBitmap->getImage_0();
    }
    public static function asImage_1($image) {
        return $image;
    }
}

\org\allbinary\media\image\SwtOpenGLESImageBridge::jclinit();

