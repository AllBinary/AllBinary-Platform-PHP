<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonStrafeRightResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonStrafeRightResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonStrafeRightResource) {
            return;
        }
        self::$jci_TouchButtonStrafeRightResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonStrafeRightResource())->jinit_TouchButtonStrafeRightResource_0();
    }

    public function initFields_TouchButtonStrafeRightResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonStrafeRightResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_strafe_right_arrow_64_by_64.png', '/touch_button_strafe_right_arrow_hint_64_by_64.png');
        $this->initFields_TouchButtonStrafeRightResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonStrafeRightResource::jclinit();

