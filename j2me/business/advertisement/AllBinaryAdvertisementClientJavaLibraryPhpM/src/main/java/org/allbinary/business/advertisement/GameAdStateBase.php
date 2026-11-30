<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement;

class GameAdStateBase extends \java\lang\Object_ {
    public $adConfigurationP = null;
    public $advertisementsP = null;
    public $okayToShowAdsP = false;
    public static $jci_GameAdStateBase = false;

    public static function jclinit() {
        if (self::$jci_GameAdStateBase) {
            return;
        }
        self::$jci_GameAdStateBase = true;
    }

    public function initFields_GameAdStateBase() {
        $this->advertisementsP = (new \org\allbinary\business\advertisement\Advertisements())->jinit_Advertisements_0();
        return $this;
    }
    public function jinit_GameAdStateBase_1($adConfiguration) {
        $this->jinit_Object_0();
        $this->initFields_GameAdStateBase();
        $this->adConfigurationP = $adConfiguration;
        return $this;
    }
    public function initViewArray_1($viewArray) {
    }
    public function onStart_1($anyType) {
        $this->init_0();
    }
    public function init_0() {
    }
    public function isShowingAtLocation_1($location) {
        return false;
    }
    public function isShowingAt_0() {
        return false;
    }
    public function show_0() {
    }
    public function hide_0() {
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function processAdState_2($gameState, $gameType) {
    }
    public function processPageAdState_0() {
    }
    public function playingAdState_0() {
    }
    public function playingAdStateWH_2($width, $height) {
    }
    public function notPlayingAdState_0() {
    }
    public function setGameIsReady_1($gameIsReady) {
    }
    public function isGameIsReady_0() {
        return false;
    }
    public function getAdvertisements_0() {
        return $this->advertisementsP;
    }
    public function getAdConfiguration_0() {
        return $this->adConfigurationP;
    }
    public function isOkayToShowPageAd_0() {
        return false;
    }
    public function setOkayToShowAds_1($okayToShowAds) {
        $this->okayToShowAdsP = $okayToShowAds;
    }
    public function isOkayToShowAds_0() {
        return $this->okayToShowAdsP;
    }
    public function isEnabled_0() {
        return false;
    }
}

\org\allbinary\business\advertisement\GameAdStateBase::jclinit();

