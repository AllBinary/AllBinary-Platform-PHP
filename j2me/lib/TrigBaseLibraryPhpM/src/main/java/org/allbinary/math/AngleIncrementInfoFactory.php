<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class AngleIncrementInfoFactory extends \java\lang\Object_ {
    public $angleIncrementInfo = null;
    public static $jci_AngleIncrementInfoFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AngleIncrementInfoFactory) {
            return;
        }
        self::$jci_AngleIncrementInfoFactory = true;
        self::$instance = (new \org\allbinary\math\AngleIncrementInfoFactory())->jinit_AngleIncrementInfoFactory_0();
    }

    public function initFields_AngleIncrementInfoFactory() {
        $this->angleIncrementInfo = \JR::newArray(\org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, null);
        return $this;
    }

    public function jinit_AngleIncrementInfoFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AngleIncrementInfoFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getAt_1($angleIncrement) {
        $halfAngleIncrement = (\JR::shr($angleIncrement, 1));
        $angleIncrementInfo = null;
        $angleIncrementInfoCanBeNull = $this->angleIncrementInfo[$halfAngleIncrement];
        if (($angleIncrementInfoCanBeNull === null)) {
            $angleIncrementInfo = (new \org\allbinary\math\AngleIncrementInfo())->jinit_AngleIncrementInfo_1($angleIncrement);
            $this->angleIncrementInfo[$halfAngleIncrement] = $angleIncrementInfo;
            return $angleIncrementInfo;
        } else {
            $angleIncrementInfo = $angleIncrementInfoCanBeNull;
        }
        return $angleIncrementInfo;
    }
}

\org\allbinary\math\AngleIncrementInfoFactory::jclinit();

