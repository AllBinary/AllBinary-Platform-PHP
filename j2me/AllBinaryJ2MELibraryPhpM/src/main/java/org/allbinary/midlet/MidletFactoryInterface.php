<?php
// Generated Code Do Not Modify
namespace org\allbinary\midlet;

class MidletFactoryInterface extends \java\lang\Object_ {
    public static $jci_MidletFactoryInterface = false;

    public static function jclinit() {
        if (self::$jci_MidletFactoryInterface) {
            return;
        }
        self::$jci_MidletFactoryInterface = true;
    }

    public function initFields_MidletFactoryInterface() {
        return $this;
    }

    public function jinit_MidletFactoryInterface_0() {
        $this->jinit_Object_0();
        $this->initFields_MidletFactoryInterface();
        return $this;
    }
    public function getInstance_0() {
        return \org\allbinary\midlet\AllBinaryMidlet::getNullInstance_0();
    }
}

\org\allbinary\midlet\MidletFactoryInterface::jclinit();

