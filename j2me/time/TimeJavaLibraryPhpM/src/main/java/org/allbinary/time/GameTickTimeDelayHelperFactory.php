<?php
// Generated Code Do Not Modify
namespace org\allbinary\time;

class GameTickTimeDelayHelperFactory extends \java\lang\Object_ {
    public static $jci_GameTickTimeDelayHelperFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameTickTimeDelayHelperFactory) {
            return;
        }
        self::$jci_GameTickTimeDelayHelperFactory = true;
        self::$instance = (new \org\allbinary\time\GameTickTimeDelayHelper())->jinit_GameTickTimeDelayHelper_1(-1);
    }

    public function initFields_GameTickTimeDelayHelperFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GameTickTimeDelayHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameTickTimeDelayHelperFactory();
        return $this;
    }
}

\org\allbinary\time\GameTickTimeDelayHelperFactory::jclinit();

