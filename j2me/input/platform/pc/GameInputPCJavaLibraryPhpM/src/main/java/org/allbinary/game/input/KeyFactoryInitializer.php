<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class KeyFactoryInitializer extends \org\allbinary\init\Init {
    public $logUtil = null;
    public static $jci_KeyFactoryInitializer = false;

    public static function jclinit() {
        if (self::$jci_KeyFactoryInitializer) {
            return;
        }
        self::$jci_KeyFactoryInitializer = true;
    }

    public function initFields_KeyFactoryInitializer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_KeyFactoryInitializer_0() {
        $this->jinit_Init_0();
        $this->initFields_KeyFactoryInitializer();
        return $this;
    }
    public function init_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->INIT);
        \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->initWithRange_2(0x2D0, 6);
    }
}

\org\allbinary\game\input\KeyFactoryInitializer::jclinit();

