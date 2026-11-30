<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class AbFileOutputStream extends \java\io\OutputStream {
    public $fileOutputStream = null;
    public static $jci_AbFileOutputStream = false;

    public static function jclinit() {
        if (self::$jci_AbFileOutputStream) {
            return;
        }
        self::$jci_AbFileOutputStream = true;
    }

    public function initFields_AbFileOutputStream() {
        return $this;
    }
    public static function createFromAbFile_1($file) {
        return (new \org\allbinary\logic\io\AbFileOutputStream())->jinit_AbFileOutputStream_1((new \java\io\FileOutputStream())->jinit_FileOutputStream_1(\org\allbinary\logic\io\file\AbFileNativeUtil::get_1($file)));
    }
    public static function createFromAbFileAppend_2($file, $append) {
        return (new \org\allbinary\logic\io\AbFileOutputStream())->jinit_AbFileOutputStream_1((new \java\io\FileOutputStream())->jinit_FileOutputStream_1($file->getPath_0()));
    }
    public static function createFromFilePath_1($name) {
        return (new \org\allbinary\logic\io\AbFileOutputStream())->jinit_AbFileOutputStream_1((new \java\io\FileOutputStream())->jinit_FileOutputStream_1($name));
    }
    public static function createFromFilePathAppend_2($name, $append) {
        return (new \org\allbinary\logic\io\AbFileOutputStream())->jinit_AbFileOutputStream_1((new \java\io\FileOutputStream())->jinit_FileOutputStream_1($name));
    }
    public function jinit_AbFileOutputStream_1($fileOutputStream) {
        $this->jinit_OutputStream_0();
        $this->initFields_AbFileOutputStream();
        $this->fileOutputStream = $fileOutputStream;
        return $this;
    }
    public function close_0() {
        $this->fileOutputStream->close_0();
    }
    public function getChannel_0() {
        return $this->fileOutputStream->getChannel_0();
    }
    public function write_1_byteA($buffer) {
        $this->fileOutputStream->write_1($buffer);
    }
    public function write_3($buffer, $offset, $count) {
        $this->fileOutputStream->write_3($buffer, $offset, $count);
    }
    public function write_1_int($b) {
        $this->fileOutputStream->write_1($b);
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

\org\allbinary\logic\io\AbFileOutputStream::jclinit();

