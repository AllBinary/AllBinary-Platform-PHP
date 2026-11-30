<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonGenericActionResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonGenericActionResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonGenericActionResource) {
            return;
        }
        self::$jci_TouchButtonGenericActionResource = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchButtonGenericActionResource())->jinit_TouchButtonGenericActionResource_0();
    }

    public function initFields_TouchButtonGenericActionResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonGenericActionResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_generic_action_64_by_64.png', '/touch_button_generic_action_hint_64_by_64.png');
        $this->initFields_TouchButtonGenericActionResource();
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchButtonGenericActionResource::jclinit();

