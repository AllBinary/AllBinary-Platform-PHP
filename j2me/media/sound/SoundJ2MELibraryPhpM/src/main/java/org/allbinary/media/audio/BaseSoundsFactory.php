<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class BaseSoundsFactory extends \java\lang\Object_ implements \org\allbinary\media\audio\SoundsFactoryInterface {
    public $initialized = false;
    public static $jci_BaseSoundsFactory = false;

    public static function jclinit() {
        if (self::$jci_BaseSoundsFactory) {
            return;
        }
        self::$jci_BaseSoundsFactory = true;
    }

    public function initFields_BaseSoundsFactory() {
        return $this;
    }

    public function jinit_BaseSoundsFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseSoundsFactory();
        return $this;
    }
    public function init_0() {
    }
    public function getSoundInterfaceArray_0() {
        return \JR::newArray(0, null);
    }
    public function setInitialized_1($initialized) {
        $this->initialized = $initialized;
    }
    public function isInitialized_0() {
        return $this->initialized;
    }
}

\org\allbinary\media\audio\BaseSoundsFactory::jclinit();

