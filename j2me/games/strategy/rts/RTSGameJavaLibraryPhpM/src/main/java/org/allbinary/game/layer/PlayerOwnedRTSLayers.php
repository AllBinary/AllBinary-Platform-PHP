<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class PlayerOwnedRTSLayers extends \java\lang\Object_ {
    public $rtsLayerList = null;
    public static $jci_PlayerOwnedRTSLayers = false;

    public static function jclinit() {
        if (self::$jci_PlayerOwnedRTSLayers) {
            return;
        }
        self::$jci_PlayerOwnedRTSLayers = true;
    }

    public function initFields_PlayerOwnedRTSLayers() {
        $this->rtsLayerList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_PlayerOwnedRTSLayers_0() {
        $this->jinit_Object_0();
        $this->initFields_PlayerOwnedRTSLayers();
        return $this;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('All: ');
        $stringBuffer->appendint_1($this->rtsLayerList->size_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\layer\PlayerOwnedRTSLayers::jclinit();

