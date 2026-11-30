<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class AbDataInputStream extends \java\io\DataInputStream {
    public static $jci_AbDataInputStream = false;

    public static function jclinit() {
        if (self::$jci_AbDataInputStream) {
            return;
        }
        self::$jci_AbDataInputStream = true;
    }

    public function initFields_AbDataInputStream() {
        return $this;
    }
    public function jinit_AbDataInputStream_1($out) {
        $this->jinit_DataInputStream_1($out);
        $this->initFields_AbDataInputStream();
        return $this;
    }
}

\org\allbinary\logic\io\AbDataInputStream::jclinit();

