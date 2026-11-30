<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class TileLayerItem extends \org\allbinary\graphics\form\item\ABCustomItem implements \org\allbinary\graphics\form\item\ABCustomItemInterface {
    public $tiledLayer = null;
    public static $jci_TileLayerItem = false;

    public static function jclinit() {
        if (self::$jci_TileLayerItem) {
            return;
        }
        self::$jci_TileLayerItem = true;
    }

    public function initFields_TileLayerItem() {
        return $this;
    }
    public function jinit_TileLayerItem_6($label, $tiledLayer, $layout, $altText, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ABCustomItem_3($label, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_TileLayerItem();
        $this->tiledLayer = $tiledLayer;
        return $this;
    }
    public function setOwner_1_Screen($owner) {
    }
    public function getMinimumWidth_0() {
        return $this->tiledLayer->getWidth_0();
    }
    public function getMinimumHeight_0() {
        return $this->tiledLayer->getHeight_0();
    }
    public function getMinContentHeight_0() {
        return $this->tiledLayer->getHeight_0();
    }
    public function getMinContentWidth_0() {
        return $this->tiledLayer->getWidth_0();
    }
    public function getPrefContentHeight_1($width) {
        return $this->tiledLayer->getHeight_0();
    }
    public function getPrefContentWidth_1($height) {
        return $this->tiledLayer->getWidth_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->tiledLayer->setPosition_3($x, $y, $this->tiledLayer->getZP_0());
        $this->tiledLayer->paint_1($graphics);
    }
    public function paintUnselected_3($graphics, $x, $y) {
    }
    public function getLabel_0() {
        return parent::getLabel_0();
    }
    public function setOwner_1_Displayable($a1) {
        return parent::setOwner_1_Displayable($a1);
    }
    public function setOwner_1($a1) {
        if (\JR::isA($a1, 'Screen')) {
            return $this->setOwner_1_Screen($a1);
        }
        if (\JR::isA($a1, 'Displayable')) {
            return $this->setOwner_1_Displayable($a1);
        }
        return $this->setOwner_1_Screen($a1);
    }
}

\org\allbinary\game\layer\TileLayerItem::jclinit();

