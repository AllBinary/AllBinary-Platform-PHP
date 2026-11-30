<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageCompleteUtil extends \java\lang\Object_ {
    public static $jci_ImageCompleteUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageCompleteUtil) {
            return;
        }
        self::$jci_ImageCompleteUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageCompleteUtil())->jinit_ImageCompleteUtil_0();
    }

    public function initFields_ImageCompleteUtil() {
        return $this;
    }

    public function jinit_ImageCompleteUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageCompleteUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function waitForImage_2($image, $name) {
    }
}

\org\allbinary\media\image\ImageCompleteUtil::jclinit();

