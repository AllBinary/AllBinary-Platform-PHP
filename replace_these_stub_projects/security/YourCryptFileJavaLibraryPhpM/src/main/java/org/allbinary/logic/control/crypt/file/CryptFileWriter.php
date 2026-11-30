<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\crypt\file;

class CryptFileWriter extends \java\lang\Object_ {
    public static $jci_CryptFileWriter = false;

    public static function jclinit() {
        if (self::$jci_CryptFileWriter) {
            return;
        }
        self::$jci_CryptFileWriter = true;
    }

    public function initFields_CryptFileWriter() {
        return $this;
    }
    public function jinit_CryptFileWriter_2($decryptedExtension, $encryptedExtension) {
        $this->jinit_Object_0();
        $this->initFields_CryptFileWriter();
        return $this;
    }
    public function write_2($fileAbPath, $document) {
    }
}

\org\allbinary\logic\control\crypt\file\CryptFileWriter::jclinit();

