<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class NullOutputStream extends \java\io\OutputStream {
    public static $jci_NullOutputStream = false;
    public static $NULL_OUTPUT_STREAM = null;

    public static function jclinit() {
        if (self::$jci_NullOutputStream) {
            return;
        }
        self::$jci_NullOutputStream = true;
        self::$NULL_OUTPUT_STREAM = (new \org\allbinary\logic\io\NullOutputStream())->jinit_NullOutputStream_0();
    }

    public function initFields_NullOutputStream() {
        return $this;
    }

    public function jinit_NullOutputStream_0() {
        $this->jinit_OutputStream_0();
        $this->initFields_NullOutputStream();
        return $this;
    }
    public function write_1_int($b) {
    }
    public function write_3($b, $off, $len) {
    }
    public function close_0() {
    }
    public function write_1_byteA($a1) {
        return parent::write_1_byteA($a1);
    }
    public function write_1($a1) {
        if (\JR::isInt($a1)) {
            return $this->write_1_int($a1);
        }
        if (\JR::isArr($a1)) {
            return $this->write_1_byteA($a1);
        }
        return $this->write_1_int($a1);
    }
}

\org\allbinary\logic\io\NullOutputStream::jclinit();

