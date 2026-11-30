<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\file\upload;

class AbFileUpload extends \org\apache\commons\fileupload\FileUpload {
    public static $jci_AbFileUpload = false;

    public static function jclinit() {
        if (self::$jci_AbFileUpload) {
            return;
        }
        self::$jci_AbFileUpload = true;
    }

    public function initFields_AbFileUpload() {
        return $this;
    }
    public function jinit_AbFileUpload_1($fileItemFactory) {
        $this->jinit_FileUpload_1($fileItemFactory);
        $this->initFields_AbFileUpload();
        return $this;
    }
    public function getItemIterator_1($request) {
        return parent::getItemIterator_1((new \org\apache\commons\fileupload\servlet\ServletRequestContext())->jinit_ServletRequestContext_1($request));
    }
}

\org\allbinary\logic\communication\http\file\upload\AbFileUpload::jclinit();

