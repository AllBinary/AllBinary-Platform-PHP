<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\resource;

class TouchButtonUpgradeResource extends \org\allbinary\input\motion\button\TouchButtonResource {
    public static $jci_TouchButtonUpgradeResource = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonUpgradeResource) {
            return;
        }
        self::$jci_TouchButtonUpgradeResource = true;
        self::$instance = (new \org\allbinary\game\input\resource\TouchButtonUpgradeResource())->jinit_TouchButtonUpgradeResource_0();
    }

    public function initFields_TouchButtonUpgradeResource() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchButtonUpgradeResource_0() {
        $this->jinit_TouchButtonResource_2('/touch_button_upgrade_64_by_64.png', '/touch_button_upgrade_hint_64_by_64.png');
        $this->initFields_TouchButtonUpgradeResource();
        return $this;
    }
}

\org\allbinary\game\input\resource\TouchButtonUpgradeResource::jclinit();

