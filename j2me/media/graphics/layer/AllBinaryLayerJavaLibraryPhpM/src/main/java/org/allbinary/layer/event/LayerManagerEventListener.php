<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer\event;

class LayerManagerEventListener extends \java\lang\Object_ implements \org\allbinary\layer\event\LayerManagerEventListenerInterface {
    public static $jci_LayerManagerEventListener = false;

    public static function jclinit() {
        if (self::$jci_LayerManagerEventListener) {
            return;
        }
        self::$jci_LayerManagerEventListener = true;
    }

    public function initFields_LayerManagerEventListener() {
        return $this;
    }

    public function jinit_LayerManagerEventListener_0() {
        $this->jinit_Object_0();
        $this->initFields_LayerManagerEventListener();
        return $this;
    }
    public function onEvent_1($eventObject) {
    }
    public function onCreateLayerManagerEvent_1($layerManagerEvent) {
    }
    public function onDeleteLayerManagerEvent_1($layerManagerEvent) {
    }
}

\org\allbinary\layer\event\LayerManagerEventListener::jclinit();

