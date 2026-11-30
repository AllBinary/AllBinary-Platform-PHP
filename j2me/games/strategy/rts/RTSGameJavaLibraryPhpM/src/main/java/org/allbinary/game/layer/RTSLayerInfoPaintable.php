<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSLayerInfoPaintable extends \org\allbinary\graphics\paint\InitUpdatePaintable {
    public $initUpdatePaintable = null;
    public static $jci_RTSLayerInfoPaintable = false;

    public static function jclinit() {
        if (self::$jci_RTSLayerInfoPaintable) {
            return;
        }
        self::$jci_RTSLayerInfoPaintable = true;
    }

    public function initFields_RTSLayerInfoPaintable() {
        $this->initUpdatePaintable = \org\allbinary\graphics\paint\NullInitUpdatePaintable::getInstance_0();
        return $this;
    }
    public function jinit_RTSLayerInfoPaintable_0() {
        $this->jinit_InitUpdatePaintable_0();
        $this->initFields_RTSLayerInfoPaintable();
        return $this;
    }
    public function update_0() {
        $this->initUpdatePaintable->update_0();
    }
    public function paint_1($graphics) {
        $this->initUpdatePaintable->paint_1($graphics);
    }
    public function updateRTSLayerInfoInit_1($hudPaintable) {
        $this->initUpdatePaintable = $hudPaintable;
    }
    public function updateRTSLayerInfoSelection_1($hudPaintable) {
        $hudPaintable->updateSelectionInfo_0();
        $this->initUpdatePaintable = $hudPaintable;
    }
}

\org\allbinary\game\layer\RTSLayerInfoPaintable::jclinit();

