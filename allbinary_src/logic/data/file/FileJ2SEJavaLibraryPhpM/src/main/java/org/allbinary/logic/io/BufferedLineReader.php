<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class BufferedLineReader extends \java\lang\Object_ {
    public $tmpIn = null;
    public static $jci_BufferedLineReader = false;

    public static function jclinit() {
        if (self::$jci_BufferedLineReader) {
            return;
        }
        self::$jci_BufferedLineReader = true;
    }

    public function initFields_BufferedLineReader() {
        return $this;
    }
    public function jinit_BufferedLineReader_1($file) {
        $this->jinit_Object_0();
        $this->initFields_BufferedLineReader();
        $this->tmpIn = (new \java\io\BufferedReader())->jinit_BufferedReader_1((new \java\io\FileReader())->jinit_FileReader_1(\org\allbinary\logic\io\file\AbFileNativeUtil::get_1($file)));
        return $this;
    }
    public function readUpToLines_1($readAheadIndex) {
    }
    public function readLine_0() {
        return $this->tmpIn->readLine_0();
    }
    public function ready_0() {
        return $this->tmpIn->ready_0();
    }
    public function getSize_0() {
        return 0;
    }
    public function getCurrent_0() {
        return 0;
    }
}

\org\allbinary\logic\io\BufferedLineReader::jclinit();

