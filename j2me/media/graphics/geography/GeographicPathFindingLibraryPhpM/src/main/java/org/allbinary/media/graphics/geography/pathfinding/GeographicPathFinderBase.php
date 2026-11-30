<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class GeographicPathFinderBase extends \java\lang\Object_ {
    public $commonStrings = null;
    public static $jci_GeographicPathFinderBase = false;
    public static $NULL_GEOGRAPHIC_PATH_FINDER_BASE = null;

    public static function jclinit() {
        if (self::$jci_GeographicPathFinderBase) {
            return;
        }
        self::$jci_GeographicPathFinderBase = true;
        self::$NULL_GEOGRAPHIC_PATH_FINDER_BASE = (new \org\allbinary\media\graphics\geography\pathfinding\GeographicPathFinderBase())->jinit_GeographicPathFinderBase_0();
    }

    public function initFields_GeographicPathFinderBase() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_GeographicPathFinderBase_0() {
        $this->jinit_Object_0();
        $this->initFields_GeographicPathFinderBase();
        return $this;
    }
    public function searchTotalPath_3($startPathFindingNodeList, $endPathFindingNodeList, $totalPaths) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function searchTotalPathN_4($startPathFindingNodeList, $endPathFindingNodeList, $totalPaths, $multipassState) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\media\graphics\geography\pathfinding\GeographicPathFinderBase::jclinit();

