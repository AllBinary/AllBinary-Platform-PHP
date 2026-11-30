<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map;

class GeographicMapCellHistoryProgress extends \org\allbinary\media\graphics\geography\map\GeographicMapCellHistoryProgressBase {
    public $totalVisitedArray = null;
    public $geographicMapCellHistoryArray = null;
    public static $jci_GeographicMapCellHistoryProgress = false;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellHistoryProgress) {
            return;
        }
        self::$jci_GeographicMapCellHistoryProgress = true;
    }

    public function initFields_GeographicMapCellHistoryProgress() {
        $this->totalVisitedArray = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY;
        $this->geographicMapCellHistoryArray = \org\allbinary\media\graphics\geography\map\GeographicMapCellHistory::$NULL_GEOGRPAHIC_MAP_HISTORY_ARRAY;
        return $this;
    }
    public function jinit_GeographicMapCellHistoryProgress_1($geographicMapCellHistoryArray) {
        $this->jinit_GeographicMapCellHistoryProgressBase_0();
        $this->initFields_GeographicMapCellHistoryProgress();
        $this->geographicMapCellHistoryArray = $geographicMapCellHistoryArray;
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $this->totalVisitedArray = \JR::newArray(\count($this->geographicMapCellHistoryArray), 0);
    }
    public function isAnyProgress_0() {
        $isProgressing = false;
        $size = \count($this->geographicMapCellHistoryArray);
        $currentTotalVisited = 0;
        $totalVisited = 0;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $totalVisited = $this->geographicMapCellHistoryArray[$index]->getTotalVisited_0();
            $currentTotalVisited = $this->totalVisitedArray[$index];
            if (($currentTotalVisited < $totalVisited)) {
                $isProgressing = true;
                $this->totalVisitedArray[$index] = $totalVisited;
            }
        }
        return $isProgressing;
    }
}

\org\allbinary\media\graphics\geography\map\GeographicMapCellHistoryProgress::jclinit();

