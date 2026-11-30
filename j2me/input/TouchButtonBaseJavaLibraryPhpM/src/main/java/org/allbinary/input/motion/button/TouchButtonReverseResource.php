<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonReverseResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonReverseResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonReverseResource) {
            return;
        }
        self::$jci_TouchButtonReverseResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonReverseResource())->jinit_TouchButtonReverseResource_0();
    }

    public function initFields_TouchButtonReverseResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonReverseResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_reverse_64_by_64.png', '/touch_button_reverse_hint_64_by_64.png');
        $this->initFields_TouchButtonReverseResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonReverseResource::jclinit();

