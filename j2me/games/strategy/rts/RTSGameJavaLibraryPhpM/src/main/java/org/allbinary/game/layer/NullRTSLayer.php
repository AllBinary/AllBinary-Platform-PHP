<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class NullRTSLayer extends \org\allbinary\game\layer\NullPathFindingLayer implements \org\allbinary\game\layer\RTSPlayerLayerInterface {
    public static $jci_NullRTSLayer = false;
    public static $NULL_RTS_LAYER = null;

    public static function jclinit() {
        if (self::$jci_NullRTSLayer) {
            return;
        }
        self::$jci_NullRTSLayer = true;
        self::$NULL_RTS_LAYER = (new \org\allbinary\game\layer\NullRTSLayer())->jinit_NullRTSLayer_0();
    }

    public function initFields_NullRTSLayer() {
        return $this;
    }

    public function jinit_NullRTSLayer_0() {
        $this->jinit_NullPathFindingLayer_0();
        $this->initFields_NullRTSLayer();
        return $this;
    }
    public function getName_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function processInput_1($layerManager) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function initInputProcessors_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getGameNotificationHud_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getCurrentScrollSelectionForm_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setCurrentScrollSelectionForm_1($currentScrollSelectionForm) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getBuildingScrollSelectionForm_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getPlayerGameInput_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function onEvent_1($eventObject) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function onDestroyed_1($destroyedEvent) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function processTick_1($allBinaryLayerManager) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getCapital_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getRTSFormInput_0() {
        return \org\allbinary\game\input\form\NullRTSFormInputFactory::getInstance_0();
    }
    public function add_1($sound) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getPlayerOwnedRTSLayers_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function implmentsArtificialIntelligenceCompositeInterface_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\game\layer\NullRTSLayer::jclinit();

