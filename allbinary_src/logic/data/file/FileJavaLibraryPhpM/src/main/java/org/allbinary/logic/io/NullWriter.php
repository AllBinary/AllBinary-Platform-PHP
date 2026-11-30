<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class NullWriter extends \java\io\Writer {
    public static $jci_NullWriter = false;
    public static $NULL_WRITER = null;

    public static function jclinit() {
        if (self::$jci_NullWriter) {
            return;
        }
        self::$jci_NullWriter = true;
        self::$NULL_WRITER = (new \org\allbinary\logic\io\NullWriter())->jinit_NullWriter_0();
    }

    public function initFields_NullWriter() {
        return $this;
    }

    public function jinit_NullWriter_0() {
        $this->jinit_Writer_0();
        $this->initFields_NullWriter();
        return $this;
    }
    public function write_1_int($c) {
    }
    public function write_3_charA_int_int($cbuf, $off, $len) {
    }
    public function write_1_String($str) {
    }
    public function write_3_String_int_int($str, $off, $len) {
    }
    public function flush_0() {
    }
    public function close_0() {
    }
    public function write_1_charA($a1) {
        return parent::write_1_charA($a1);
    }
    public function write_1($a1) {
        if (\JR::isInt($a1)) {
            return $this->write_1_int($a1);
        }
        if (\JR::isStr($a1)) {
            return $this->write_1_String($a1);
        }
        if (\JR::isArr($a1)) {
            return $this->write_1_charA($a1);
        }
        return $this->write_1_int($a1);
    }
    public function write_3($a1, $a2, $a3) {
        if (\JR::isStr($a1) && \JR::isInt($a2) && \JR::isInt($a3)) {
            return $this->write_3_String_int_int($a1, $a2, $a3);
        }
        if (\JR::isArr($a1) && \JR::isInt($a2) && \JR::isInt($a3)) {
            return $this->write_3_charA_int_int($a1, $a2, $a3);
        }
        return $this->write_3_String_int_int($a1, $a2, $a3);
    }
}

\org\allbinary\logic\io\NullWriter::jclinit();

