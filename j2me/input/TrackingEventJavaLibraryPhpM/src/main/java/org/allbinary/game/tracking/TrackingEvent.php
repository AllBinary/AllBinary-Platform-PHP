<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\tracking;

class TrackingEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $layerInterface = null;
    public static $jci_TrackingEvent = false;

    public static function jclinit() {
        if (self::$jci_TrackingEvent) {
            return;
        }
        self::$jci_TrackingEvent = true;
    }

    public function initFields_TrackingEvent() {
        $this->layerInterface = \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER;
        return $this;
    }
    public function jinit_TrackingEvent_1($allBinaryLayerInterface) {
        $this->jinit_AllBinaryEventObject_1($allBinaryLayerInterface);
        $this->initFields_TrackingEvent();
        if ((!\JR::same($allBinaryLayerInterface, \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()))) {
            $this->setLayerInterface_1($allBinaryLayerInterface);
        }
        return $this;
    }
    public function init_1($anyType) {
        $this->setSource_1($anyType);
    }
    public function getLayerInterface_0() {
        return $this->layerInterface;
    }
    public function setLayerInterface_1($layerInterface) {
        $this->layerInterface = $layerInterface;
    }
    public function setLayerInterfaceForCircularStaticPool_1($layerInterface) {
        $this->layerInterface = $layerInterface;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1("TrackingEvent: \n");
        $stringBuffer->append_1('LayerInterface: ');
        $stringBuffer->append_1($this->layerInterface->toString_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\tracking\TrackingEvent::jclinit();

