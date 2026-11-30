<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion;

class GameInputMotionEventProcessorFactory extends \java\lang\Object_ {
    public static $jci_GameInputMotionEventProcessorFactory = false;

    public static function jclinit() {
        if (self::$jci_GameInputMotionEventProcessorFactory) {
            return;
        }
        self::$jci_GameInputMotionEventProcessorFactory = true;
    }

    public function initFields_GameInputMotionEventProcessorFactory() {
        return $this;
    }

    public function jinit_GameInputMotionEventProcessorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameInputMotionEventProcessorFactory();
        return $this;
    }
    public static function getInstance_0() {
        $SDK_VERSION = \org\allbinary\android\AndroidInfoFactory::getInstance_0()->getVersion_0();
        if (($SDK_VERSION <= 4)) {
            return \org\allbinary\android\input\motion\api1\GameInputMotionEventProcessorAPI1::getInstance_0();
        } else {
            return \org\allbinary\android\input\motion\api5\GameInputMotionEventProcessorAPI5::getInstance_0();
        }
    }
}

\org\allbinary\android\input\motion\GameInputMotionEventProcessorFactory::jclinit();

