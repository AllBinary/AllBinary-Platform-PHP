<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class BasicColorSetUtil extends \java\lang\Object_ {
    public static $jci_BasicColorSetUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicColorSetUtil) {
            return;
        }
        self::$jci_BasicColorSetUtil = true;
        self::$instance = (new \org\allbinary\graphics\color\BasicColorSetUtil())->jinit_BasicColorSetUtil_0();
    }

    public function initFields_BasicColorSetUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BasicColorSetUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicColorSetUtil();
        return $this;
    }
    public function setBasicColorP_2($graphics, $basicColor) {
        $graphics->setColor_1($basicColor->intValue_0());
    }
    public function setBasicColorP3_3($graphics, $basicColor, $value) {
        $graphics->setColor_1($value);
    }
}

\org\allbinary\graphics\color\BasicColorSetUtil::jclinit();

