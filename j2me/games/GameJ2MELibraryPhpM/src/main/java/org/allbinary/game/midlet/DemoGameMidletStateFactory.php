<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class DemoGameMidletStateFactory extends \java\lang\Object_ {
    public $NONE = null;
    public $START_DEMO = null;
    public $START_GAME = null;
    public $START_INPUT_MAPPING = null;
    public static $jci_DemoGameMidletStateFactory = false;
    public static $STATE = null;

    public static function jclinit() {
        if (self::$jci_DemoGameMidletStateFactory) {
            return;
        }
        self::$jci_DemoGameMidletStateFactory = true;
        self::$STATE = (new \org\allbinary\game\midlet\DemoGameMidletStateFactory())->jinit_DemoGameMidletStateFactory_0();
    }

    public function initFields_DemoGameMidletStateFactory() {
        $this->NONE = (new \org\allbinary\game\midlet\DemoGameMidletState())->jinit_DemoGameMidletState_0();
        $this->START_DEMO = (new \org\allbinary\game\midlet\DemoGameMidletState())->jinit_DemoGameMidletState_0();
        $this->START_GAME = (new \org\allbinary\game\midlet\DemoGameMidletState())->jinit_DemoGameMidletState_0();
        $this->START_INPUT_MAPPING = (new \org\allbinary\game\midlet\DemoGameMidletState())->jinit_DemoGameMidletState_0();
        return $this;
    }
    public function jinit_DemoGameMidletStateFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_DemoGameMidletStateFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$STATE;
    }
}

\org\allbinary\game\midlet\DemoGameMidletStateFactory::jclinit();

