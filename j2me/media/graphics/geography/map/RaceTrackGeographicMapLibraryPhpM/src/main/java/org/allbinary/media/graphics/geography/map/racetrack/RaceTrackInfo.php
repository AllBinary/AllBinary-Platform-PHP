<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class RaceTrackInfo extends \java\lang\Object_ {
    public $id = null;
    public $name = null;
    public $raceTrackFrictionProperties = null;
    public $foregroundBasicColor = null;
    public $backgroundBasicColor = null;
    public $qualifyTime = 0;
    public $worstContinuePosition = 0;
    public $totalLaps = 0;
    public static $jci_RaceTrackInfo = false;

    public static function jclinit() {
        if (self::$jci_RaceTrackInfo) {
            return;
        }
        self::$jci_RaceTrackInfo = true;
    }

    public function initFields_RaceTrackInfo() {
        return $this;
    }
    public function jinit_RaceTrackInfo_8($id, $name, $raceTrackFrictionProperties, $foregroundBasicColor, $backgroundBasicColor, $qualifyTime, $worstContinuePosition, $totalLaps) {
        $this->jinit_Object_0();
        $this->initFields_RaceTrackInfo();
        $this->id = $id;
        $this->name = $name;
        $this->raceTrackFrictionProperties = $raceTrackFrictionProperties;
        $this->backgroundBasicColor = $backgroundBasicColor;
        $this->foregroundBasicColor = $foregroundBasicColor;
        $this->qualifyTime = $qualifyTime;
        $this->worstContinuePosition = $worstContinuePosition;
        $this->totalLaps = $totalLaps;
        return $this;
    }
    public function getId_0() {
        return $this->id;
    }
    public function setId_1($id) {
        $this->id = $id;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function getQualifyTime_0() {
        return $this->qualifyTime;
    }
    public function setQualifyTime_1($qualifyTime) {
        $this->qualifyTime = $qualifyTime;
    }
    public function getWorstContinuePosition_0() {
        return $this->worstContinuePosition;
    }
    public function setWorstContinuePosition_1($worstContinuePosition) {
        $this->worstContinuePosition = $worstContinuePosition;
    }
    public function getTotalLaps_0() {
        return $this->totalLaps;
    }
    public function setTotalLaps_1($totalLaps) {
        $this->totalLaps = $totalLaps;
    }
    public function getForegroundBasicColor_0() {
        return $this->foregroundBasicColor;
    }
    public function setForegroundBasicColor_1($foregroundBasicColor) {
        $this->foregroundBasicColor = $foregroundBasicColor;
    }
    public function getBackgroundBasicColor_0() {
        return $this->backgroundBasicColor;
    }
    public function setBackgroundBasicColor_1($backgroundBasicColor) {
        $this->backgroundBasicColor = $backgroundBasicColor;
    }
    public function getRaceTrackFrictionProperties_0() {
        return $this->raceTrackFrictionProperties;
    }
    public function setRaceTrackFrictionProperties_1($raceTrackFrictionProperties) {
        $this->raceTrackFrictionProperties = $raceTrackFrictionProperties;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\RaceTrackInfo::jclinit();

