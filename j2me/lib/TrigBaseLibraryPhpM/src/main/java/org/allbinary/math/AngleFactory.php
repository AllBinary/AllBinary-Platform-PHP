<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class AngleFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $TOTAL_ANGLE = 0;
    public $QUARTER_TOTAL_ANGLE = 0;
    public $angleArray = null;
    public $NEGATIVE_ONE = 0;
    public $NOT_ANGLE = null;
    public $DOWN = null;
    public $UP = null;
    public $LEFT = null;
    public $RIGHT = null;
    public $frameUtil = null;
    public static $jci_AngleFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AngleFactory) {
            return;
        }
        self::$jci_AngleFactory = true;
        self::$instance = (new \org\allbinary\math\AngleFactory())->jinit_AngleFactory_0();
    }

    public function initFields_AngleFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->TOTAL_ANGLE = 360;
        $this->QUARTER_TOTAL_ANGLE = 90;
        $this->angleArray = \JR::newArray($this->TOTAL_ANGLE, null);
        $this->NEGATIVE_ONE = \JR::i16(-1);
        $this->NOT_ANGLE = (new \org\allbinary\math\NamedAngle())->jinit_NamedAngle_2($this->NEGATIVE_ONE, \org\allbinary\string\CommonStrings::getInstance_0()->EMPTY);
        $this->frameUtil = \org\allbinary\math\FrameUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AngleFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AngleFactory();
        $commonPhoneStrings = \org\allbinary\string\CommonPhoneStrings::getInstance_0();
        $total = \JR::i16(\count($this->angleArray));
        $this->UP = (new \org\allbinary\math\NamedAngle())->jinit_NamedAngle_2(\JR::i16(0), $commonPhoneStrings->UP);
        $this->angleArray[0] = $this->UP;
        $index = 1;
        for (; ($index < 90); $index = \JR::i32($index + 1)) {
            $this->angleArray[$index] = (new \org\allbinary\math\Angle())->jinit_Angle_1(\JR::i16($index));
        }
        $this->RIGHT = (new \org\allbinary\math\NamedAngle())->jinit_NamedAngle_2(\JR::i16(90), $commonPhoneStrings->RIGHT);
        $this->angleArray[90] = $this->RIGHT;
        $index = 91;
        for (; ($index < 180); $index = \JR::i32($index + 1)) {
            $this->angleArray[$index] = (new \org\allbinary\math\Angle())->jinit_Angle_1(\JR::i16($index));
        }
        $this->DOWN = (new \org\allbinary\math\NamedAngle())->jinit_NamedAngle_2(\JR::i16(180), $commonPhoneStrings->DOWN);
        $this->angleArray[180] = $this->DOWN;
        $index = 181;
        for (; ($index < 270); $index = \JR::i32($index + 1)) {
            $this->angleArray[$index] = (new \org\allbinary\math\Angle())->jinit_Angle_1(\JR::i16($index));
        }
        $this->LEFT = (new \org\allbinary\math\NamedAngle())->jinit_NamedAngle_2(\JR::i16(270), $commonPhoneStrings->LEFT);
        $this->angleArray[270] = $this->LEFT;
        $index = 271;
        for (; ($index < $total); $index = \JR::i32($index + 1)) {
            $this->angleArray[$index] = (new \org\allbinary\math\Angle())->jinit_Angle_1(\JR::i16($index));
        }
        return $this;
    }
    public function getAt_1($index) {
        $adjustedIndex = $this->frameUtil->adjustAngleToFrameAngle_1($index);
        return $this->angleArray[$adjustedIndex];
    }
    public function getClosestDirection_1($angle) {
        if ((((($angle >= 315) && ($angle < 360))) || ((($angle >= 0) && ($angle < 45))))) {
            return $this->UP;
        } else if ((($angle >= 45) && ($angle < 135))) {
            return $this->RIGHT;
        } else if ((($angle >= 135) && ($angle < 225))) {
            return $this->DOWN;
        } else if ((($angle >= 225) && ($angle < 315))) {
            return $this->LEFT;
        }
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getGeneralDirection_0() {
        return $this->NOT_ANGLE;
    }
    public static function main_1($args) {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $angleFactory = \org\allbinary\math\AngleFactory::getInstance_0();
        $index = 0;
        for (; ($index < 360); $index = \JR::i32($index + 1)) {
            $stringMaker->appendint_1($index)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->FORWARD_SLASH)->appendshort_1($angleFactory->getClosestDirection_1($index)->getValue_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        }
        \org\allbinary\logic\communication\log\LogUtil::getInstance_0()->putF_3($stringMaker->toString_0(), 'main', 'main');
    }
}

\org\allbinary\math\AngleFactory::jclinit();

