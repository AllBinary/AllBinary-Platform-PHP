<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\api19;

class ActivityFractureUtilAPI19 extends \org\allbinary\android\api5\ActivityFractureUtilAPI5 {
    public static $jci_ActivityFractureUtilAPI19 = false;
    public static $instance19 = null;

    public static function jclinit() {
        if (self::$jci_ActivityFractureUtilAPI19) {
            return;
        }
        self::$jci_ActivityFractureUtilAPI19 = true;
        self::$instance19 = (new \org\allbinary\android\api19\ActivityFractureUtilAPI19())->jinit_ActivityFractureUtilAPI19_0();
    }

    public function initFields_ActivityFractureUtilAPI19() {
        return $this;
    }

    public function jinit_ActivityFractureUtilAPI19_0() {
        $this->jinit_ActivityFractureUtilAPI5_0();
        $this->initFields_ActivityFractureUtilAPI19();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance19;
    }
    public function setFullScreen_1($activity) {
        $decorView = $activity->getWindow_0()->getDecorView_0();
        $visibility = \JR::bitop('BINARY_OR', \JR::bitop('BINARY_OR', \android\view\View::$SYSTEM_UI_FLAG_IMMERSIVE_STICKY, \android\view\View::$SYSTEM_UI_FLAG_HIDE_NAVIGATION), \android\view\View::$SYSTEM_UI_FLAG_FULLSCREEN);
        $decorView->setSystemUiVisibility_1($visibility);
    }
}

\org\allbinary\android\api19\ActivityFractureUtilAPI19::jclinit();

