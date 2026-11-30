<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class AbFileInputStream extends \java\io\FileInputStream {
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
    public function jinit_AbFileInputStream_1($name) {
        $this->jinit_FileInputStream_1($name);
        $this->initFields_AbFileInputStream();
        return $this;
    }
    public static function createFromAbFile_1($file) {
        return (new \org\allbinary\logic\io\AbFileInputStream())->jinit_AbFileInputStream_1(\org\allbinary\logic\io\file\AbFileNativeUtil::get_1($file)->getPath_0());
    }
    public static function createFromFile_1($file) {
        return (new \org\allbinary\logic\io\AbFileInputStream())->jinit_AbFileInputStream_1($file->getPath_0());
    }
}

\org\allbinary\logic\io\AbFileInputStream::jclinit();

