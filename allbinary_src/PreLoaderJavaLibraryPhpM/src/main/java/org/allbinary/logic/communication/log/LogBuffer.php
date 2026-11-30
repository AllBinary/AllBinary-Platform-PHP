<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogBuffer extends \java\lang\Object_ {
    public $logUtil = null;
    public $logEntryVector = null;
    public static $jci_LogBuffer = false;

    public static function jclinit() {
        if (self::$jci_LogBuffer) {
            return;
        }
        self::$jci_LogBuffer = true;
    }

    public function initFields_LogBuffer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_LogBuffer_0() {
        $this->jinit_Object_0();
        $this->initFields_LogBuffer();
        $this->logEntryVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function add_1($log) {
        $this->logEntryVector->add_1($log);
    }
    public function logAll_0() {
        $size = $this->logEntryVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $log = $this->logEntryVector->get_1($index);
            $this->logUtil->putL_1($log);
        }
    }
}

\org\allbinary\logic\communication\log\LogBuffer::jclinit();

