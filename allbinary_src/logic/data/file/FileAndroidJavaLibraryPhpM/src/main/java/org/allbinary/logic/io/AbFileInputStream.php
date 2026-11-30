<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class AbFileInputStream extends \java\io\InputStream {
    public $fileInputStream = null;
    public static $jci_AbFileInputStream = false;

    public static function jclinit() {
        if (self::$jci_AbFileInputStream) {
            return;
        }
        self::$jci_AbFileInputStream = true;
    }

    public function initFields_AbFileInputStream() {
        return $this;
    }
    public function jinit_AbFileInputStream_1($fileInputStream) {
        $this->jinit_InputStream_0();
        $this->initFields_AbFileInputStream();
        $this->fileInputStream = $fileInputStream;
        return $this;
    }
    public function mark_1($readlimit) {
        $this->fileInputStream->mark_1($readlimit);
    }
    public function markSupported_0() {
        return $this->fileInputStream->markSupported_0();
    }
    public function reset_0() {
        $this->fileInputStream->reset_0();
    }
    public function available_0() {
        return $this->fileInputStream->available_0();
    }
    public function close_0() {
        $this->fileInputStream->close_0();
    }
    public function getChannel_0() {
        return $this->fileInputStream->getChannel_0();
    }
    public function read_0() {
        return $this->fileInputStream->read_0();
    }
    public function read_1($b) {
        return $this->fileInputStream->read_1($b);
    }
    public function read_3($buffer, $offset, $count) {
        return $this->fileInputStream->read_3($buffer, $offset, $count);
    }
    public function skip_1($n) {
        return $this->fileInputStream->skip_1($n);
    }
}

\org\allbinary\logic\io\AbFileInputStream::jclinit();

