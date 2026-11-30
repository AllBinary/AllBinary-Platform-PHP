<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement;

class AdConfiguration extends \java\lang\Object_ {
    public $INNERACTIVE = null;
    public $LEADBOLT = null;
    public $ADMOB = null;
    public static $jci_AdConfiguration = false;

    public static function jclinit() {
        if (self::$jci_AdConfiguration) {
            return;
        }
        self::$jci_AdConfiguration = true;
    }

    public function initFields_AdConfiguration() {
        return $this;
    }
    public function jinit_AdConfiguration_1($advertIdArray) {
        $this->jinit_Object_0();
        $this->initFields_AdConfiguration();
        $this->INNERACTIVE = $advertIdArray[0];
        $this->ADMOB = $advertIdArray[1];
        $this->LEADBOLT = $advertIdArray[2];
        return $this;
    }
    public function getValidAdSpots_0() {
        return \JR::newArray(0, null);
    }
    public function process_1($gameState) {
    }
    public function processDemo_1($state) {
    }
    public function setShowAds_0() {
    }
    public function setToggleAds_1($showAds) {
    }
    public function isShowAds_0() {
        return true;
    }
}

\org\allbinary\business\advertisement\AdConfiguration::jclinit();

