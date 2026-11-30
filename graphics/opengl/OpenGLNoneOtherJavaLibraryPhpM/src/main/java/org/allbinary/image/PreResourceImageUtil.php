<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class PreResourceImageUtil extends \java\lang\Object_ {
    public static $jci_PreResourceImageUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PreResourceImageUtil) {
            return;
        }
        self::$jci_PreResourceImageUtil = true;
        self::$instance = (new \org\allbinary\image\PreResourceImageUtil())->jinit_PreResourceImageUtil_0();
    }

    public function initFields_PreResourceImageUtil() {
        return $this;
    }

    public function jinit_PreResourceImageUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PreResourceImageUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function encapsulate_1($image) {
        return $image;
    }
    public function updateGL_2($gl, $image) {
    }
    public function update_2($graphics, $image) {
    }
}

\org\allbinary\image\PreResourceImageUtil::jclinit();

