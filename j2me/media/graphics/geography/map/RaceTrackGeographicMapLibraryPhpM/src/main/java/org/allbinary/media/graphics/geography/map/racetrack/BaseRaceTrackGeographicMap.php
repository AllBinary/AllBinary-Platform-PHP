<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class BaseRaceTrackGeographicMap extends \org\allbinary\media\graphics\geography\map\BasicGeographicMap implements \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapInterface {
    public $logUtil = null;
    public $raceTrackInfo = null;
    public $raceTrackData = null;
    public $miniGeographicMap = null;
    public static $jci_BaseRaceTrackGeographicMap = false;

    public static function jclinit() {
        if (self::$jci_BaseRaceTrackGeographicMap) {
            return;
        }
        self::$jci_BaseRaceTrackGeographicMap = true;
    }

    public function initFields_BaseRaceTrackGeographicMap() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BaseRaceTrackGeographicMap_7($raceTrackInfo, $raceTrackData, $tiledLayer, $miniGeographicMap, $geographicMapCellPositionFactoryInterface, $geographicMapCellPositionBaseFactory, $geographicMapCellTypeFactory) {
        $this->jinit_BasicGeographicMap_9($raceTrackInfo->getId_0(), $raceTrackInfo->getName_0(), $raceTrackData->getCellTypeIdToGeographicMapCellTypeArray_0(), $tiledLayer, $raceTrackInfo->getForegroundBasicColor_0(), $raceTrackInfo->getBackgroundBasicColor_0(), $geographicMapCellPositionFactoryInterface, $geographicMapCellPositionBaseFactory, $geographicMapCellTypeFactory);
        $this->initFields_BaseRaceTrackGeographicMap();
        $this->raceTrackInfo = $raceTrackInfo;
        $this->raceTrackData = $raceTrackData;
        $this->miniGeographicMap = $miniGeographicMap;
        $miniTiledLayer = $this->miniGeographicMap->getAllBinaryTiledLayer_0();
        if (($miniTiledLayer->getColumns_0() != $this->getGeographicMapCellPositionFactory_0()->getColumns_0())) {
            $error = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('RaceTrackMap has incorrect Mini Map columns: ')->appendint_1($miniTiledLayer->getColumns_0())->append_1(' != ')->appendint_1($this->getGeographicMapCellPositionFactory_0()->getColumns_0())->toString_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR);
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($error));
        }
        if (($miniTiledLayer->getRows_0() != $this->getGeographicMapCellPositionFactory_0()->getRows_0())) {
            $error = 'RaceTrackMap has incorrect Mini Map rows';
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR);
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($error));
        }
        return $this;
    }
    public function getRaceTrackInfo_0() {
        return $this->raceTrackInfo;
    }
    public function setRaceTrackInfo_1($aRaceTrackInfo) {
        $this->raceTrackInfo = $aRaceTrackInfo;
    }
    public function setMiniBasicGeographicMap_1($miniBasicGeographicMap) {
        $this->miniGeographicMap = $miniBasicGeographicMap;
    }
    public function getMiniBasicGeographicMap_0() {
        return $this->miniGeographicMap;
    }
    public function getRaceTrackData_0() {
        return $this->raceTrackData;
    }
    public function setRaceTrackData_1($raceTrackData) {
        $this->raceTrackData = $raceTrackData;
    }
    public function getId_0() {
        return parent::getId_0();
    }
    public function getName_0() {
        return parent::getName_0();
    }
    public function reset_0() {
        parent::reset_0();
    }
    public function getAllBinaryTiledLayer_0() {
        return parent::getAllBinaryTiledLayer_0();
    }
    public function getCellTypeFromMapCellTypeInt_1($cellTypeId) {
        return parent::getCellTypeFromMapCellTypeInt_1($cellTypeId);
    }
    public function getCellTypeAt_1($cellPosition) {
        return parent::getCellTypeAt_1($cellPosition);
    }
    public function getForegroundBasicColor_0() {
        return parent::getForegroundBasicColor_0();
    }
    public function getBackgroundBasicColor_0() {
        return parent::getBackgroundBasicColor_0();
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\BaseRaceTrackGeographicMap::jclinit();

