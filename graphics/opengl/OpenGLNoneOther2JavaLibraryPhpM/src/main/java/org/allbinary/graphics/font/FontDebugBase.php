<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\font;

class FontDebugBase extends \java\lang\Object_ {
    public $SET_FONT = null;
    public static $jci_FontDebugBase = false;
    public static $instanceBase = null;

    public static function jclinit() {
        if (self::$jci_FontDebugBase) {
            return;
        }
        self::$jci_FontDebugBase = true;
        self::$instanceBase = (new \org\allbinary\graphics\font\FontDebugBase())->jinit_FontDebugBase_0();
    }

    public function initFields_FontDebugBase() {
        $this->SET_FONT = 'setFont';
        return $this;
    }

    public function jinit_FontDebugBase_0() {
        $this->jinit_Object_0();
        $this->initFields_FontDebugBase();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceBase;
    }
    public function debugMetrics_4($currentFont, $convertedTextSize, $displayMetrics, $stringBuffer) {
    }
    public function debugDpi_2($densityDpi, $stringBuffer) {
    }
    public function debugDimension_4($currentFont, $convertedTextSize, $longestDimensionTotalPixels, $stringBuffer) {
    }
}

\org\allbinary\graphics\font\FontDebugBase::jclinit();

