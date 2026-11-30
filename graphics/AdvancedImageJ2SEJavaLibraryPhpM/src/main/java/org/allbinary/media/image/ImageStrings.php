<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageStrings extends \java\lang\Object_ {
    public $PNG = null;
    public $PNG_EXTENSION = null;
    public static $jci_ImageStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageStrings) {
            return;
        }
        self::$jci_ImageStrings = true;
        self::$instance = (new \org\allbinary\media\image\ImageStrings())->jinit_ImageStrings_0();
    }

    public function initFields_ImageStrings() {
        $this->PNG = 'PNG';
        $this->PNG_EXTENSION = '.png';
        return $this;
    }

    public function jinit_ImageStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\media\image\ImageStrings::jclinit();

