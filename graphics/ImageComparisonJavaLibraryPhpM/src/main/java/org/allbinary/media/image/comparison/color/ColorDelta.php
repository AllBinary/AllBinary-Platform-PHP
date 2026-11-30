<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\color;

class ColorDelta extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterface {
    public $rgb1 = 0;
    public $rgb2 = 0;
    public $key = null;
    public static $jci_ColorDelta = false;

    public static function jclinit() {
        if (self::$jci_ColorDelta) {
            return;
        }
        self::$jci_ColorDelta = true;
    }

    public function initFields_ColorDelta() {
        return $this;
    }
    public function jinit_ColorDelta_2($rgb1, $rgb2) {
        $this->jinit_Object_0();
        $this->initFields_ColorDelta();
        $this->setRgb1_1($rgb1);
        $this->setRgb2_1($rgb2);
        $this->key = \org\allbinary\media\image\comparison\color\ColorDelta::getKey_2($rgb1, $rgb2);
        return $this;
    }
    public function getKey_0() {
        return $this->key;
    }
    public static function getKey_2($rgb1, $rgb2) {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\java\lang\Integer::toString_1($rgb1))->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->UNDERSCORE)->append_1(\java\lang\Integer::toString_1($rgb2))->toString_0();
    }
    public function getRgb1_0() {
        return $this->rgb1;
    }
    public function setRgb1_1($rgb1) {
        $this->rgb1 = $rgb1;
    }
    public function getRgb2_0() {
        return $this->rgb2;
    }
    public function setRgb2_1($rgb2) {
        $this->rgb2 = $rgb2;
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('ColorDelta: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($this->getKey_0()))->append_1(' RGB1: ')->appendint_1($this->getRgb1_0())->append_1(' RGB2: ')->appendint_1($this->getRgb2_0())->toString_0();
    }
}

\org\allbinary\media\image\comparison\color\ColorDelta::jclinit();

