<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\media\graphics\geography\map\racetrack;

class BasePathFinderGraphVisitor extends \org\allbinary\media\graphics\geography\pathfinding\PathFinderGraphVisitorBase {
    public $geographicMapInterface = null;
    public $edgeMinimum = 0;
    public $minPathWeight = 0;
    public $maxPathWeight = 0;
    public static $jci_BasePathFinderGraphVisitor = false;

    public static function jclinit() {
        if (self::$jci_BasePathFinderGraphVisitor) {
            return;
        }
        self::$jci_BasePathFinderGraphVisitor = true;
    }

    public function initFields_BasePathFinderGraphVisitor() {
        return $this;
    }
    public function jinit_BasePathFinderGraphVisitor_4($geographicMapInterface, $edgeMinimum, $minPathWeight, $maxPathWeight) {
        $this->jinit_PathFinderGraphVisitorBase_0();
        $this->initFields_BasePathFinderGraphVisitor();
        $this->geographicMapInterface = $geographicMapInterface;
        $this->edgeMinimum = $edgeMinimum;
        $this->minPathWeight = $minPathWeight;
        $this->maxPathWeight = $maxPathWeight;
        return $this;
    }
    public function visit_3_SimpleWeightedGraph_BasicArrayList_BasicArrayList($graph, $startPathFindingNodeList, $endPathFindingNodeList) {
    }
    public function fixPath_3($startPathFindingNodeList, $endPathFindingNodeList, $pathList) {
        $index = \JR::i32($startPathFindingNodeList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $startPathFindingNode = $startPathFindingNodeList->get_1($index);
            $pathList->remove_1($startPathFindingNode->geographicMapCellPosition);
            $pathList->addAt_2(0, $startPathFindingNode->geographicMapCellPosition);
        }
    }
    public function isValid_1_GraphPath($graphPath) {
        if (((($graphPath->getEdgeList_0()->size_0() > $this->edgeMinimum) && ($graphPath->getWeight_0() < $this->maxPathWeight)) && ($graphPath->getWeight_0() > $this->minPathWeight))) {
            return true;
        } else {
            return false;
        }
    }
    public function getInvalidReason_1_GraphPath($graphPath) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        if (($graphPath->getEdgeList_0()->size_0() < $this->edgeMinimum)) {
            $stringBuffer->append_1(('Ignoring Small: ' . ($graphPath->getEdgeList_0()->size_0())));
        }
        if (($graphPath->getWeight_0() <= $this->minPathWeight)) {
            $stringBuffer->append_1((' Low Weighted Path: ' . ($graphPath->getWeight_0())));
        }
        if (($graphPath->getWeight_0() >= $this->maxPathWeight)) {
            $stringBuffer->append_1((' To High Weighted Path: ' . ($graphPath->getWeight_0())));
        }
        return $stringBuffer->toString_0();
    }
    public function visit_3_Any_BasicArrayList_BasicArrayList($a1, $a2, $a3) {
        return parent::visit_3_Any_BasicArrayList_BasicArrayList($a1, $a2, $a3);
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
    public function isValid_1_Any($a1) {
        return parent::isValid_1_Any($a1);
    }
    public function isValid_1($a1) {
        if (\JR::isA($a1, 'GraphPath')) {
            return $this->isValid_1_GraphPath($a1);
        }
        return $this->isValid_1_Any($a1);
    }
    public function getInvalidReason_1_Any($a1) {
        return parent::getInvalidReason_1_Any($a1);
    }
    public function getInvalidReason_1($a1) {
        if (\JR::isA($a1, 'GraphPath')) {
            return $this->getInvalidReason_1_GraphPath($a1);
        }
        return $this->getInvalidReason_1_Any($a1);
    }
}

\org\allbinary\game\media\graphics\geography\map\racetrack\BasePathFinderGraphVisitor::jclinit();

