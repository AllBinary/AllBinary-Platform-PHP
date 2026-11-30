<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class FileData extends \java\lang\Object_ {
    public $NAME = null;
    public $ISFILE = null;
    public $ISDIRECTORY = null;
    public $ISHIDDEN = null;
    public $ISABSOLUTE = null;
    public $ROOT_NAME = null;
    public $PATH = null;
    public $ABSOLUTE_PATH = null;
    public $CANONICAL_PATH = null;
    public $PARENT = null;
    public $MINLEN = 0;
    public $MAXLEN = 0;
    public $MAXIMAGEFILESIZE = 0;
    public $MINIMAGEFILESIZE = 0;
    public $MAXDOWNLOADABLEFILESIZE = 0;
    public $MINDOWNLOADABLEFILESIZE = 0;
    public static $jci_FileData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FileData) {
            return;
        }
        self::$jci_FileData = true;
        self::$instance = (new \org\allbinary\logic\io\file\FileData())->jinit_FileData_0();
    }

    public function initFields_FileData() {
        $this->NAME = 'FILE_NAME';
        $this->ISFILE = 'FILE_ISFILE';
        $this->ISDIRECTORY = 'FILE_ISDIRECTORY';
        $this->ISHIDDEN = 'FILE_ISHIDDEN';
        $this->ISABSOLUTE = 'FILE_ISABSOLUTE';
        $this->ROOT_NAME = 'FILE_ROOT_NAME';
        $this->PATH = 'FILE_PATH';
        $this->ABSOLUTE_PATH = 'FILE_ABSOLUTE_PATH';
        $this->CANONICAL_PATH = 'FILE_CANONICAL_PATH';
        $this->PARENT = 'FILE_PARENT';
        $this->MINLEN = 1;
        $this->MAXLEN = 120;
        $this->MAXIMAGEFILESIZE = 1048576;
        $this->MINIMAGEFILESIZE = 32;
        $this->MAXDOWNLOADABLEFILESIZE = \JR::i32(1048576 * 20);
        $this->MINDOWNLOADABLEFILESIZE = 1;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_FileData_0() {
        $this->jinit_Object_0();
        $this->initFields_FileData();
        return $this;
    }
}

\org\allbinary\logic\io\file\FileData::jclinit();

