<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation;

class PointHelper extends \java\lang\Object_ {
    public static $jci_PointHelper = false;
    public static $two = 2.0;

    public static function jclinit() {
        if (self::$jci_PointHelper) {
            return;
        }
        self::$jci_PointHelper = true;
    }

    public function initFields_PointHelper() {
        return $this;
    }
    public function jinit_PointHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_PointHelper();
        return $this;
    }
    public static function getCenterPoint_1($rectangle) {
        $x = (((float) ($rectangle->getX_0())) + \JR::ddiv(((float) ($rectangle->getWidth_0())), self::$two));
        $y = (((float) ($rectangle->getY_0())) + \JR::ddiv(((float) ($rectangle->getHeight_0())), self::$two));
        return \org\allbinary\input\automation\PointFactory::getInstance_2(\JR::d2i($x), \JR::d2i($y));
    }
}

\org\allbinary\input\automation\PointHelper::jclinit();

