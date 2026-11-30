<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\contraints\display\browser;

class DisplayInBrowserContraints extends \java\lang\Object_ implements \org\allbinary\logic\control\contraints\display\browser\DisplayInBrowserContraintsInterface {
    public $frameable = false;
    public $mountable = false;
    public $quickFrameable = false;
    public $mountedLink = null;
    public static $jci_DisplayInBrowserContraints = false;

    public static function jclinit() {
        if (self::$jci_DisplayInBrowserContraints) {
            return;
        }
        self::$jci_DisplayInBrowserContraints = true;
    }

    public function initFields_DisplayInBrowserContraints() {
        return $this;
    }
    public function jinit_DisplayInBrowserContraints_1($node) {
        $this->jinit_Object_0();
        $this->initFields_DisplayInBrowserContraints();
        return $this;
    }
    public function isMountable_0() {
        return $this->mountable;
    }
    public function setMountable_1($mountable) {
        $this->mountable = $mountable;
    }
    public function isFrameable_0() {
        return $this->frameable;
    }
    public function setFrameable_1($frameable) {
        $this->frameable = $frameable;
    }
    public function isQuickFrameable_0() {
        return $this->quickFrameable;
    }
    public function setQuickFrameable_1($quickFrameable) {
        $this->quickFrameable = $quickFrameable;
    }
    public function getMountedLink_0() {
        return $this->mountedLink;
    }
    public function setMountedLink_1($mountedLink) {
        $this->mountedLink = $mountedLink;
    }
}

\org\allbinary\logic\control\contraints\display\browser\DisplayInBrowserContraints::jclinit();

