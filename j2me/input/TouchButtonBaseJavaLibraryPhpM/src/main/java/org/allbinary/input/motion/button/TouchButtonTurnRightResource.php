<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonTurnRightResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonTurnRightResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonTurnRightResource) {
            return;
        }
        self::$jci_TouchButtonTurnRightResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonTurnRightResource())->jinit_TouchButtonTurnRightResource_0();
    }

    public function initFields_TouchButtonTurnRightResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonTurnRightResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_turn_right_arrow_64_by_64.png', '/touch_button_turn_right_arrow_hint_64_by_64.png');
        $this->initFields_TouchButtonTurnRightResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonTurnRightResource::jclinit();

