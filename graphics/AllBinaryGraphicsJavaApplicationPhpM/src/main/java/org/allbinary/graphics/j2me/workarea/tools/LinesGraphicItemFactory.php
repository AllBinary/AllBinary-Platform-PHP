<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class LinesGraphicItemFactory extends \java\lang\Object_ implements \org\allbinary\graphics\j2me\workarea\tools\GraphicsItemInterfaceFactoryInterface {
    public static $jci_LinesGraphicItemFactory = false;

    public static function jclinit() {
        if (self::$jci_LinesGraphicItemFactory) {
            return;
        }
        self::$jci_LinesGraphicItemFactory = true;
    }

    public function initFields_LinesGraphicItemFactory() {
        return $this;
    }

    public function jinit_LinesGraphicItemFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LinesGraphicItemFactory();
        return $this;
    }
    public function getInstance_1($canvasJPanel) {
        return (new \org\allbinary\graphics\j2me\workarea\tools\LinesGraphicItem())->jinit_LinesGraphicItem_0();
    }
}

\org\allbinary\graphics\j2me\workarea\tools\LinesGraphicItemFactory::jclinit();

