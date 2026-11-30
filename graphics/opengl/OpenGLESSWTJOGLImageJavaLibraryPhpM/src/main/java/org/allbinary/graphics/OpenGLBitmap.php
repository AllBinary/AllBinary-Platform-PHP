<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class OpenGLBitmap extends \org\allbinary\platform\graphics\PlatformBitmapBase {
    public $image = null;
    public static $jci_OpenGLBitmap = false;

    public static function jclinit() {
        if (self::$jci_OpenGLBitmap) {
            return;
        }
        self::$jci_OpenGLBitmap = true;
    }

    public function initFields_OpenGLBitmap() {
        return $this;
    }
    public function jinit_OpenGLBitmap_1($bitmap) {
        $this->jinit_PlatformBitmapBase_0();
        $this->initFields_OpenGLBitmap();
        $this->image = $bitmap;
        return $this;
    }
    public function getImage_0() {
        return $this->image;
    }
    public function getDepth_0() {
        if ($this->image->isMutable_0()) {
            $mutableImage = $this->image;
            return $mutableImage->getDepth_0();
        } else {
            $immutableImage = $this->image;
            return $immutableImage->getDepth_0();
        }
    }
    public function getPixels_7($pixels, $offset, $stride, $x, $y, $width, $height) {
        if ($this->image->isMutable_0()) {
            $mutableImage = $this->image;
            $mutableImage->getRGB_7($pixels, $offset, $stride, $x, $y, $width, $height);
        } else {
            $immutableImage = $this->image;
            $immutableImage->getRGB_7($pixels, $offset, $stride, $x, $y, $width, $height);
        }
    }
    public function setPixels_7($pixels, $offset, $stride, $x, $y, $width, $height) {
        $this->image->setRGB2_7($pixels, $offset, $height, $x, $y, $width, $height);
    }
    public function getWidth_0() {
        return $this->image->getWidth_0();
    }
    public function getHeight_0() {
        return $this->image->getHeight_0();
    }
    public function recycle_0() {
        \org\allbinary\DisposalUtil::getInstance_0()->disposeImage_1($this->image);
    }
}

\org\allbinary\graphics\OpenGLBitmap::jclinit();

