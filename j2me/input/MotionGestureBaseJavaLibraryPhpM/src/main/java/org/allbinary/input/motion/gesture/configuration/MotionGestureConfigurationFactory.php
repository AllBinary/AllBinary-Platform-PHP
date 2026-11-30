<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\configuration;

class MotionGestureConfigurationFactory extends \java\lang\Object_ {
    public static $jci_MotionGestureConfigurationFactory = false;
    public static $config = null;

    public static function jclinit() {
        if (self::$jci_MotionGestureConfigurationFactory) {
            return;
        }
        self::$jci_MotionGestureConfigurationFactory = true;
        self::$config = (new \org\allbinary\input\motion\gesture\configuration\MotionGestureConfiguration())->jinit_MotionGestureConfiguration_0();
    }

    public function initFields_MotionGestureConfigurationFactory() {
        return $this;
    }
    public function jinit_MotionGestureConfigurationFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_MotionGestureConfigurationFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$config;
    }
}

\org\allbinary\input\motion\gesture\configuration\MotionGestureConfigurationFactory::jclinit();

