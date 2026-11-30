<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class LayerPlacementType extends \java\lang\Object_ {
    public $type = 0;
    public static $jci_LayerPlacementType = false;

    public static function jclinit() {
        if (self::$jci_LayerPlacementType) {
            return;
        }
        self::$jci_LayerPlacementType = true;
    }

    public function initFields_LayerPlacementType() {
        return $this;
    }
    public function jinit_LayerPlacementType_1($type) {
        $this->jinit_Object_0();
        $this->initFields_LayerPlacementType();
        $this->type = $type;
        return $this;
    }
    public function getType_0() {
        return $this->type;
    }
    public function setType_1($type) {
        $this->type = $type;
    }
}

\org\allbinary\game\layer\LayerPlacementType::jclinit();

