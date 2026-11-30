<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class SelectionToolFactory extends \java\lang\Object_ implements \org\allbinary\graphics\j2me\workarea\tools\GraphicsItemInterfaceFactoryInterface {
    public static $jci_SelectionToolFactory = false;

    public static function jclinit() {
        if (self::$jci_SelectionToolFactory) {
            return;
        }
        self::$jci_SelectionToolFactory = true;
    }

    public function initFields_SelectionToolFactory() {
        return $this;
    }

    public function jinit_SelectionToolFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SelectionToolFactory();
        return $this;
    }
    public function getInstance_1($canvasJPanel) {
        return (new \org\allbinary\graphics\j2me\workarea\tools\SelectionTool())->jinit_SelectionTool_1($canvasJPanel);
    }
}

\org\allbinary\graphics\j2me\workarea\tools\SelectionToolFactory::jclinit();

