<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class RTSFormInput extends \java\lang\Object_ {
    public $logUtil = null;
    public $groupCommonFactory = null;
    public $hashtable = null;
    public $newUnconstructedRTSLayerInterfaceArray = null;
    public $groupInterfaceArray = null;
    public $selectedGeographicCellPosition = null;
    public $stickyItemSelected = false;
    public $selectedStickyItemIndex = 0;
    public $selectedStickyItem = null;
    public static $jci_RTSFormInput = false;

    public static function jclinit() {
        if (self::$jci_RTSFormInput) {
            return;
        }
        self::$jci_RTSFormInput = true;
    }

    public function initFields_RTSFormInput() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->groupCommonFactory = \org\allbinary\game\identification\GroupCommonFactory::getInstance_0();
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        $this->newUnconstructedRTSLayerInterfaceArray = \JR::newArray(7, null);
        $this->selectedGeographicCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $this->selectedStickyItem = \org\allbinary\graphics\form\item\ABCustomItem::getNullInstance_0();
        return $this;
    }
    public function jinit_RTSFormInput_1($groupInterfaceArray) {
        $this->jinit_Object_0();
        $this->initFields_RTSFormInput();
        $size = \count($this->newUnconstructedRTSLayerInterfaceArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->newUnconstructedRTSLayerInterfaceArray[$index] = \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0();
        }
        $this->groupInterfaceArray = $groupInterfaceArray;
        $this->hashtable->put_2(\org\allbinary\direction\DirectionFactory::getInstance_0()->NAME, \org\allbinary\direction\DirectionFactory::getInstance_0()->DOWN);
        if (($groupInterfaceArray !== null)) {
            $this->hashtable->put_2($this->groupCommonFactory->ID, $groupInterfaceArray);
        }
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
    }
    public function processAtPoint_4($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $point) {
        $index = $this->getIndexAt_2($rtsPlayerLayerInterface, $point);
        if (($index < 0)) {
            return;
        }
        $scrollSelectionForm = $rtsPlayerLayerInterface->getCurrentScrollSelectionForm_0();
        $item = $scrollSelectionForm->get_1($index);
        if (($item === null)) {
            return;
        }
        $this->processGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $index);
    }
    public function process_1($layerManager) {
        $this->setAllBinaryGameLayerManager_1($layerManager);
    }
    public function processGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $index) {
    }
    public function processSticky_4($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $point) {
        $index = $this->getIndexAt_2($rtsPlayerLayerInterface, $point);
        if (($index < 0)) {
            return false;
        }
        $scrollSelectionForm = $rtsPlayerLayerInterface->getCurrentScrollSelectionForm_0();
        $item = $scrollSelectionForm->get_1($index);
        if (($item === null)) {
            return false;
        }
        $this->processStickyGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $index);
        return true;
    }
    public function processStickyGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $index) {
    }
    public function getItemAt_2($rtsPlayerLayerInterface, $point) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Point: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($point))->toString_0(), $this, 'getItemAt');
        $scrollSelectionForm = $rtsPlayerLayerInterface->getCurrentScrollSelectionForm_0();
        return $scrollSelectionForm->getSelectedItem_1($point);
    }
    public function getIndexAt_2($rtsPlayerLayerInterface, $point) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Point: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($point))->toString_0(), $this, 'getItemAt');
        $scrollSelectionForm = $rtsPlayerLayerInterface->getCurrentScrollSelectionForm_0();
        return $scrollSelectionForm->getSelectedIndexForPoint_1($point);
    }
    public function getInstance_3($layerManager, $aItem, $geographicMapCellPosition) {
        $item = $aItem;
        $layerInterfaceFactoryInterface = $item->getLayerInterfaceFactoryInterface_0();
        $cellPoint = $geographicMapCellPosition->getPoint_0();
        if (($layerInterfaceFactoryInterface !== null)) {
            $this->hashtable->put_2(\org\allbinary\game\layer\AllBinaryGameLayerManager::$ID, $layerManager);
            return $layerInterfaceFactoryInterface->getNextInstance_4($this->getHashtable_0(), $cellPoint->getX_0(), $cellPoint->getY_0(), $cellPoint->getZ_0());
        }
        return \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0();
    }
    public function getSelectedGeographicCellPosition_0() {
        return $this->selectedGeographicCellPosition;
    }
    public function setSelectedGeographicCellPosition_1($selectedGeographicCellPosition) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Selected GeographicMapCellPosition: ')->append_1($selectedGeographicCellPosition->toString_0())->toString_0(), $this, 'setSelectedGeographicCellPosition');
        $this->selectedGeographicCellPosition = $selectedGeographicCellPosition;
    }
    public function isStickyItemSelected_0() {
        return $this->stickyItemSelected;
    }
    public function setStickyItemSelected_1($stickyItemSelected) {
        $this->stickyItemSelected = $stickyItemSelected;
    }
    public function getSelectedStickyItem_0() {
        return $this->selectedStickyItem;
    }
    public function setSelectedStickyItem_1($selectedStickyItem) {
        $this->selectedStickyItem = $selectedStickyItem;
    }
    public function getSelectedStickyItemIndex_0() {
        return $this->selectedStickyItemIndex;
    }
    public function setSelectedStickyItemIndex_1($selectedStickyItemIndex) {
        $this->selectedStickyItemIndex = $selectedStickyItemIndex;
    }
    public function getHashtable_0() {
        return $this->hashtable;
    }
}

\org\allbinary\game\input\form\RTSFormInput::jclinit();

