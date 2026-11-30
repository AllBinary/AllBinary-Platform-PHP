<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\media\graphics\geography\map\racetrack;

class PathFinderGraphHackVisitorFactory extends \org\allbinary\media\graphics\geography\pathfinding\PathFinderGraphVisitorFactoryBase {
    public $edgeMinimum = 0;
    public $minPathWeight = 0;
    public $maxPathWeight = 0;
    public static $jci_PathFinderGraphHackVisitorFactory = false;

    public static function jclinit() {
        if (self::$jci_PathFinderGraphHackVisitorFactory) {
            return;
        }
        self::$jci_PathFinderGraphHackVisitorFactory = true;
    }

    public function initFields_PathFinderGraphHackVisitorFactory() {
        return $this;
    }
    public function jinit_PathFinderGraphHackVisitorFactory_3($edgeMinimum, $minPathWeight, $maxPathWeight) {
        $this->jinit_PathFinderGraphVisitorFactoryBase_0();
        $this->initFields_PathFinderGraphHackVisitorFactory();
        $this->edgeMinimum = $edgeMinimum;
        $this->minPathWeight = $minPathWeight;
        $this->maxPathWeight = $maxPathWeight;
        return $this;
    }
    public function getInstance_1($geographicMapInterface) {
        return (new \org\allbinary\game\media\graphics\geography\map\racetrack\PathFinderGraphHackVisitor())->jinit_PathFinderGraphHackVisitor_4($geographicMapInterface, $this->edgeMinimum, $this->minPathWeight, $this->maxPathWeight);
    }
}

\org\allbinary\game\media\graphics\geography\map\racetrack\PathFinderGraphHackVisitorFactory::jclinit();

