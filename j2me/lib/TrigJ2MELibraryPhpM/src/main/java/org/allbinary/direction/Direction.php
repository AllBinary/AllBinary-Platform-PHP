<?php
// Generated Code Do Not Modify
namespace org\allbinary\direction;

class Direction extends \java\lang\Object_ {
    public $name = null;
    public $otherName = null;
    public $value = 0;
    public $frameFactor = 0;
    public static $jci_Direction = false;
    public static $directionArray = null;

    public static function jclinit() {
        if (self::$jci_Direction) {
            return;
        }
        self::$jci_Direction = true;
        self::$directionArray = \JR::newArray(13, null);
    }

    public function initFields_Direction() {
        return $this;
    }
    public function jinit_Direction_4($name, $otherName, $value, $frameFactor) {
        $this->jinit_Object_0();
        $this->initFields_Direction();
        $this->name = $name;
        $this->otherName = $otherName;
        $this->value = $value;
        $this->frameFactor = $frameFactor;
        self::$directionArray[$value] = $this;
        return $this;
    }
    public static function getInstance_1($direction) {
        return self::$directionArray[$direction];
    }
    public function getValue_0() {
        return $this->value;
    }
    public function getFrameFactor_0() {
        return $this->frameFactor;
    }
    public function getOtherName_0() {
        return $this->otherName;
    }
    public function getName_0() {
        return $this->name;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Direction: ');
        $stringBuffer->append_1($this->getName_0());
        $stringBuffer->append_1(' Or: ');
        $stringBuffer->append_1($this->getOtherName_0());
        $stringBuffer->append_1(' Value: ');
        $stringBuffer->appendint_1($this->value);
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\direction\Direction::jclinit();

