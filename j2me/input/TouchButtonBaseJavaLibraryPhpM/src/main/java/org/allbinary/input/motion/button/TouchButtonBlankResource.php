<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonBlankResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonBlankResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonBlankResource) {
            return;
        }
        self::$jci_TouchButtonBlankResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonBlankResource())->jinit_TouchButtonBlankResource_0();
    }

    public function initFields_TouchButtonBlankResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonBlankResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_64_by_64.png', '/touch_button_hint_64_by_64.png');
        $this->initFields_TouchButtonBlankResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonBlankResource::jclinit();

