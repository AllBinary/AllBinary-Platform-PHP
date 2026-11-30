<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class DemoCanvasProgressUtil extends \java\lang\Object_ {
    public static $jci_DemoCanvasProgressUtil = false;

    public static function jclinit() {
        if (self::$jci_DemoCanvasProgressUtil) {
            return;
        }
        self::$jci_DemoCanvasProgressUtil = true;
    }

    public function initFields_DemoCanvasProgressUtil() {
        return $this;
    }

    public function jinit_DemoCanvasProgressUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_DemoCanvasProgressUtil();
        return $this;
    }
    public static function showProgress_1($demoCanvas) {
        \org\allbinary\game\displayable\canvas\DemoCanvasProgressUtil::showProgressOptionallyInTheBackground_2($demoCanvas, false);
    }
    public static function showProgressOptionallyInTheBackground_2($demoCanvas, $background) {
        $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
        $progressCanvas->startBackground_1($background);
        $paintableArray = \JR::newArray(2, null);
        $paintableArray[0] = $progressCanvas;
        $paintableArray[1] = $demoCanvas->getDefaultPaintableInterface_0();
        $demoCanvas->setDefaultPaintableInterface_1((new \org\allbinary\graphics\paint\PaintableComposite())->jinit_PaintableComposite_1($paintableArray));
        $demoCanvas->setPaintableInterface_1($demoCanvas->getDefaultPaintableInterface_0());
    }
}

\org\allbinary\game\displayable\canvas\DemoCanvasProgressUtil::jclinit();

