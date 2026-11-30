<?php
// Generated Code Do Not Modify
namespace org\allbinary\init;

class Init extends \java\lang\Object_ implements \org\allbinary\init\InitInterface {
    public $commonStrings = null;
    public static $jci_Init = false;

    public static function jclinit() {
        if (self::$jci_Init) {
            return;
        }
        self::$jci_Init = true;
    }

    public function initFields_Init() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_Init_0() {
        $this->jinit_Object_0();
        $this->initFields_Init();
        return $this;
    }
    public function init_0() {
    }
}

\org\allbinary\init\Init::jclinit();

