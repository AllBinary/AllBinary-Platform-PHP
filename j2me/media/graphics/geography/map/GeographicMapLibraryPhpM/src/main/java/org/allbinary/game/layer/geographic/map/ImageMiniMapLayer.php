<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\geographic\map;

class ImageMiniMapLayer extends \org\allbinary\game\layer\geographic\map\MiniMapLayer {
    public $image = null;
    public $anchor = 0;
    public static $jci_ImageMiniMapLayer = false;

    public static function jclinit() {
        if (self::$jci_ImageMiniMapLayer) {
            return;
        }
        self::$jci_ImageMiniMapLayer = true;
    }

    public function initFields_ImageMiniMapLayer() {
        $this->image = \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_ImageMiniMapLayer_2($geographicMapInterface, $viewPosition) {
        $this->jinit_MiniMapLayer_2($geographicMapInterface, $viewPosition);
        $this->initFields_ImageMiniMapLayer();
        return $this;
    }
    public function init_0() {
        $aWidth = $this->allBinaryTiledLayer->getWidth_0();
        $aHeight = $this->allBinaryTiledLayer->getHeight_0();
        $this->image = \org\allbinary\image\PaintableToImageUtil::getImage_3($this->allBinaryTiledLayer, $aWidth, $aHeight);
    }
    public function paint_1($graphics) {
        $graphics->drawImage_4($this->image, $this->x, $this->y, $this->anchor);
        $this->paintDots_1($graphics);
    }
}

\org\allbinary\game\layer\geographic\map\ImageMiniMapLayer::jclinit();

