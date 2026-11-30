<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class CompositeRTSFormInput extends \org\allbinary\game\input\form\RTSFormInput {
    public $rtsFormInputArray = null;
    public $itemIndex = null;
    public $isPrimaryWaypointCreator = false;
    public static $jci_CompositeRTSFormInput = false;

    public static function jclinit() {
        if (self::$jci_CompositeRTSFormInput) {
            return;
        }
        self::$jci_CompositeRTSFormInput = true;
    }

    public function initFields_CompositeRTSFormInput() {
        return $this;
    }
    public function jinit_CompositeRTSFormInput_3($groupInterface, $isPrimaryWaypointCreator, $itemIndex) {
        $this->jinit_RTSFormInput_1($groupInterface);
        $this->initFields_CompositeRTSFormInput();
        $this->itemIndex = $itemIndex;
        $this->isPrimaryWaypointCreator = $isPrimaryWaypointCreator;
        $this->rtsFormInputArray = \JR::newArray(2, null);
        $this->rtsFormInputArray[0] = (new \org\allbinary\game\input\form\WaypointRTSFormInput())->jinit_WaypointRTSFormInput_2($this->groupInterfaceArray, $isPrimaryWaypointCreator);
        $this->rtsFormInputArray[1] = (new \org\allbinary\game\input\form\UnitRTSFormInput())->jinit_UnitRTSFormInput_1($this->groupInterfaceArray);
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        parent::setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
        $geographicMapCompositeInterface = $allBinaryGameLayerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $size = \count($this->rtsFormInputArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->rtsFormInputArray[$index]->setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
        }
    }
    public function processAtPoint_4($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $point) {
        $scrollSelectionForm = $rtsPlayerLayerInterface->getCurrentScrollSelectionForm_0();
        $index = $scrollSelectionForm->getSelectedIndexForPoint_1($point);
        if (($this->isStickyItemSelected_0() && (\JR::same($associatedRtsLayer, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0())))) {
            if (($this->getSelectedStickyItemIndex_0() <= $this->itemIndex[0])) {
                $this->rtsFormInputArray[0]->processAtPoint_4($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $point);
            }
        } else if (($index > $this->itemIndex[0])) {
            $this->rtsFormInputArray[1]->processAtPoint_4($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $point);
        }
    }
    public function processGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $index) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3((((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->INDEX_LABEL) . ($index)) . ' > ') . ($this->itemIndex[0])), $this, $commonStrings->PROCESS);
        if (($this->isStickyItemSelected_0() && (\JR::same($associatedRtsLayer, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0())))) {
            if (($this->getSelectedStickyItemIndex_0() <= $this->itemIndex[0])) {
                $this->rtsFormInputArray[0]->processGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $index);
            }
        } else if (($index > $this->itemIndex[0])) {
            $this->rtsFormInputArray[1]->processGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $index);
        }
    }
    public function processSticky_4($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $point) {
        return $this->rtsFormInputArray[0]->processSticky_4($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $point);
    }
    public function processStickyGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $index) {
        $this->rtsFormInputArray[0]->processStickyGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $index);
    }
    public function getSelectedStickyItemIndex_0() {
        return $this->rtsFormInputArray[0]->getSelectedStickyItemIndex_0();
    }
    public function isStickyItemSelected_0() {
        return $this->rtsFormInputArray[0]->isStickyItemSelected_0();
    }
    public function setStickyItemSelected_1($stickyItemSelected) {
        $this->rtsFormInputArray[0]->setStickyItemSelected_1($stickyItemSelected);
    }
    public function getSelectedStickyItem_0() {
        return $this->rtsFormInputArray[0]->getSelectedStickyItem_0();
    }
    public function setSelectedStickyItem_1($selectedStickyItem) {
        $this->rtsFormInputArray[0]->setSelectedStickyItem_1($selectedStickyItem);
    }
}

\org\allbinary\game\input\form\CompositeRTSFormInput::jclinit();

