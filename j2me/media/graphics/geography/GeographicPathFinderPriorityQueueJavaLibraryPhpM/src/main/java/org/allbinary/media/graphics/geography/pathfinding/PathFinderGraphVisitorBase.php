<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathFinderGraphVisitorBase extends \java\lang\Object_ {
    public static $jci_PathFinderGraphVisitorBase = false;

    public static function jclinit() {
        if (self::$jci_PathFinderGraphVisitorBase) {
            return;
        }
        self::$jci_PathFinderGraphVisitorBase = true;
    }

    public function initFields_PathFinderGraphVisitorBase() {
        return $this;
    }

    public function jinit_PathFinderGraphVisitorBase_0() {
        $this->jinit_Object_0();
        $this->initFields_PathFinderGraphVisitorBase();
        return $this;
    }
    public function visit_3($graph, $startPathFindingNodeList, $endPathFindingNodeList) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function fixPath_3($startPathFindingNodeList, $endPathFindingNodeList, $pathList) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isValid_1($graphPath) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getInvalidReason_1($graphPath) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathFinderGraphVisitorBase::jclinit();

