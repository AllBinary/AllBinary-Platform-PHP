<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class PickedUpLayerType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_PickedUpLayerType = false;

    public static function jclinit() {
        if (self::$jci_PickedUpLayerType) {
            return;
        }
        self::$jci_PickedUpLayerType = true;
    }

    public function initFields_PickedUpLayerType() {
        return $this;
    }
    public function jinit_PickedUpLayerType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_PickedUpLayerType();
        $this->name = $name;
        return $this;
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\game\layer\pickup\PickedUpLayerType::jclinit();

