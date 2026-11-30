<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonResource extends \java\lang\Object_ {
    public $RESOURCE = null;
    public $HINT = null;
    public static $jci_TouchButtonResource = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonResource) {
            return;
        }
        self::$jci_TouchButtonResource = true;
    }

    public function initFields_TouchButtonResource() {
        return $this;
    }
    public function jinit_TouchButtonResource_2($resource, $hint) {
        $this->jinit_Object_0();
        $this->initFields_TouchButtonResource();
        $this->RESOURCE = $resource;
        $this->HINT = $hint;
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonResource::jclinit();

