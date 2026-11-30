<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSLayerEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $rtsLayer = null;
    public static $jci_RTSLayerEvent = false;

    public static function jclinit() {
        if (self::$jci_RTSLayerEvent) {
            return;
        }
        self::$jci_RTSLayerEvent = true;
    }

    public function initFields_RTSLayerEvent() {
        $this->rtsLayer = \org\allbinary\game\layer\NullPathFindingLayer::$NULL_PATH_FINDING_LAYER;
        return $this;
    }
    public function jinit_RTSLayerEvent_1($rtsLayer) {
        $this->jinit_AllBinaryEventObject_1($rtsLayer);
        $this->initFields_RTSLayerEvent();
        return $this;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1("RTSLayerEvent: \n");
        $stringBuffer->append_1('RTSLayer: ');
        $stringBuffer->append_1($this->getRtsLayer_0()->toString_0());
        return $stringBuffer->toString_0();
    }
    public function getRtsLayer_0() {
        return $this->rtsLayer;
    }
    public function setRtsLayer_1($rtsLayer) {
        $this->rtsLayer = $rtsLayer;
    }
}

\org\allbinary\game\layer\RTSLayerEvent::jclinit();

