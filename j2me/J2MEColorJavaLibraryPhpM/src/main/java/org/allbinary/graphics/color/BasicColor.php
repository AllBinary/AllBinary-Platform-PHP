<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class BasicColor extends \java\lang\Object_ {
    public $name = null;
    public $value = 0;
    public $redComponent = 0.0;
    public $greenComponent = 0.0;
    public $blueComponent = 0.0;
    public $alphaComponent = 0.0;
    public $red = 0;
    public $green = 0;
    public $blue = 0;
    public $alpha = 0;
    public static $jci_BasicColor = false;

    public static function jclinit() {
        if (self::$jci_BasicColor) {
            return;
        }
        self::$jci_BasicColor = true;
    }

    public function initFields_BasicColor() {
        return $this;
    }
    public function jinit_BasicColor_3($alphaValue, $value, $name) {
        $this->jinit_Object_0();
        $this->initFields_BasicColor();
        $this->name = $name;
        $tempValue = 0;
        $basicColorUtil = \org\allbinary\graphics\color\BasicColorUtil::getInstance_0();
        if ($basicColorUtil->isAlpha) {
            if ($basicColorUtil->ffOpaque) {
                $tempValue = ($alphaValue | $value);
            } else {
                $tempValue = (0x00000000 | $value);
            }
        } else {
            $tempValue = $value;
        }
        $alphaInt = (((\JR::shr($tempValue, 24)) & 255));
        $this->alpha = \JR::i16($alphaInt);
        $this->alphaComponent = \JR::f32(\JR::ddiv((\JR::f32($alphaInt)), 255.0));
        $redInt = (((\JR::shr($tempValue, 16)) & 255));
        $this->red = \JR::i16($redInt);
        $this->redComponent = \JR::f32(\JR::ddiv((\JR::f32($redInt)), 255.0));
        $greenInt = (((\JR::shr($tempValue, 8)) & 255));
        $this->green = \JR::i16($greenInt);
        $this->greenComponent = \JR::f32(\JR::ddiv((\JR::f32($greenInt)), 255.0));
        $blueInt = ((($tempValue) & 255));
        $this->blue = \JR::i16($blueInt);
        $this->blueComponent = \JR::f32(\JR::ddiv((\JR::f32($blueInt)), 255.0));
        $this->value = $tempValue;
        return $this;
    }
    public function intValue_0() {
        return $this->value;
    }
    public function toInt_0() {
        return $this->value;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('BasicColor: ');
        $stringBuffer->append_1('Alpha: ');
        $stringBuffer->appendshort_1($this->alpha);
        $stringBuffer->append_1(' Red: ');
        $stringBuffer->appendshort_1($this->red);
        $stringBuffer->append_1(' Green: ');
        $stringBuffer->appendshort_1($this->green);
        $stringBuffer->append_1(' Blue: ');
        $stringBuffer->appendshort_1($this->blue);
        $stringBuffer->append_1(' Value: ');
        $stringBuffer->appendint_1($this->value);
        return $stringBuffer->toString_0();
    }
    public function getName_0() {
        return $this->name;
    }
    public function getRedComponent_0() {
        return $this->redComponent;
    }
    public function getGreenComponent_0() {
        return $this->greenComponent;
    }
    public function getBlueComponent_0() {
        return $this->blueComponent;
    }
    public function getAlphaComponent_0() {
        return $this->alphaComponent;
    }
}

\org\allbinary\graphics\color\BasicColor::jclinit();

