<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonDownResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonDownResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonDownResource) {
            return;
        }
        self::$jci_TouchButtonDownResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonDownResource())->jinit_TouchButtonDownResource_0();
    }

    public function initFields_TouchButtonDownResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonDownResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_down_arrow_64_by_64.png', '/touch_button_down_arrow_hint_64_by_64.png');
        $this->initFields_TouchButtonDownResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonDownResource::jclinit();

