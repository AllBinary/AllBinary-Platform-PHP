<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\queue;

class EmailQueueFactory extends \java\lang\Object_ {
    public static $jci_EmailQueueFactory = false;
    public static $emailQueueInterface = null;

    public static function jclinit() {
        if (self::$jci_EmailQueueFactory) {
            return;
        }
        self::$jci_EmailQueueFactory = true;
        self::$emailQueueInterface = \org\allbinary\logic\communication\smtp\queue\BasicEmailQueue::getInstance_0();
    }

    public function initFields_EmailQueueFactory() {
        return $this;
    }
    public function jinit_EmailQueueFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_EmailQueueFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$emailQueueInterface;
    }
}

\org\allbinary\logic\communication\smtp\queue\EmailQueueFactory::jclinit();

