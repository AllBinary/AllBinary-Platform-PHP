<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonsPaintableCompositeFactory extends \java\lang\Object_ {
    public static $jci_TouchButtonsPaintableCompositeFactory = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonsPaintableCompositeFactory) {
            return;
        }
        self::$jci_TouchButtonsPaintableCompositeFactory = true;
    }

    public function initFields_TouchButtonsPaintableCompositeFactory() {
        return $this;
    }

    public function jinit_TouchButtonsPaintableCompositeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchButtonsPaintableCompositeFactory();
        return $this;
    }
    public static function getInstance_2($inputMappingInterface, $basicColor) {
        return (new \org\allbinary\input\motion\button\TouchButtonsPaintableComposite())->jinit_TouchButtonsPaintableComposite_2($inputMappingInterface, $basicColor);
    }
}

\org\allbinary\input\motion\button\TouchButtonsPaintableCompositeFactory::jclinit();

