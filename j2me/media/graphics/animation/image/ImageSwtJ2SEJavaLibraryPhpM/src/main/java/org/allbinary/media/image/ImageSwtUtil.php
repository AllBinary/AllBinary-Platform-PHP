<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageSwtUtil extends \java\lang\Object_ {
    public static $jci_ImageSwtUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageSwtUtil) {
            return;
        }
        self::$jci_ImageSwtUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageSwtUtil())->jinit_ImageSwtUtil_0();
    }

    public function initFields_ImageSwtUtil() {
        return $this;
    }

    public function jinit_ImageSwtUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageSwtUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\media\image\ImageSwtUtil::jclinit();

