<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class RectangleFactory extends \java\lang\Object_ {
    public static $jci_RectangleFactory = false;
    public static $SINGLETON = null;
    public static $ARRAY_OF_ARRAYS = null;

    public static function jclinit() {
        if (self::$jci_RectangleFactory) {
            return;
        }
        self::$jci_RectangleFactory = true;
        self::$SINGLETON = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, 0, 0);
        self::$ARRAY_OF_ARRAYS = \JR::newArray2(0, 0, null);
    }

    public function initFields_RectangleFactory() {
        return $this;
    }

    public function jinit_RectangleFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RectangleFactory();
        return $this;
    }
}

\org\allbinary\graphics\RectangleFactory::jclinit();

