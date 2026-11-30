<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonTurnLeftResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonTurnLeftResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonTurnLeftResource) {
            return;
        }
        self::$jci_TouchButtonTurnLeftResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonTurnLeftResource())->jinit_TouchButtonTurnLeftResource_0();
    }

    public function initFields_TouchButtonTurnLeftResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonTurnLeftResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_turn_left_arrow_64_by_64.png', '/touch_button_turn_left_arrow_hint_64_by_64.png');
        $this->initFields_TouchButtonTurnLeftResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonTurnLeftResource::jclinit();

