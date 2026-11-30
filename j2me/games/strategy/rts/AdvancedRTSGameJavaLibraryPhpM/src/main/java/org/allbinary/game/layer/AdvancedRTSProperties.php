<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class AdvancedRTSProperties extends \java\lang\Object_ {
    public $shakeListener = null;
    public $vibration = null;
    public $duration = 0;
    public $waypointBehaviorBase = null;
    public static $jci_AdvancedRTSProperties = false;

    public static function jclinit() {
        if (self::$jci_AdvancedRTSProperties) {
            return;
        }
        self::$jci_AdvancedRTSProperties = true;
    }

    public function initFields_AdvancedRTSProperties() {
        return $this;
    }
    public static function createPropertiesSimulated_0() {
        return (new \org\allbinary\game\layer\AdvancedRTSProperties())->jinit_AdvancedRTSProperties_4(\org\allbinary\animation\transition\shake\NoShakeAnimationListener::$NO_SHAKE_ANIMATION_LISTENER, \org\allbinary\media\AllBinaryNoVibration::$NO_VIBRATION, 0, (new \org\allbinary\game\layer\WaypointBehaviorBase())->jinit_WaypointBehaviorBase_0());
    }
    public static function createProperties_0() {
        return (new \org\allbinary\game\layer\AdvancedRTSProperties())->jinit_AdvancedRTSProperties_4(\org\allbinary\animation\transition\shake\ShakeAnimationListenerFactory::getInstance_0(), \org\allbinary\media\AllBinaryVibration::getInstance_0(), \JR::arith('MULTIPLY', \JV::intValue_0(\org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->VIBRATION->getValue_0()), 100), (new \org\allbinary\game\layer\WaypointBehaviorBase())->jinit_WaypointBehaviorBase_0());
    }
    public function jinit_AdvancedRTSProperties_4($shakeListener, $vibration, $duration, $waypointBehaviorBase) {
        $this->jinit_Object_0();
        $this->initFields_AdvancedRTSProperties();
        $this->shakeListener = $shakeListener;
        $this->vibration = $vibration;
        $this->duration = $duration;
        $this->waypointBehaviorBase = $waypointBehaviorBase;
        return $this;
    }
}

\org\allbinary\game\layer\AdvancedRTSProperties::jclinit();

