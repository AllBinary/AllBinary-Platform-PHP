<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonsPaintableFactory extends \java\lang\Object_ {
    public static $jci_TouchButtonsPaintableFactory = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonsPaintableFactory) {
            return;
        }
        self::$jci_TouchButtonsPaintableFactory = true;
    }

    public function initFields_TouchButtonsPaintableFactory() {
        return $this;
    }

    public function jinit_TouchButtonsPaintableFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchButtonsPaintableFactory();
        return $this;
    }
    public static function getInstance_1($basicColor) {
        return (new \org\allbinary\graphics\paint\Paintable())->jinit_Paintable_0();
    }
}

\org\allbinary\input\motion\button\TouchButtonsPaintableFactory::jclinit();

