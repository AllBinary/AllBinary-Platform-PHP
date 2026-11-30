<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class GraphicItemFactory extends \java\lang\Object_ {
    public $graphicItems = null;
    public $DEFAULT = null;
    public static $jci_GraphicItemFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GraphicItemFactory) {
            return;
        }
        self::$jci_GraphicItemFactory = true;
        self::$instance = (new \org\allbinary\graphics\j2me\workarea\tools\GraphicItemFactory())->jinit_GraphicItemFactory_0();
    }

    public function initFields_GraphicItemFactory() {
        $this->DEFAULT = (new \org\allbinary\graphics\j2me\workarea\tools\SelectionToolFactory())->jinit_SelectionToolFactory_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GraphicItemFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GraphicItemFactory();
        $this->graphicItems = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $this->graphicItems->put_2(\org\allbinary\graphics\j2me\workarea\tools\LinesGraphicItem::getStaticName_0(), (new \org\allbinary\graphics\j2me\workarea\tools\LinesGraphicItemFactory())->jinit_LinesGraphicItemFactory_0());
        return $this;
    }
    public function getInstance_1_String($itemName) {
        $graphicsItemInterfaceFactoryInterface = $this->graphicItems->get_1($itemName);
        if (($graphicsItemInterfaceFactoryInterface === null)) {
            $graphicsItemInterfaceFactoryInterface = $this->DEFAULT;
        }
        return $graphicsItemInterfaceFactoryInterface;
    }
    public function getInstance_1_BasicArrayList($graphicItemNodeList) {
        $numberOfItems = $graphicItemNodeList->size_0();
        $graphicItemHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        if (\org\allbinary\log\LOGGING::contains_1(\org\allbinary\log\LOGGING::$MENUEVENT)) {
        }
        $index = 0;
        for (; ($index < $numberOfItems); $index = \JR::i32($index + 1)) {
            $graphicItem = \org\allbinary\graphics\j2me\workarea\tools\GraphicItemBuilder::getInstance_1($graphicItemNodeList->get_1($index));
            $graphicItemHashMap->put_2($graphicItem->getTreeNode_0(), $graphicItem);
        }
        return $graphicItemHashMap;
    }
    public function getInstance_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->getInstance_1_String($a1);
        }
        if (\JR::isA($a1, 'BasicArrayList')) {
            return $this->getInstance_1_BasicArrayList($a1);
        }
        return $this->getInstance_1_String($a1);
    }
}

\org\allbinary\graphics\j2me\workarea\tools\GraphicItemFactory::jclinit();

