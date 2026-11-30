<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class GraphicItemBuilder extends \java\lang\Object_ {
    public static $jci_GraphicItemBuilder = false;

    public static function jclinit() {
        if (self::$jci_GraphicItemBuilder) {
            return;
        }
        self::$jci_GraphicItemBuilder = true;
    }

    public function initFields_GraphicItemBuilder() {
        return $this;
    }
    public function jinit_GraphicItemBuilder_0() {
        $this->jinit_Object_0();
        $this->initFields_GraphicItemBuilder();
        return $this;
    }
    public static function getInstance_1($node) {
        $graphicItemName = $node->getNodeName_0();
        if ((\JS::compareTo_1($graphicItemName, \org\allbinary\graphics\j2me\workarea\tools\PointsDomUtil::getInstance_0()->LINES) == 0)) {
            return (new \org\allbinary\graphics\j2me\workarea\tools\LinesGraphicItem())->jinit_LinesGraphicItem_1($node);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Graphic Item Does Not Exist: ' . \JR::s($graphicItemName))));
        }
    }
}

\org\allbinary\graphics\j2me\workarea\tools\GraphicItemBuilder::jclinit();

