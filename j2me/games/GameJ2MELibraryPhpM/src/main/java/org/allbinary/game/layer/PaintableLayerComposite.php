<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class PaintableLayerComposite extends \org\allbinary\graphics\paint\Paintable {
    public $paintableArray = null;
    public static $jci_PaintableLayerComposite = false;

    public static function jclinit() {
        if (self::$jci_PaintableLayerComposite) {
            return;
        }
        self::$jci_PaintableLayerComposite = true;
    }

    public function initFields_PaintableLayerComposite() {
        return $this;
    }
    public function jinit_PaintableLayerComposite_1($paintableArray) {
        $this->jinit_Paintable_0();
        $this->initFields_PaintableLayerComposite();
        $this->paintableArray = $paintableArray;
        return $this;
    }
    public function paint_1($graphics) {
        $index = \count($this->paintableArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->paintableArray[$index]->paint_1($graphics);
        }
    }
    public function paintThreed_1($graphics) {
        $paintableInterface = null;
        $index = \count($this->paintableArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $paintableInterface = $this->paintableArray[$index];
            $paintableInterface->paintThreed_1($graphics);
        }
    }
}

\org\allbinary\game\layer\PaintableLayerComposite::jclinit();

