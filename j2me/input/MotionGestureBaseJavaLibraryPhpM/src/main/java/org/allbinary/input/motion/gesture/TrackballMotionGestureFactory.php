<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture;

class TrackballMotionGestureFactory extends \java\lang\Object_ {
    public $LEFT = null;
    public $RIGHT = null;
    public $UP = null;
    public $DOWN = null;
    public static $jci_TrackballMotionGestureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TrackballMotionGestureFactory) {
            return;
        }
        self::$jci_TrackballMotionGestureFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_TrackballMotionGestureFactory() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\gesture\TrackballMotionGestureFactory())->jinit_TrackballMotionGestureFactory_0();
        }
        return self::$instance;
    }
    public function jinit_TrackballMotionGestureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TrackballMotionGestureFactory();
        $MAX = \org\allbinary\game\input\InputFactory::getInstance_0()->MAX;
        $this->LEFT = (new \org\allbinary\input\motion\gesture\MotionGestureInput())->jinit_MotionGestureInput_2(\JR::i32($MAX - 26), 'L Trackball');
        $this->RIGHT = (new \org\allbinary\input\motion\gesture\MotionGestureInput())->jinit_MotionGestureInput_2(\JR::i32($MAX - 27), 'R Trackball');
        $this->UP = (new \org\allbinary\input\motion\gesture\MotionGestureInput())->jinit_MotionGestureInput_2(\JR::i32($MAX - 28), 'Up Trackball');
        $this->DOWN = (new \org\allbinary\input\motion\gesture\MotionGestureInput())->jinit_MotionGestureInput_2(\JR::i32($MAX - 29), 'D Trackball');
        return $this;
    }
}

\org\allbinary\input\motion\gesture\TrackballMotionGestureFactory::jclinit();

