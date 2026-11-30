<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\item;

class LayerInterfaceFactoryImageItem extends \org\allbinary\graphics\form\item\ABCustomImageItem {
    public $animationArray = null;
    public $layerInterfaceFactoryInterface = null;
    public static $jci_LayerInterfaceFactoryImageItem = false;

    public static function jclinit() {
        if (self::$jci_LayerInterfaceFactoryImageItem) {
            return;
        }
        self::$jci_LayerInterfaceFactoryImageItem = true;
    }

    public function initFields_LayerInterfaceFactoryImageItem() {
        return $this;
    }
    public function jinit_LayerInterfaceFactoryImageItem_7($label, $img, $layout, $altText, $basicColor, $animationArray, $layerInterfaceFactoryInterface) {
        $this->jinit_ABCustomImageItem_6($label, $img, $layout, $altText, $basicColor, 0);
        $this->initFields_LayerInterfaceFactoryImageItem();
        $this->animationArray = $animationArray;
        $this->layerInterfaceFactoryInterface = $layerInterfaceFactoryInterface;
        return $this;
    }
    public function getLayerInterfaceFactoryInterface_0() {
        return $this->layerInterfaceFactoryInterface;
    }
    public function paintXY_3($graphics, $x, $y) {
        parent::paintXY_3($graphics, $x, $y);
        $index = \count($this->animationArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationArray[$index]->paintXY_3($graphics, $x, $y);
        }
    }
}

\org\allbinary\game\layer\item\LayerInterfaceFactoryImageItem::jclinit();

