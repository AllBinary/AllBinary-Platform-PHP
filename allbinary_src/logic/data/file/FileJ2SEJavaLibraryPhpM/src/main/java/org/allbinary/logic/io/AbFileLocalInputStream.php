<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class AbFileLocalInputStream extends \org\allbinary\logic\io\AbFileInputStream {
    public static $jci_AbFileLocalInputStream = false;

    public static function jclinit() {
        if (self::$jci_AbFileLocalInputStream) {
            return;
        }
        self::$jci_AbFileLocalInputStream = true;
    }

    public function initFields_AbFileLocalInputStream() {
        return $this;
    }
    public function jinit_AbFileLocalInputStream_1($file) {
        $this->jinit_AbFileInputStream_1(\org\allbinary\logic\io\file\AbFileNativeUtil::get_1($file)->getPath_0());
        $this->initFields_AbFileLocalInputStream();
        return $this;
    }
}

\org\allbinary\logic\io\AbFileLocalInputStream::jclinit();

