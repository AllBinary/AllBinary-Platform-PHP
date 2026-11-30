<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class FilePathData extends \java\lang\Object_ {
    public $SEPARATORCHAR = 0;
    public $PATH_START = null;
    public static $jci_FilePathData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FilePathData) {
            return;
        }
        self::$jci_FilePathData = true;
        self::$instance = (new \org\allbinary\logic\io\file\FilePathData())->jinit_FilePathData_0();
    }

    public function initFields_FilePathData() {
        $this->SEPARATORCHAR = 92;
        $this->PATH_START = "\\\\";
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_FilePathData_0() {
        $this->jinit_Object_0();
        $this->initFields_FilePathData();
        return $this;
    }
}

\org\allbinary\logic\io\file\FilePathData::jclinit();

