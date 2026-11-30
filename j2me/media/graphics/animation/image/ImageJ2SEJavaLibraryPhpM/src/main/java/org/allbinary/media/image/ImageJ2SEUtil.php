<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageJ2SEUtil extends \java\lang\Object_ {
    public $TRANSPARENT_COLOR = null;
    public static $jci_ImageJ2SEUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageJ2SEUtil) {
            return;
        }
        self::$jci_ImageJ2SEUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageJ2SEUtil())->jinit_ImageJ2SEUtil_0();
    }

    public function initFields_ImageJ2SEUtil() {
        $this->TRANSPARENT_COLOR = (new \java\awt\Color())->jinit_Color_4(0, 0, 0, 0);
        return $this;
    }

    public function jinit_ImageJ2SEUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageJ2SEUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\media\image\ImageJ2SEUtil::jclinit();

