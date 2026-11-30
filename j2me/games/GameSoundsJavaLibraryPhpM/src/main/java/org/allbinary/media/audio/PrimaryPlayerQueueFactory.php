<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class PrimaryPlayerQueueFactory extends \java\lang\Object_ {
    public static $jci_PrimaryPlayerQueueFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_PrimaryPlayerQueueFactory) {
            return;
        }
        self::$jci_PrimaryPlayerQueueFactory = true;
        self::$SINGLETON = (new \org\allbinary\media\audio\PlayerQueue())->jinit_PlayerQueue_1(4);
    }

    public function initFields_PrimaryPlayerQueueFactory() {
        return $this;
    }

    public function jinit_PrimaryPlayerQueueFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PrimaryPlayerQueueFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\media\audio\PrimaryPlayerQueueFactory::jclinit();

