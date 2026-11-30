<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class ColorCacheable extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterface {
    public $key = null;
    public $color = null;
    public static $jci_ColorCacheable = false;

    public static function jclinit() {
        if (self::$jci_ColorCacheable) {
            return;
        }
        self::$jci_ColorCacheable = true;
    }

    public function initFields_ColorCacheable() {
        return $this;
    }
    public function jinit_ColorCacheable_1($key) {
        $this->jinit_Object_0();
        $this->initFields_ColorCacheable();
        $this->key = $key;
        $this->color = (new \org\allbinary\graphics\color\Color())->jinit_Color_1(\JN::intValue_0(($key)));
        return $this;
    }
    public function getKey_0() {
        return $this->key;
    }
    public function getColor_0() {
        return $this->color;
    }
    public function setColor_1($color) {
        $this->color = $color;
    }
}

\org\allbinary\graphics\color\ColorCacheable::jclinit();

