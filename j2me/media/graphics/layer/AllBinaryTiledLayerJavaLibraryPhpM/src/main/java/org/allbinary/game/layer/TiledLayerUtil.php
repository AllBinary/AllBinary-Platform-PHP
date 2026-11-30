<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class TiledLayerUtil extends \java\lang\Object_ {
    public static $jci_TiledLayerUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TiledLayerUtil) {
            return;
        }
        self::$jci_TiledLayerUtil = true;
        self::$instance = (new \org\allbinary\game\layer\TiledLayerUtil())->jinit_TiledLayerUtil_0();
    }

    public function initFields_TiledLayerUtil() {
        return $this;
    }

    public function jinit_TiledLayerUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_TiledLayerUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function keepOnBorderdMapX_4($terrainTiledLayer, $x, $width, $mapBorderBufferWidth) {
        $newX = $x;
        $maxRight = \JR::i32(\JR::i32($terrainTiledLayer->getWidth_0() - $width) - $mapBorderBufferWidth);
        if ((\JR::i32($x + $width) > $maxRight)) {
            $newX = $maxRight;
        }
        if (($x < $mapBorderBufferWidth)) {
            $newX = $mapBorderBufferWidth;
        }
        return $newX;
    }
    public function keepOnBorderdMapY_4($terrainTiledLayer, $y, $height, $mapBorderBufferHeight) {
        $newY = $y;
        $maxBottom = \JR::i32(\JR::i32($terrainTiledLayer->getHeight_0() - $height) - $mapBorderBufferHeight);
        if ((\JR::i32($y + $height) > $maxBottom)) {
            $newY = $maxBottom;
        }
        if (($y < $mapBorderBufferHeight)) {
            $newY = $mapBorderBufferHeight;
        }
        return $newY;
    }
    public function keepOnMapX_3($terrainTiledLayer, $x, $width) {
        $newX = $x;
        $maxRight = \JR::i32($terrainTiledLayer->getWidth_0() - $width);
        if (($x >= $maxRight)) {
            $newX = $maxRight;
        }
        if (($x < 0)) {
            $newX = 0;
        }
        return $newX;
    }
    public function keepOnMapY_3($terrainTiledLayer, $y, $height) {
        $newY = $y;
        $maxBottom = \JR::i32($terrainTiledLayer->getHeight_0() - $height);
        if (($y >= $maxBottom)) {
            $newY = $maxBottom;
        }
        if (($y < 0)) {
            $newY = 0;
        }
        return $newY;
    }
}

\org\allbinary\game\layer\TiledLayerUtil::jclinit();

