<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\queue;

class FileEmailQueue extends \java\lang\Object_ {
    public $domDocumentQueueInterface = null;
    public static $jci_FileEmailQueue = false;

    public static function jclinit() {
        if (self::$jci_FileEmailQueue) {
            return;
        }
        self::$jci_FileEmailQueue = true;
    }

    public function initFields_FileEmailQueue() {
        return $this;
    }
    public function jinit_FileEmailQueue_0() {
        $this->jinit_Object_0();
        $this->initFields_FileEmailQueue();
        return $this;
    }
}

\org\allbinary\logic\communication\smtp\queue\FileEmailQueue::jclinit();

