<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion;

class ActivityFractureInputUtilFactory extends \java\lang\Object_ {
    public static $jci_ActivityFractureInputUtilFactory = false;

    public static function jclinit() {
        if (self::$jci_ActivityFractureInputUtilFactory) {
            return;
        }
        self::$jci_ActivityFractureInputUtilFactory = true;
    }

    public function initFields_ActivityFractureInputUtilFactory() {
        return $this;
    }

    public function jinit_ActivityFractureInputUtilFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ActivityFractureInputUtilFactory();
        return $this;
    }
    public static function getInstance_0() {
        $SDK_VERSION = \org\allbinary\android\AndroidInfoFactory::getInstance_0()->getVersion_0();
        if (($SDK_VERSION <= 4)) {
            return \org\allbinary\android\api1\ActivityFractureUtilAPI1::getInstance_0();
        } else if (($SDK_VERSION <= 15)) {
            return \org\allbinary\android\api5\ActivityFractureUtilAPI5::getInstance_0();
        } else if (($SDK_VERSION <= 16)) {
            return \org\allbinary\android\api16\ActivityFractureUtilAPI16::getInstance_0();
        } else {
            return \org\allbinary\android\api19\ActivityFractureUtilAPI19::getInstance_0();
        }
    }
}

\org\allbinary\android\input\motion\ActivityFractureInputUtilFactory::jclinit();

