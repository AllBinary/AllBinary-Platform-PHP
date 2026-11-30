<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class DesktopGameInputMapping extends \org\allbinary\game\input\PCGameInputMapping {
    public static $jci_DesktopGameInputMapping = false;

    public static function jclinit() {
        if (self::$jci_DesktopGameInputMapping) {
            return;
        }
        self::$jci_DesktopGameInputMapping = true;
    }

    public function initFields_DesktopGameInputMapping() {
        return $this;
    }

    public function jinit_DesktopGameInputMapping_0() {
        $this->jinit_PCGameInputMapping_0();
        $this->initFields_DesktopGameInputMapping();
        return $this;
    }
    public function getDefault_0() {
        return (new \org\allbinary\game\input\DesktopDefaultGameInputMapping())->jinit_DesktopDefaultGameInputMapping_0()->getInputMapping_0();
    }
}

\org\allbinary\game\input\DesktopGameInputMapping::jclinit();

