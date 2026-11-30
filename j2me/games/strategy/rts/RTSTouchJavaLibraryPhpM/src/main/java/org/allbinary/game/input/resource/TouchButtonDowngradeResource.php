<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\resource;

class TouchButtonDowngradeResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonDowngradeResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonDowngradeResource) {
            return;
        }
        self::$jci_TouchButtonDowngradeResource = true;
        self::$instance = (new \org\allbinary\game\input\resource\TouchButtonDowngradeResource())->jinit_TouchButtonDowngradeResource_0();
    }

    public function initFields_TouchButtonDowngradeResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonDowngradeResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_downgrade_64_by_64.png', '/touch_button_downgrade_hint_64_by_64.png');
        $this->initFields_TouchButtonDowngradeResource();
        return $this;
    }
}

\org\allbinary\game\input\resource\TouchButtonDowngradeResource::jclinit();

