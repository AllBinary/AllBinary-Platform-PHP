<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class NullReader extends \java\io\Reader {
    public static $jci_NullReader = false;
    public static $NULL_READER = null;

    public static function jclinit() {
        if (self::$jci_NullReader) {
            return;
        }
        self::$jci_NullReader = true;
        self::$NULL_READER = (new \org\allbinary\logic\io\NullReader())->jinit_NullReader_0();
    }

    public function initFields_NullReader() {
        return $this;
    }

    public function jinit_NullReader_0() {
        $this->jinit_Reader_0();
        $this->initFields_NullReader();
        return $this;
    }
    public function read_0() {
        return -1;
    }
    public function read_3($cbuf, $off, $len) {
        return -1;
    }
    public function ready_0() {
        return false;
    }
    public function skip_1($n) {
        return 0;
    }
    public function close_0() {
    }
}

\org\allbinary\logic\io\NullReader::jclinit();

