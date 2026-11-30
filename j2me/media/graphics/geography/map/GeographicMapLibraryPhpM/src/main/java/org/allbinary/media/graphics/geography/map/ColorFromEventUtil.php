<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class ColorFromEventUtil extends \java\lang\Object_ {
    public $YELLOW = null;
    public $COLOR_INT = 0;
    public static $jci_ColorFromEventUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ColorFromEventUtil) {
            return;
        }
        self::$jci_ColorFromEventUtil = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\ColorFromEventUtil())->jinit_ColorFromEventUtil_0();
    }

    public function initFields_ColorFromEventUtil() {
        $this->YELLOW = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->YELLOW;
        $this->COLOR_INT = $this->YELLOW->intValue_0();
        return $this;
    }

    public function jinit_ColorFromEventUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorFromEventUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getForegroundColor_1($gameCanvasInterface) {
        $color = $this->YELLOW;
        $geographicMapCompositeInterface = $gameCanvasInterface->getLayerManager_0();
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        if (($geographicMapInterface !== null)) {
            $foregroundBasicColor = $geographicMapInterface->getForegroundBasicColor_0();
            $color = $foregroundBasicColor;
        }
        return $color;
    }
}

\org\allbinary\media\graphics\geography\map\ColorFromEventUtil::jclinit();

