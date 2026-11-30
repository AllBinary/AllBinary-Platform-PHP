<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\pixel;

class PixelDelta extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterface {
    public $point = null;
    public $colorDelta = null;
    public $key = null;
    public static $jci_PixelDelta = false;

    public static function jclinit() {
        if (self::$jci_PixelDelta) {
            return;
        }
        self::$jci_PixelDelta = true;
    }

    public function initFields_PixelDelta() {
        return $this;
    }
    public function jinit_PixelDelta_2($point, $colorDelta) {
        $this->jinit_Object_0();
        $this->initFields_PixelDelta();
        $this->setPoint_1($point);
        $this->setColorDelta_1($colorDelta);
        $this->key = \org\allbinary\media\image\comparison\pixel\PixelDelta::getKey_2($this->getPoint_0(), $this->getColorDelta_0());
        return $this;
    }
    public function getKey_0() {
        return $this->key;
    }
    public static function getKey_2($point, $colorDelta) {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->appendint_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($point))->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->UNDERSCORE)->append_1(\JV::toString_0($colorDelta->getKey_0()))->toString_0();
    }
    public function getPoint_0() {
        return $this->point;
    }
    public function setPoint_1($point) {
        $this->point = $point;
    }
    public function getColorDelta_0() {
        return $this->colorDelta;
    }
    public function setColorDelta_1($colorDelta) {
        $this->colorDelta = $colorDelta;
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('PixelDelta: Point: ')->append_1($this->point->toString_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->colorDelta->toString_0())->toString_0();
    }
}

\org\allbinary\media\image\comparison\pixel\PixelDelta::jclinit();

