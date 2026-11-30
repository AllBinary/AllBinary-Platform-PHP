<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class BasicLayerPlacement extends \java\lang\Object_ {
    public $layerType = null;
    public $width = 0;
    public $height = 0;
    public static $jci_BasicLayerPlacement = false;

    public static function jclinit() {
        if (self::$jci_BasicLayerPlacement) {
            return;
        }
        self::$jci_BasicLayerPlacement = true;
    }

    public function initFields_BasicLayerPlacement() {
        return $this;
    }
    public function jinit_BasicLayerPlacement_3($layerType, $width, $height) {
        $this->jinit_Object_0();
        $this->initFields_BasicLayerPlacement();
        $this->layerType = $layerType;
        $this->width = $width;
        $this->height = $height;
        return $this;
    }
    public function getWidth_0() {
        return $this->width;
    }
    public function getHeight_0() {
        return $this->height;
    }
    public function getLayerType_0() {
        return $this->layerType;
    }
    public function setLayerType_1($layerType) {
        $this->layerType = $layerType;
    }
}

\org\allbinary\game\layer\BasicLayerPlacement::jclinit();

