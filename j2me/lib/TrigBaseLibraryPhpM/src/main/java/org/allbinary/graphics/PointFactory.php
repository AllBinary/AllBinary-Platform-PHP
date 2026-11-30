<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class PointFactory extends \java\lang\Object_ {
    public $ZERO_ZERO = null;
    public static $jci_PointFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PointFactory) {
            return;
        }
        self::$jci_PointFactory = true;
        self::$instance = (new \org\allbinary\graphics\PointFactory())->jinit_PointFactory_0();
    }

    public function initFields_PointFactory() {
        $this->ZERO_ZERO = $this->createXYZ_3(0, 0, 0);
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_0() {
    }
    public function jinit_PointFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PointFactory();
        return $this;
    }
    public function createXY_2($x, $y) {
        return (new \org\allbinary\graphics\GPoint())->jinit_GPoint_3($x, $y, 0);
    }
    public function createXYZ_3($x, $y, $z) {
        return (new \org\allbinary\graphics\GPoint())->jinit_GPoint_3($x, $y, $z);
    }
}

\org\allbinary\graphics\PointFactory::jclinit();

