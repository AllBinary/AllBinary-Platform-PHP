<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonStartResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonStartResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonStartResource) {
            return;
        }
        self::$jci_TouchButtonStartResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonStartResource())->jinit_TouchButtonStartResource_0();
    }

    public function initFields_TouchButtonStartResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonStartResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_start_64_by_64.png', '/touch_button_start_hint_64_by_64.png');
        $this->initFields_TouchButtonStartResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonStartResource::jclinit();

