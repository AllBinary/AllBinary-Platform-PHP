<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonUpResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonUpResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonUpResource) {
            return;
        }
        self::$jci_TouchButtonUpResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonUpResource())->jinit_TouchButtonUpResource_0();
    }

    public function initFields_TouchButtonUpResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonUpResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_up_arrow_64_by_64.png', '/touch_button_up_arrow_hint_64_by_64.png');
        $this->initFields_TouchButtonUpResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonUpResource::jclinit();

