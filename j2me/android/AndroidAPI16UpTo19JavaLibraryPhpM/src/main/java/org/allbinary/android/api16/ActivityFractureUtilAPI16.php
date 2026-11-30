<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\api16;

class ActivityFractureUtilAPI16 extends \org\allbinary\android\api5\ActivityFractureUtilAPI5 {
    public static $jci_ActivityFractureUtilAPI16 = false;
    public static $instance16 = null;

    public static function jclinit() {
        if (self::$jci_ActivityFractureUtilAPI16) {
            return;
        }
        self::$jci_ActivityFractureUtilAPI16 = true;
        self::$instance16 = (new \org\allbinary\android\api16\ActivityFractureUtilAPI16())->jinit_ActivityFractureUtilAPI16_0();
    }

    public function initFields_ActivityFractureUtilAPI16() {
        return $this;
    }

    public function jinit_ActivityFractureUtilAPI16_0() {
        $this->jinit_ActivityFractureUtilAPI5_0();
        $this->initFields_ActivityFractureUtilAPI16();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance16;
    }
    public function setFullScreen_1($activity) {
        $decorView = $activity->getWindow_0()->getDecorView_0();
        $visibility = \JR::bitop('BINARY_OR', \android\view\View::$SYSTEM_UI_FLAG_HIDE_NAVIGATION, \android\view\View::$SYSTEM_UI_FLAG_FULLSCREEN);
        $decorView->setSystemUiVisibility_1($visibility);
    }
}

\org\allbinary\android\api16\ActivityFractureUtilAPI16::jclinit();

