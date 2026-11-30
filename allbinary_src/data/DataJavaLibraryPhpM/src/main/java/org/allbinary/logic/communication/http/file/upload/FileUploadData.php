<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\file\upload;

class FileUploadData extends \java\lang\Object_ {
    public $FILE = null;
    public $UPLOAD_TO_FILE_PATH = null;
    public $FILE_DATA = null;
    public static $jci_FileUploadData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FileUploadData) {
            return;
        }
        self::$jci_FileUploadData = true;
        self::$instance = (new \org\allbinary\logic\communication\http\file\upload\FileUploadData())->jinit_FileUploadData_0();
    }

    public function initFields_FileUploadData() {
        $this->FILE = 'download_file_permissions.xml';
        $this->UPLOAD_TO_FILE_PATH = 'FILE_UPLOAD_UPLOAD_TO_FILE_PATH';
        $this->FILE_DATA = 'FILE_UPLOAD_FILE_DATA';
        return $this;
    }

    public function jinit_FileUploadData_0() {
        $this->jinit_Object_0();
        $this->initFields_FileUploadData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\communication\http\file\upload\FileUploadData::jclinit();

