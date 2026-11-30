<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class ProgressCanvasFactory extends \java\lang\Object_ {
    public static $jci_ProgressCanvasFactory = false;
    public static $PROGRESS_FORM_SCREEN = null;

    public static function jclinit() {
        if (self::$jci_ProgressCanvasFactory) {
            return;
        }
        self::$jci_ProgressCanvasFactory = true;
        self::$PROGRESS_FORM_SCREEN = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_ProgressCanvasFactory() {
        return $this;
    }

    public function jinit_ProgressCanvasFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ProgressCanvasFactory();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$PROGRESS_FORM_SCREEN, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$PROGRESS_FORM_SCREEN = (new \org\allbinary\graphics\canvas\transition\progress\LazyProgressCanvas())->jinit_LazyProgressCanvas_3(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        }
        return self::$PROGRESS_FORM_SCREEN;
    }
    public static function getLazyInstance_0() {
        return \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
    }
}

\org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::jclinit();

