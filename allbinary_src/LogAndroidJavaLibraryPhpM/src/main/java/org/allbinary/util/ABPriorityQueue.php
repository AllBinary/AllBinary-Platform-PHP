<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ABPriorityQueue extends \java\util\PriorityQueue {
    public static $jci_ABPriorityQueue = false;

    public static function jclinit() {
        if (self::$jci_ABPriorityQueue) {
            return;
        }
        self::$jci_ABPriorityQueue = true;
    }

    public function initFields_ABPriorityQueue() {
        return $this;
    }

    public function jinit_ABPriorityQueue_0() {
        $this->jinit_PriorityQueue_0();
        $this->initFields_ABPriorityQueue();
        return $this;
    }
}

\org\allbinary\util\ABPriorityQueue::jclinit();

