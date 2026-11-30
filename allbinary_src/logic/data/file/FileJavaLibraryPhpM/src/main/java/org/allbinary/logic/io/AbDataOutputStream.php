<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class AbDataOutputStream extends \java\io\DataOutputStream {
    public static $jci_AbDataOutputStream = false;

    public static function jclinit() {
        if (self::$jci_AbDataOutputStream) {
            return;
        }
        self::$jci_AbDataOutputStream = true;
    }

    public function initFields_AbDataOutputStream() {
        return $this;
    }
    public function jinit_AbDataOutputStream_1($out) {
        $this->jinit_DataOutputStream_1($out);
        $this->initFields_AbDataOutputStream();
        return $this;
    }
}

\org\allbinary\logic\io\AbDataOutputStream::jclinit();

