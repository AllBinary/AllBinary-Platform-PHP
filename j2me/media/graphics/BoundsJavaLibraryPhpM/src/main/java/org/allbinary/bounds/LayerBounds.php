<?php
// Generated Code Do Not Modify
namespace org\allbinary\bounds;

class LayerBounds extends \java\lang\Object_ implements \org\allbinary\bounds\event\BoundsChangeEventListener {
    public $logUtil = null;
    public $rectangle = null;
    public static $jci_LayerBounds = false;

    public static function jclinit() {
        if (self::$jci_LayerBounds) {
            return;
        }
        self::$jci_LayerBounds = true;
    }

    public function initFields_LayerBounds() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_LayerBounds_1($rectangle) {
        $this->jinit_Object_0();
        $this->initFields_LayerBounds();
        $this->rectangle = $rectangle;
        return $this;
    }
    public function getRectangleP_0() {
        return $this->rectangle;
    }
    public function visit_1($boundsVisitorInterface) {
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onBoundsChangeEvent_1($boundsChangeEvent) {
        $this->rectangle = $boundsChangeEvent->getRectangle_0();
    }
}

\org\allbinary\bounds\LayerBounds::jclinit();

