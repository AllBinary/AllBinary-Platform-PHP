<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\graphics\hud;

class HudGraphicsPosition extends \java\lang\Object_ {
    public $anchor = 0;
    public $point = null;
    public static $jci_HudGraphicsPosition = false;
    public static $NULL_HUD_GRAPHICS_POSITION = null;

    public static function jclinit() {
        if (self::$jci_HudGraphicsPosition) {
            return;
        }
        self::$jci_HudGraphicsPosition = true;
        self::$NULL_HUD_GRAPHICS_POSITION = (new \org\allbinary\game\graphics\hud\HudGraphicsPosition())->jinit_HudGraphicsPosition_2(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, 9);
    }

    public function initFields_HudGraphicsPosition() {
        $this->point = \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO;
        return $this;
    }
    public function jinit_HudGraphicsPosition_2($point, $anchor) {
        $this->jinit_Object_0();
        $this->initFields_HudGraphicsPosition();
        $this->setAnchor_1($anchor);
        $this->setPoint_1($point);
        return $this;
    }
    public function getAnchor_0() {
        return $this->anchor;
    }
    public function setAnchor_1($anchor) {
        $this->anchor = $anchor;
    }
    public function getPoint_0() {
        return $this->point;
    }
    public function setPoint_1($point) {
        $this->point = $point;
    }
}

\org\allbinary\game\graphics\hud\HudGraphicsPosition::jclinit();

