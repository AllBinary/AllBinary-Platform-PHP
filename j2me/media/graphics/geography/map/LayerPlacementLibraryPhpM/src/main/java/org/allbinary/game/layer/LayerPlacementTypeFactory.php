<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class LayerPlacementTypeFactory extends \java\lang\Object_ {
    public $MAP = null;
    public $LEFT = null;
    public $DOWN = null;
    public $UP = null;
    public $RIGHT = null;
    public static $jci_LayerPlacementTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LayerPlacementTypeFactory) {
            return;
        }
        self::$jci_LayerPlacementTypeFactory = true;
        self::$instance = (new \org\allbinary\game\layer\LayerPlacementTypeFactory())->jinit_LayerPlacementTypeFactory_0();
    }

    public function initFields_LayerPlacementTypeFactory() {
        $this->MAP = (new \org\allbinary\game\layer\LayerPlacementType())->jinit_LayerPlacementType_1(\java\lang\Integer::$MAX_VALUE);
        $this->LEFT = (new \org\allbinary\game\layer\LayerPlacementType())->jinit_LayerPlacementType_1(\org\allbinary\direction\DirectionFactory::getInstance_0()->LEFT->getValue_0());
        $this->DOWN = (new \org\allbinary\game\layer\LayerPlacementType())->jinit_LayerPlacementType_1(\org\allbinary\direction\DirectionFactory::getInstance_0()->DOWN->getValue_0());
        $this->UP = (new \org\allbinary\game\layer\LayerPlacementType())->jinit_LayerPlacementType_1(\org\allbinary\direction\DirectionFactory::getInstance_0()->UP->getValue_0());
        $this->RIGHT = (new \org\allbinary\game\layer\LayerPlacementType())->jinit_LayerPlacementType_1(\org\allbinary\direction\DirectionFactory::getInstance_0()->RIGHT->getValue_0());
        return $this;
    }

    public function jinit_LayerPlacementTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LayerPlacementTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\layer\LayerPlacementTypeFactory::jclinit();

