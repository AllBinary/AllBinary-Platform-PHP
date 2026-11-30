<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class Rectangle extends \java\lang\Object_ {
    public $point = null;
    public $width = 0;
    public $height = 0;
    public static $jci_Rectangle = false;

    public static function jclinit() {
        if (self::$jci_Rectangle) {
            return;
        }
        self::$jci_Rectangle = true;
    }

    public function initFields_Rectangle() {
        return $this;
    }
    public function jinit_Rectangle_3($point, $width, $height) {
        $this->jinit_Object_0();
        $this->initFields_Rectangle();
        $this->point = $point;
        $this->width = $width;
        $this->height = $height;
        return $this;
    }
    public function getPoint_0() {
        return $this->point;
    }
    public function setPoint_1($point) {
        $this->point = $point;
    }
    public function getMaxX_0() {
        return \JR::i32($this->point->getX_0() + $this->width);
    }
    public function getMaxY_0() {
        return \JR::i32($this->point->getY_0() + $this->height);
    }
    public function getWidth_0() {
        return $this->width;
    }
    public function setWidth_1($width) {
        $this->width = $width;
    }
    public function getHeight_0() {
        return $this->height;
    }
    public function setHeight_1($height) {
        $this->height = $height;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->getPoint_0()->toString_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->WIDTH_LABEL);
        $stringBuffer->appendint_1($this->getWidth_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->HEIGHT_LABEL);
        $stringBuffer->appendint_1($this->getHeight_0());
        $stringBuffer->append_1(' MaxX: ');
        $stringBuffer->appendint_1($this->getMaxX_0());
        $stringBuffer->append_1(' MaxY: ');
        $stringBuffer->appendint_1($this->getMaxY_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\graphics\Rectangle::jclinit();

