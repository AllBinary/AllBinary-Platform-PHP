<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class LaptopGameInputMapping extends \org\allbinary\game\input\PCGameInputMapping {
    public static $jci_LaptopGameInputMapping = false;

    public static function jclinit() {
        if (self::$jci_LaptopGameInputMapping) {
            return;
        }
        self::$jci_LaptopGameInputMapping = true;
    }

    public function initFields_LaptopGameInputMapping() {
        return $this;
    }

    public function jinit_LaptopGameInputMapping_0() {
        $this->jinit_PCGameInputMapping_0();
        $this->initFields_LaptopGameInputMapping();
        return $this;
    }
    public function getDefault_0() {
        return (new \org\allbinary\game\input\LaptopDefaultGameInputMapping())->jinit_LaptopDefaultGameInputMapping_0()->getInputMapping_0();
    }
}

\org\allbinary\game\input\LaptopGameInputMapping::jclinit();

