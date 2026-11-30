<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class PaintableToImageUtil extends \java\lang\Object_ {
    public static $jci_PaintableToImageUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PaintableToImageUtil) {
            return;
        }
        self::$jci_PaintableToImageUtil = true;
        self::$instance = (new \org\allbinary\image\PaintableToImageUtil())->jinit_PaintableToImageUtil_0();
    }

    public function initFields_PaintableToImageUtil() {
        return $this;
    }

    public function jinit_PaintableToImageUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PaintableToImageUtil();
        return $this;
    }
    public static function getImage_3($paintableInterface, $width, $height) {
        $image = \org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0()->get_3(\JR::getClass(self::$instance)->getName_0(), $width, $height);
        $graphics = $image->getGraphics_0();
        $paintableInterface->paint_1($graphics);
        return $image;
    }
}

\org\allbinary\image\PaintableToImageUtil::jclinit();

