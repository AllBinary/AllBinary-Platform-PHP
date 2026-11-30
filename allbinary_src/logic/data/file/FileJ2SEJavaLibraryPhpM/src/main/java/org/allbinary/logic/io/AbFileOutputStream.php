<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class AbFileOutputStream extends \java\io\FileOutputStream {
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
        return (new \org\allbinary\logic\io\AbFileOutputStream())->jinit_AbFileOutputStream_2($file->getPath_0(), false);
    }
    public static function createFromAbFileAppend_2($file, $append) {
        return (new \org\allbinary\logic\io\AbFileOutputStream())->jinit_AbFileOutputStream_2($file->getPath_0(), $append);
    }
    public static function createFromFilePath_1($name) {
        return (new \org\allbinary\logic\io\AbFileOutputStream())->jinit_AbFileOutputStream_2($name, false);
    }
    public static function createFromFilePathAppend_2($name, $append) {
        return (new \org\allbinary\logic\io\AbFileOutputStream())->jinit_AbFileOutputStream_2($name, $append);
    }
    public function jinit_AbFileOutputStream_2($name, $append) {
        $this->jinit_FileOutputStream_2($name, $append);
        $this->initFields_AbFileOutputStream();
        return $this;
    }
}

\org\allbinary\logic\io\AbFileOutputStream::jclinit();

