<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonStrafeLeftResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonStrafeLeftResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonStrafeLeftResource) {
            return;
        }
        self::$jci_TouchButtonStrafeLeftResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonStrafeLeftResource())->jinit_TouchButtonStrafeLeftResource_0();
    }

    public function initFields_TouchButtonStrafeLeftResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonStrafeLeftResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_strafe_left_arrow_64_by_64.png', '/touch_button_strafe_left_arrow_hint_64_by_64.png');
        $this->initFields_TouchButtonStrafeLeftResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonStrafeLeftResource::jclinit();

