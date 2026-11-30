<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\media\graphics\geography\map\racetrack;

class PathFinderGraphHackVisitor extends \org\allbinary\game\media\graphics\geography\map\racetrack\BasePathFinderGraphVisitor {
    public static $jci_PathFinderGraphHackVisitor = false;

    public static function jclinit() {
        if (self::$jci_PathFinderGraphHackVisitor) {
            return;
        }
        self::$jci_PathFinderGraphHackVisitor = true;
    }

    public function initFields_PathFinderGraphHackVisitor() {
        return $this;
    }
    public function jinit_PathFinderGraphHackVisitor_4($geographicMapInterface, $edgeMinimum, $minPathWeight, $maxPathWeight) {
        $this->jinit_BasePathFinderGraphVisitor_4($geographicMapInterface, $edgeMinimum, $minPathWeight, $maxPathWeight);
        $this->initFields_PathFinderGraphHackVisitor();
        return $this;
    }
    public function visit_3_Any_BasicArrayList_BasicArrayList($graph, $startPathFindingNodeList, $endPathFindingNodeList) {
        $this->fixStart_2($graph, $startPathFindingNodeList);
        $this->fixEnd_2($graph, $endPathFindingNodeList);
        $this->fixOverPassEdges_1($graph);
    }
    public function fixStart_2($graph, $startPathFindingNodeList) {
    }
    public function fixEnd_2($graph, $endPathFindingNodeList) {
    }
    public function fixOverPassEdges_1($graph) {
    }
    public function fixPath_3($startPathFindingNodeList, $endPathFindingNodeList, $pathList) {
    }
    public function removeOverPassEdges_1($pathList) {
    }
    public function isValid_1_Any($graphPath) {
        return false;
    }
    public function visit_3_SimpleWeightedGraph_BasicArrayList_BasicArrayList($a1, $a2, $a3) {
        return parent::visit_3_SimpleWeightedGraph_BasicArrayList_BasicArrayList($a1, $a2, $a3);
    }
    public function visit_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'SimpleWeightedGraph') && \JR::isA($a2, 'BasicArrayList') && \JR::isA($a3, 'BasicArrayList')) {
            return $this->visit_3_SimpleWeightedGraph_BasicArrayList_BasicArrayList($a1, $a2, $a3);
        }
        if (\JR::isA($a2, 'BasicArrayList') && \JR::isA($a3, 'BasicArrayList')) {
            return $this->visit_3_Any_BasicArrayList_BasicArrayList($a1, $a2, $a3);
        }
        return $this->visit_3_SimpleWeightedGraph_BasicArrayList_BasicArrayList($a1, $a2, $a3);
    }
    public function isValid_1_GraphPath($a1) {
        return parent::isValid_1_GraphPath($a1);
    }
    public function isValid_1($a1) {
        if (\JR::isA($a1, 'GraphPath')) {
            return $this->isValid_1_GraphPath($a1);
        }
        return $this->isValid_1_Any($a1);
    }
}

\org\allbinary\game\media\graphics\geography\map\racetrack\PathFinderGraphHackVisitor::jclinit();

