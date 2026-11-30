<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageRotationUtil extends \java\lang\Object_ {
    public $matrix = null;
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
        $this->matrix = (new \android\graphics\Matrix())->jinit_Matrix_0();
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
        $image = \org\allbinary\media\image\ImageCreationUtil::getInstance_0()->createImageWH_2($originalImage->getWidth_0(), $originalImage->getHeight_0());
        if ($image->isMutable_0()) {
            $bitmap = ($image)->getBitmap_0();
            $width = $bitmap->getWidth_0();
            $height = $bitmap->getHeight_0();
            $this->matrix->setRotate_3(\JR::f32($rotationInDegrees), \JR::f32((\JR::shr($width, 1))), \JR::f32((\JR::shr($height, 1))));
            $canvas = ($image)->getCanvas_0();
            $canvas->concat_1($this->matrix);
            $image->getGraphics_0()->drawImage_4($originalImage, 0, 0, $this->anchor);
            return $image;
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Mutable'));
        }
    }
}

\org\allbinary\media\image\ImageRotationUtil::jclinit();

