<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonFireResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonFireResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonFireResource) {
            return;
        }
        self::$jci_TouchButtonFireResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonFireResource())->jinit_TouchButtonFireResource_0();
    }

    public function initFields_TouchButtonFireResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonFireResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_fire_64_by_64.png', '/touch_button_fire_hint_64_by_64.png');
        $this->initFields_TouchButtonFireResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonFireResource::jclinit();

