<?php
// Generated Code Do Not Modify
namespace org\allbinary\direction;

class DirectionUtil extends \java\lang\Object_ {
    public $directionArray = null;
    public $directionArray2 = null;
    public static $jci_DirectionUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DirectionUtil) {
            return;
        }
        self::$jci_DirectionUtil = true;
        self::$instance = (new \org\allbinary\direction\DirectionUtil())->jinit_DirectionUtil_0();
    }

    public function initFields_DirectionUtil() {
        $this->directionArray = \JR::newArray(10, null);
        $this->directionArray2 = \JR::newArray(10, null);
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_DirectionUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_DirectionUtil();
        $angleFactory = \org\allbinary\math\AngleFactory::getInstance_0();
        $directionFactory = \org\allbinary\direction\DirectionFactory::getInstance_0();
        $this->directionArray[$directionFactory->LEFT->getValue_0()] = $angleFactory->LEFT;
        $this->directionArray[$directionFactory->RIGHT->getValue_0()] = $angleFactory->RIGHT;
        $this->directionArray[$directionFactory->UP->getValue_0()] = $angleFactory->UP;
        $this->directionArray[$directionFactory->DOWN->getValue_0()] = $angleFactory->DOWN;
        $this->directionArray2[$directionFactory->LEFT->getValue_0()] = $angleFactory->LEFT;
        $this->directionArray2[$directionFactory->RIGHT->getValue_0()] = $angleFactory->RIGHT;
        $this->directionArray2[$directionFactory->UP->getValue_0()] = $angleFactory->UP;
        $this->directionArray2[$directionFactory->DOWN->getValue_0()] = $angleFactory->DOWN;
        return $this;
    }
    public function getAngle_1($direction) {
        return $this->directionArray2[$direction->getValue_0()];
    }
    public function getFrameAngle_1($direction) {
        return $this->directionArray[$direction->getValue_0()];
    }
}

\org\allbinary\direction\DirectionUtil::jclinit();

