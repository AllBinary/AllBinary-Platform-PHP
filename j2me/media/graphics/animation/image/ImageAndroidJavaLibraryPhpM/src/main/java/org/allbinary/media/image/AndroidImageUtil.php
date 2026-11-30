<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class AndroidImageUtil extends \java\lang\Object_ {
    public static $jci_AndroidImageUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AndroidImageUtil) {
            return;
        }
        self::$jci_AndroidImageUtil = true;
        self::$instance = (new \org\allbinary\media\image\AndroidImageUtil())->jinit_AndroidImageUtil_0();
    }

    public function initFields_AndroidImageUtil() {
        return $this;
    }

    public function jinit_AndroidImageUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AndroidImageUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function paintBitmap_3($bitmap, $originalBitmap, $paint) {
        $bitmap->eraseColor_1(\android\graphics\Color::$TRANSPARENT);
        $canvas = (new \android\graphics\Canvas())->jinit_Canvas_0();
        $canvas->setBitmap_1($bitmap);
        $canvas->drawBitmap_4($originalBitmap, \JR::f32(0.0), \JR::f32(0.0), $paint);
    }
    public function paint_3($image, $originalImage, $paint) {
        $androidImage = $image;
        $androidImage->getBitmap_0()->eraseColor_1(\android\graphics\Color::$TRANSPARENT);
        $canvas = $androidImage->getCanvas_0();
        $originalAndroidImage = $originalImage;
        $canvas->drawBitmap_4($originalAndroidImage->getBitmap_0(), \JR::f32(0.0), \JR::f32(0.0), $paint);
    }
    public function rotate_4($image, $originalImage, $matrix, $paint) {
        $androidImage = $image;
        $androidImage->getBitmap_0()->eraseColor_1(\android\graphics\Color::$TRANSPARENT);
        $canvas = $androidImage->getCanvas_0();
        $canvas->concat_1($matrix);
        $originalAndroidImage = $originalImage;
        $canvas->drawBitmap_4($originalAndroidImage->getBitmap_0(), \JR::f32(0.0), \JR::f32(0.0), $paint);
    }
}

\org\allbinary\media\image\AndroidImageUtil::jclinit();

