<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\api30;

class ActivityFractureUtilAPI30 extends \org\allbinary\android\api5\ActivityFractureUtilAPI5 {
    public static $jci_ActivityFractureUtilAPI30 = false;
    public static $instance30 = null;

    public static function jclinit() {
        if (self::$jci_ActivityFractureUtilAPI30) {
            return;
        }
        self::$jci_ActivityFractureUtilAPI30 = true;
        self::$instance30 = (new \org\allbinary\android\api30\ActivityFractureUtilAPI30())->jinit_ActivityFractureUtilAPI30_0();
    }

    public function initFields_ActivityFractureUtilAPI30() {
        return $this;
    }

    public function jinit_ActivityFractureUtilAPI30_0() {
        $this->jinit_ActivityFractureUtilAPI5_0();
        $this->initFields_ActivityFractureUtilAPI30();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance30;
    }
    public function setFullScreen_1($activity) {
        $window = $activity->getWindow_0();
        $windowInsetsController = \androidx\core\view\WindowCompat::getInsetsController_2($window, $window->getDecorView_0());
        $windowInsetsController->hide_1(\androidx\core\view\WindowInsetsCompat::$Type->systemBars_0());
        $windowInsetsController->setSystemBarsBehavior_1(\androidx\core\view\WindowInsetsControllerCompat::$BEHAVIOR_SHOW_TRANSIENT_BARS_BY_SWIPE);
    }
}

\org\allbinary\android\api30\ActivityFractureUtilAPI30::jclinit();

