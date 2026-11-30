<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion;

class GameInputMotionInfoFactory extends \java\lang\Object_ {
    public static $jci_GameInputMotionInfoFactory = false;

    public static function jclinit() {
        if (self::$jci_GameInputMotionInfoFactory) {
            return;
        }
        self::$jci_GameInputMotionInfoFactory = true;
    }

    public function initFields_GameInputMotionInfoFactory() {
        return $this;
    }

    public function jinit_GameInputMotionInfoFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameInputMotionInfoFactory();
        return $this;
    }
    public static function getInstance_0() {
        $SDK_VERSION = \org\allbinary\android\AndroidInfoFactory::getInstance_0()->getVersion_0();
        if (($SDK_VERSION <= 4)) {
            return \org\allbinary\android\input\motion\api1\GameInputMotionInfoAPI1::getInstance_0();
        } else {
            return \org\allbinary\android\input\motion\api5\GameInputMotionInfoAPI5::getInstance_0();
        }
    }
}

\org\allbinary\android\input\motion\GameInputMotionInfoFactory::jclinit();

