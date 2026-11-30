<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\api1;

class ActivityFractureUtilAPI1 extends \org\allbinary\android\ActivityFractureUtil {
    public static $jci_ActivityFractureUtilAPI1 = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ActivityFractureUtilAPI1) {
            return;
        }
        self::$jci_ActivityFractureUtilAPI1 = true;
        self::$instance = (new \org\allbinary\android\api1\ActivityFractureUtilAPI1())->jinit_ActivityFractureUtilAPI1_0();
    }

    public function initFields_ActivityFractureUtilAPI1() {
        return $this;
    }

    public function jinit_ActivityFractureUtilAPI1_0() {
        $this->jinit_ActivityFractureUtil_0();
        $this->initFields_ActivityFractureUtilAPI1();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_1($activity) {
    }
    public function setFullScreen_1($activity) {
        $activity->getWindow_0()->setFlags_2(\android\view\WindowManager::$LayoutParams->FLAG_FULLSCREEN, \android\view\WindowManager::$LayoutParams->FLAG_FULLSCREEN);
    }
}

\org\allbinary\android\api1\ActivityFractureUtilAPI1::jclinit();

