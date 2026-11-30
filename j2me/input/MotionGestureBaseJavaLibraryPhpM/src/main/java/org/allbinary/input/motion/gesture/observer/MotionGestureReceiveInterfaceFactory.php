<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class MotionGestureReceiveInterfaceFactory extends \java\lang\Object_ {
    public static $jci_MotionGestureReceiveInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_MotionGestureReceiveInterfaceFactory) {
            return;
        }
        self::$jci_MotionGestureReceiveInterfaceFactory = true;
    }

    public function initFields_MotionGestureReceiveInterfaceFactory() {
        return $this;
    }

    public function jinit_MotionGestureReceiveInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_MotionGestureReceiveInterfaceFactory();
        return $this;
    }
    public static function getInstance_0() {
        $configuration = \org\allbinary\input\motion\gesture\configuration\MotionGestureConfigurationFactory::getInstance_0();
        if ((!$configuration->isExecutingActionsAllowed_0())) {
            return (new \org\allbinary\input\motion\gesture\observer\NullCompleteMotionGestureReceiver())->jinit_NullCompleteMotionGestureReceiver_0();
        } else {
            return (new \org\allbinary\input\motion\gesture\observer\ResolveCompleteMotionGestureListener())->jinit_ResolveCompleteMotionGestureListener_0();
        }
    }
}

\org\allbinary\input\motion\gesture\observer\MotionGestureReceiveInterfaceFactory::jclinit();

