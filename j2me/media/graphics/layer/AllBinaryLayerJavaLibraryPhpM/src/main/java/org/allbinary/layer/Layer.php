<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class Layer extends \java\lang\Object_ {
    public $logUtil = null;
    public $x = 0;
    public $y = 0;
    public $z = 0;
    public $width = 0;
    public $height = 0;
    public $visible = false;
    public static $jci_Layer = false;
    public static $ID = null;

    public static function jclinit() {
        if (self::$jci_Layer) {
            return;
        }
        self::$jci_Layer = true;
        self::$ID = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0);
    }

    public function initFields_Layer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->z = 3;
        $this->visible = true;
        return $this;
    }
    public function jinit_Layer_2($width, $height) {
        $this->jinit_Object_0();
        $this->initFields_Layer();
        $this->setLayerWidth_1($width);
        $this->setLayerHeight_1($height);
        return $this;
    }
    public function setPosition_3($x, $y, $z) {
        $this->x = $x;
        $this->y = $y;
        $this->z = $z;
    }
    public function moveDXY_2($dx, $dy) {
        $this->x = \JR::i32($this->x + $dx);
        $this->y = \JR::i32($this->y + $dy);
    }
    public function moveDXYZ_3($dx, $dy, $dz) {
        $this->x = \JR::i32($this->x + $dx);
        $this->y = \JR::i32($this->y + $dy);
        $this->z = \JR::i32($this->z + $dz);
    }
    public function getXP_0() {
        return $this->x;
    }
    public function getYP_0() {
        return $this->y;
    }
    public function getZP_0() {
        return $this->z;
    }
    public function getWidth_0() {
        return $this->width;
    }
    public function getHeight_0() {
        return $this->height;
    }
    public function getDepth_0() {
        return 0;
    }
    public function setVisible_1($visible) {
        $this->visible = $visible;
    }
    public function isVisible_0() {
        return $this->visible;
    }
    public function paint_1($graphics) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $canvasStrings = \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0();
        $this->logUtil->putF_3($commonStrings->NOT_IMPLEMENTED, $this, $canvasStrings->PAINT);
    }
    public function setLayerWidth_1($width) {
        if (($width < 0)) {
            throw \JR::t((new \java\lang\IllegalArgumentException())->jinit_IllegalArgumentException_0());
        }
        $this->width = $width;
    }
    public function setLayerHeight_1($height) {
        if (($height < 0)) {
            throw \JR::t((new \java\lang\IllegalArgumentException())->jinit_IllegalArgumentException_0());
        }
        $this->height = $height;
    }
    public function toStringAppend_1($stringBuffer) {
    }
}

\org\allbinary\layer\Layer::jclinit();

