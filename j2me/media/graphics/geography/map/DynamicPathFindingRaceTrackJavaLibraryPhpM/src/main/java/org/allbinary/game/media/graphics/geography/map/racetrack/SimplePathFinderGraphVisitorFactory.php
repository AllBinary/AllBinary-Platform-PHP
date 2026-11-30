<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\media\graphics\geography\map\racetrack;

class SimplePathFinderGraphVisitorFactory extends \org\allbinary\media\graphics\geography\pathfinding\PathFinderGraphVisitorFactoryBase {
    public $edgeMinimum = 0;
    public $minPathWeight = 0;
    public $maxPathWeight = 0;
    public static $jci_SimplePathFinderGraphVisitorFactory = false;

    public static function jclinit() {
        if (self::$jci_SimplePathFinderGraphVisitorFactory) {
            return;
        }
        self::$jci_SimplePathFinderGraphVisitorFactory = true;
    }

    public function initFields_SimplePathFinderGraphVisitorFactory() {
        return $this;
    }
    public function jinit_SimplePathFinderGraphVisitorFactory_3($edgeMinimum, $minPathWeight, $maxPathWeight) {
        $this->jinit_PathFinderGraphVisitorFactoryBase_0();
        $this->initFields_SimplePathFinderGraphVisitorFactory();
        $this->edgeMinimum = $edgeMinimum;
        $this->minPathWeight = $minPathWeight;
        $this->maxPathWeight = $maxPathWeight;
        return $this;
    }
    public function getInstance_1($geographicMapInterface) {
        return (new \org\allbinary\game\media\graphics\geography\map\racetrack\BasePathFinderGraphVisitor())->jinit_BasePathFinderGraphVisitor_4($geographicMapInterface, $this->edgeMinimum, $this->minPathWeight, $this->maxPathWeight);
    }
}

\org\allbinary\game\media\graphics\geography\map\racetrack\SimplePathFinderGraphVisitorFactory::jclinit();

