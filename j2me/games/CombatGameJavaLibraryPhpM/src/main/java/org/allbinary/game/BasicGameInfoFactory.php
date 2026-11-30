<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class BasicGameInfoFactory extends \java\lang\Object_ {
    public $currentReleaseIndex = 0;
    public $currentDestroyIndex = 0;
    public $total = 0;
    public static $jci_BasicGameInfoFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_BasicGameInfoFactory) {
            return;
        }
        self::$jci_BasicGameInfoFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\BasicGameInfoFactory())->jinit_BasicGameInfoFactory_0();
    }

    public function initFields_BasicGameInfoFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_BasicGameInfoFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicGameInfoFactory();
        return $this;
    }
    public function init_1($total) {
        $this->currentReleaseIndex = 0;
        $this->currentDestroyIndex = 0;
        $this->total = $total;
    }
    public function isPeaked_0() {
        if (($this->currentDestroyIndex >= $this->total)) {
            return true;
        } else {
            return false;
        }
    }
    public function howManyLeft_0() {
        return \JR::i32($this->total - $this->currentDestroyIndex);
    }
}

\org\allbinary\game\BasicGameInfoFactory::jclinit();

