<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\canvas;

class ABToGBUtil extends \java\lang\Object_ {
    public $abCanvas = null;
    public $allBinaryGameLayerManager = null;
    public static $jci_ABToGBUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ABToGBUtil) {
            return;
        }
        self::$jci_ABToGBUtil = true;
        self::$instance = (new \org\allbinary\game\canvas\ABToGBUtil())->jinit_ABToGBUtil_0();
    }

    public function initFields_ABToGBUtil() {
        $this->abCanvas = \javax\microedition\lcdui\NullCanvas::$NULL_CANVAS;
        $this->allBinaryGameLayerManager = \org\allbinary\game\layer\AllBinaryGameLayerManager::getNullInstance_0();
        return $this;
    }

    public function jinit_ABToGBUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ABToGBUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\canvas\ABToGBUtil::jclinit();

