<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class GeographicMapEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_GeographicMapEventHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GeographicMapEventHandler) {
            return;
        }
        self::$jci_GeographicMapEventHandler = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\GeographicMapEventHandler())->jinit_GeographicMapEventHandler_0();
    }

    public function initFields_GeographicMapEventHandler() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GeographicMapEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_GeographicMapEventHandler();
        return $this;
    }
    public function addListener_1($gameLayer) {
        if ((!$this->list->contains_1($gameLayer))) {
            $this->list->add_1($gameLayer);
        }
    }
    public function removeAllListeners_0() {
        $this->list->clear_0();
        parent::removeAllListeners_0();
    }
    public function removeListener_1($eventListenerInterface) {
        $this->list->remove_1($eventListenerInterface);
        parent::removeListener_1($eventListenerInterface);
    }
    public function fireEvent_0() {
        $index = $this->list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            try {
                $gameLayer = $this->list->get_1($index);
                $gameLayer->move_0();
            } catch (\Throwable $jxN69975) {
                $jcN69975 = \JR::caught($jxN69975);
                if (($jcN69975 instanceof \java\lang\Exception)) {
                    $e = $jcN69975;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN69975;
                }
            }
        }
    }
}

\org\allbinary\media\graphics\geography\map\GeographicMapEventHandler::jclinit();

