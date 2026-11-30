<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java;

class FileExtensionData extends \java\lang\Object_ {
    public $DOT_JAVA_SOURCE = null;
    public $JAVA_SOURCE = null;
    public static $jci_FileExtensionData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FileExtensionData) {
            return;
        }
        self::$jci_FileExtensionData = true;
        self::$instance = (new \org\allbinary\logic\java\FileExtensionData())->jinit_FileExtensionData_0();
    }

    public function initFields_FileExtensionData() {
        $this->DOT_JAVA_SOURCE = '.java';
        $this->JAVA_SOURCE = 'java';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_FileExtensionData_0() {
        $this->jinit_Object_0();
        $this->initFields_FileExtensionData();
        return $this;
    }
}

\org\allbinary\logic\java\FileExtensionData::jclinit();

