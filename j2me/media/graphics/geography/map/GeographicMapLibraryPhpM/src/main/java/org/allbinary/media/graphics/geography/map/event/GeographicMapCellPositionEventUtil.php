<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\event;

class GeographicMapCellPositionEventUtil extends \java\lang\Object_ {
    public $geographicMapCellPositionEvent = null;
    public $geographicMapCellPositionEventHandler = null;
    public static $jci_GeographicMapCellPositionEventUtil = false;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellPositionEventUtil) {
            return;
        }
        self::$jci_GeographicMapCellPositionEventUtil = true;
    }

    public function initFields_GeographicMapCellPositionEventUtil() {
        $this->geographicMapCellPositionEventHandler = \org\allbinary\media\graphics\geography\map\event\GeographicMapCellPositionEventHandler::getInstance_0();
        return $this;
    }
    public function jinit_GeographicMapCellPositionEventUtil_1($anyType) {
        $this->jinit_Object_0();
        $this->initFields_GeographicMapCellPositionEventUtil();
        $this->geographicMapCellPositionEvent = (new \org\allbinary\media\graphics\geography\map\event\GeographicMapCellPositionEvent())->jinit_GeographicMapCellPositionEvent_2($anyType, \org\allbinary\graphics\CellPositionFactory::getInstance_0()->NONE);
        return $this;
    }
    public function update_1($geographicMapCellPositionTracking) {
        $this->geographicMapCellPositionEvent->setGeographicMapCellPosition_1($geographicMapCellPositionTracking->getCurrentGeographicMapCellPosition_0());
        $this->geographicMapCellPositionEventHandler->fireEvent_1($this->geographicMapCellPositionEvent);
    }
    public function remove_1($geographicMapCellPositionTracking) {
        $this->geographicMapCellPositionEvent->setGeographicMapCellPosition_1($geographicMapCellPositionTracking->getCurrentGeographicMapCellPosition_0());
        $this->geographicMapCellPositionEventHandler->fireRemoveEvent_1($this->geographicMapCellPositionEvent);
    }
}

\org\allbinary\media\graphics\geography\map\event\GeographicMapCellPositionEventUtil::jclinit();

