<?php
// Generated Code Do Not Modify
namespace javax\microedition\lcdui;

class ChoiceGroupImageFactory extends \java\lang\Object_ {
    public $multiOff = null;
    public $multiOn = null;
    public $radioOff = null;
    public $radioOn = null;
    public $midpUtil = null;
    public $imgMultiOffO = null;
    public $imgMultiOnO = null;
    public $imgRadioOffO = null;
    public $imgRadioOnO = null;
    public $imgMultiOff = null;
    public $imgMultiOn = null;
    public $imgRadioOff = null;
    public $imgRadioOn = null;
    public $imageArray = null;
    public static $jci_ChoiceGroupImageFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ChoiceGroupImageFactory) {
            return;
        }
        self::$jci_ChoiceGroupImageFactory = true;
        self::$instance = (new \javax\microedition\lcdui\ChoiceGroupImageFactory())->jinit_ChoiceGroupImageFactory_0();
    }

    public function initFields_ChoiceGroupImageFactory() {
        $this->multiOff = \JR::arr([\JR::i8(-119), 80, 78, 71, 13, 10, 26, 10, 0, 0, 0, 13, 73, 72, 68, 82, 0, 0, 0, 10, 0, 0, 0, 11, 2, 3, 0, 0, 0, 59, 0, \JR::i8(-12), \JR::i8(-117), 0, 0, 0, 6, 80, 76, 84, 69, \JR::i8(-1), \JR::i8(-1), \JR::i8(-1), \JR::i8(-69), \JR::i8(-69), \JR::i8(-69), \JR::i8(-57), 75, \JR::i8(-33), \JR::i8(-8), 0, 0, 0, 30, 73, 68, 65, 84, 120, \JR::i8(-38), 99, 96, 96, 96, 96, 12, 101, \JR::i8(-8), \JR::i8(-51), \JR::i8(-32), \JR::i8(-64), 32, \JR::i8(-64), \JR::i8(-60), \JR::i8(-64), \JR::i8(-64), \JR::i8(-128), 11, 51, \JR::i8(-122), 50, \JR::i8(-4), 6, 0, 63, 116, 3, 1, 53, \JR::i8(-108), 39, \JR::i8(-26), 0, 0, 0, 0, 73, 69, 78, 68, \JR::i8(-82), 66, 96, \JR::i8(-126)]);
        $this->multiOn = \JR::arr([\JR::i8(-119), 80, 78, 71, 13, 10, 26, 10, 0, 0, 0, 13, 73, 72, 68, 82, 0, 0, 0, 10, 0, 0, 0, 11, 2, 3, 0, 0, 0, 59, 0, \JR::i8(-12), \JR::i8(-117), 0, 0, 0, 12, 80, 76, 84, 69, \JR::i8(-1), \JR::i8(-1), \JR::i8(-1), \JR::i8(-69), \JR::i8(-69), \JR::i8(-69), 106, 106, 106, 2, 2, 2, 106, \JR::i8(-103), 14, \JR::i8(-47), 0, 0, 0, 53, 73, 68, 65, 84, 120, \JR::i8(-38), 99, 96, 96, 124, \JR::i8(-64), \JR::i8(-16), \JR::i8(-1), \JR::i8(-77), 3, \JR::i8(-45), 65, \JR::i8(-111), 15, 76, 12, 108, 12, 76, 12, \JR::i8(-4), 12, 76, 12, 18, 12, 76, \JR::i8(-68), 127, 24, \JR::i8(-104), 126, 45, 96, 96, \JR::i8(-7), \JR::i8(-11), \JR::i8(-109), \JR::i8(-127), \JR::i8(-23), \JR::i8(-65), 3, 3, \JR::i8(-29), 127, \JR::i8(-122), \JR::i8(-113), 0, 5, 37, 12, \JR::i8(-34), 1, \JR::i8(-99), \JR::i8(-83), 100, 0, 0, 0, 0, 73, 69, 78, 68, \JR::i8(-82), 66, 96, \JR::i8(-126)]);
        $this->radioOff = \JR::arr([\JR::i8(-119), 80, 78, 71, 13, 10, 26, 10, 0, 0, 0, 13, 73, 72, 68, 82, 0, 0, 0, 11, 0, 0, 0, 11, 2, 3, 0, 0, 0, \JR::i8(-44), \JR::i8(-62), \JR::i8(-97), \JR::i8(-75), 0, 0, 0, 9, 80, 76, 84, 69, \JR::i8(-1), \JR::i8(-1), \JR::i8(-1), \JR::i8(-69), \JR::i8(-69), \JR::i8(-69), 106, 106, 106, \JR::i8(-44), 13, \JR::i8(-1), \JR::i8(-24), 0, 0, 0, 42, 73, 68, 65, 84, 120, \JR::i8(-38), 99, 96, 90, \JR::i8(-59), \JR::i8(-64), 32, \JR::i8(-63), 48, \JR::i8(-127), 65, \JR::i8(-127), 65, \JR::i8(-127), 41, \JR::i8(-127), \JR::i8(-31), 5, 19, 3, 3, 3, 50, 102, 80, 96, 80, 96, \JR::i8(-6), \JR::i8(-63), 80, \JR::i8(-64), \JR::i8(-64), \JR::i8(-76), \JR::i8(-118), 1, 0, 113, 24, 5, 61, 73, \JR::i8(-68), \JR::i8(-100), 98, 0, 0, 0, 0, 73, 69, 78, 68, \JR::i8(-82), 66, 96, \JR::i8(-126)]);
        $this->radioOn = \JR::arr([\JR::i8(-119), 80, 78, 71, 13, 10, 26, 10, 0, 0, 0, 13, 73, 72, 68, 82, 0, 0, 0, 11, 0, 0, 0, 11, 2, 3, 0, 0, 0, \JR::i8(-44), \JR::i8(-62), \JR::i8(-97), \JR::i8(-75), 0, 0, 0, 12, 80, 76, 84, 69, \JR::i8(-1), \JR::i8(-1), \JR::i8(-1), \JR::i8(-69), \JR::i8(-69), \JR::i8(-69), 106, 106, 106, 2, 2, 2, 106, \JR::i8(-103), 14, \JR::i8(-47), 0, 0, 0, 50, 73, 68, 65, 84, 120, \JR::i8(-38), 5, \JR::i8(-63), 65, 13, 0, 32, 12, 4, \JR::i8(-63), \JR::i8(-19), \JR::i8(-11), \JR::i8(-117), 1, 18, 68, \JR::i8(-100), 10, 52, 19, 94, 72, 64, 17, 101, \JR::i8(-122), 44, \JR::i8(-44), \JR::i8(-29), 98, \JR::i8(-52), 89, 77, \JR::i8(-102), 40, 2, 85, \JR::i8(-95), \JR::i8(-73), \JR::i8(-63), \JR::i8(-104), \JR::i8(-63), 37, \JR::i8(-117), 15, \JR::i8(-40), 119, 10, 41, 78, 26, \JR::i8(-79), 59, 0, 0, 0, 0, 73, 69, 78, 68, \JR::i8(-82), 66, 96, \JR::i8(-126)]);
        $this->midpUtil = \org\allbinary\MIDPUtil::getInstance_0();
        $this->imgMultiOffO = $this->midpUtil->createImageFromByteArray_3($this->multiOff, 0, \count($this->multiOff));
        $this->imgMultiOnO = $this->midpUtil->createImageFromByteArray_3($this->multiOn, 0, \count($this->multiOn));
        $this->imgRadioOffO = $this->midpUtil->createImageFromByteArray_3($this->radioOff, 0, \count($this->radioOff));
        $this->imgRadioOnO = $this->midpUtil->createImageFromByteArray_3($this->radioOn, 0, \count($this->radioOn));
        $this->imgMultiOff = $this->imgMultiOffO;
        $this->imgMultiOn = $this->imgMultiOnO;
        $this->imgRadioOff = $this->imgRadioOffO;
        $this->imgRadioOn = $this->imgRadioOnO;
        $this->imageArray = \JR::arr([$this->imgMultiOff, $this->imgMultiOn, $this->imgRadioOff, $this->imgRadioOn]);
        return $this;
    }

    public function jinit_ChoiceGroupImageFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ChoiceGroupImageFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getImageArray_0() {
        return $this->imageArray;
    }
    public function init_1($imageArray) {
        $this->imgMultiOff = $imageArray[0];
        $this->imageArray[0] = $this->imgMultiOff;
        $this->imgMultiOn = $imageArray[1];
        $this->imageArray[1] = $this->imgMultiOn;
        $this->imgRadioOff = $imageArray[2];
        $this->imageArray[2] = $this->imgRadioOff;
        $this->imgRadioOn = $imageArray[3];
        $this->imageArray[3] = $this->imgRadioOn;
    }
}

\javax\microedition\lcdui\ChoiceGroupImageFactory::jclinit();

