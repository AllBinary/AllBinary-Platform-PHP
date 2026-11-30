<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\queue;

class BasicQueue extends \java\lang\Object_ {
    public $queueVector = null;
    public static $jci_BasicQueue = false;

    public static function jclinit() {
        if (self::$jci_BasicQueue) {
            return;
        }
        self::$jci_BasicQueue = true;
    }

    public function initFields_BasicQueue() {
        $this->queueVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_BasicQueue_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicQueue();
        return $this;
    }
    public function offer_1($anyType) {
        $this->queueVector->add_1($anyType);
        return true;
    }
    public function remove_1($anyType) {
        $this->queueVector->remove_1($anyType);
    }
    public function removeLast_0() {
        $anyType = $this->queueVector->get_1(\JR::i32($this->queueVector->size_0() - 1));
        $this->queueVector->remove_1($anyType);
        return $anyType;
    }
}

\org\allbinary\logic\util\queue\BasicQueue::jclinit();

