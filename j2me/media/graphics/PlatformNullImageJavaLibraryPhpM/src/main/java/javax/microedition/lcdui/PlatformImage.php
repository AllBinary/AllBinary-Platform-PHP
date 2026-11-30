<?php
// Generated Code Do Not Modify
namespace javax\microedition\lcdui;

class PlatformImage extends \java\lang\Object_ {
    public static $jci_PlatformImage = false;

    public static function jclinit() {
        if (self::$jci_PlatformImage) {
            return;
        }
        self::$jci_PlatformImage = true;
    }

    public function initFields_PlatformImage() {
        return $this;
    }

    public function jinit_PlatformImage_0() {
        $this->jinit_Object_0();
        $this->initFields_PlatformImage();
        return $this;
    }
    public function getImage_1($graphicsSurface2) {
        return \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
    }
    public function getSurfaceWidth_2($graphicsSurface2, $width) {
        return $width;
    }
    public function getSurfaceHeight_2($graphicsSurface2, $height) {
        return $height;
    }
    public function getWidth_2($image, $width) {
        return $width;
    }
    public function getHeight_2($image, $height) {
        return $height;
    }
    public function getGraphics_4($graphicsSurface, $width, $height, $image) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function drawImage_6($image, $x, $y, $anchor, $g2, $g) {
    }
    public function drawRegion_10($image, $x_src, $y_src, $width, $height, $transform, $x_dst, $y_dst, $anchor, $g) {
    }
    public function getRGB_8($argb, $offset, $scanlength, $x, $y, $width, $height, $image) {
    }
    public function setRGB_8($argb, $offset, $scanlength, $x, $y, $width, $height, $image) {
    }
    public function getData_1($image) {
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY;
    }
}

\javax\microedition\lcdui\PlatformImage::jclinit();

