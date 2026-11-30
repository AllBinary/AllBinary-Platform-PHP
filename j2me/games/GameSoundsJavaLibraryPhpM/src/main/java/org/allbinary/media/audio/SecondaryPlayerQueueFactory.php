<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class SecondaryPlayerQueueFactory extends \java\lang\Object_ {
    public static $jci_SecondaryPlayerQueueFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_SecondaryPlayerQueueFactory) {
            return;
        }
        self::$jci_SecondaryPlayerQueueFactory = true;
        self::$SINGLETON = (new \org\allbinary\media\audio\PlayerQueue())->jinit_PlayerQueue_1(4);
    }

    public function initFields_SecondaryPlayerQueueFactory() {
        return $this;
    }

    public function jinit_SecondaryPlayerQueueFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SecondaryPlayerQueueFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\media\audio\SecondaryPlayerQueueFactory::jclinit();

