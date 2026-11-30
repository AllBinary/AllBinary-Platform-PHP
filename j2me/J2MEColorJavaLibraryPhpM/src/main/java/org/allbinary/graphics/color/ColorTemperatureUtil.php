<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class ColorTemperatureUtil extends \java\lang\Object_ {
    public $basicColorFactory = null;
    public static $jci_ColorTemperatureUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ColorTemperatureUtil) {
            return;
        }
        self::$jci_ColorTemperatureUtil = true;
        self::$instance = (new \org\allbinary\graphics\color\ColorTemperatureUtil())->jinit_ColorTemperatureUtil_0();
    }

    public function initFields_ColorTemperatureUtil() {
        $this->basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        return $this;
    }

    public function jinit_ColorTemperatureUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorTemperatureUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getBasicColor_1($thirdTemp) {
        $basicColor = $this->basicColorFactory->RED;
        if (($thirdTemp > 3700)) {
            $basicColor = $this->basicColorFactory->PURPLE;
        } else if (($thirdTemp > 3200)) {
            $basicColor = $this->basicColorFactory->BLUE;
        } else if (($thirdTemp > 2700)) {
            $basicColor = $this->basicColorFactory->PUCE;
        } else if (($thirdTemp > 2200)) {
            $basicColor = $this->basicColorFactory->WHITE;
        } else if (($thirdTemp > 1700)) {
            $basicColor = $this->basicColorFactory->GREEN;
        } else if (($thirdTemp > 1200)) {
            $basicColor = $this->basicColorFactory->YELLOW;
        } else if (($thirdTemp > 700)) {
            $basicColor = $this->basicColorFactory->ORANGE;
        }
        return $basicColor;
    }
}

\org\allbinary\graphics\color\ColorTemperatureUtil::jclinit();

