<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class AbFileSystem extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_AbFileSystem = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbFileSystem) {
            return;
        }
        self::$jci_AbFileSystem = true;
        self::$instance = (new \org\allbinary\logic\io\file\AbFileSystem())->jinit_AbFileSystem_0();
    }

    public function initFields_AbFileSystem() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_AbFileSystem_0() {
        $this->jinit_Object_0();
        $this->initFields_AbFileSystem();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isDirectoryOrFile_1($path) {
        return false;
    }
    public function isDirectory_1($path) {
        return false;
    }
    public function getFilesAsStringArrayForPath_1($currentDirPath) {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0();
    }
    public function readAsString_1($fileName) {
        $bytes = \JR::newArray(1000000, 0);
        return $this->readAsString_2($fileName, $bytes);
    }
    public function readAsString_2($fileName, $bytes) {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function close_1($closeable) {
        try {
            if (($closeable !== null)) {
                $inputStream = ($closeable);
                $inputStream->close_0();
            }
            return true;
        } catch (\Throwable $jxN69535) {
            $jcN69535 = \JR::caught($jxN69535);
            if (($jcN69535 instanceof \java\lang\Exception)) {
                $e = $jcN69535;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CLOSE, $e);
            return false;
            } else {
                throw $jxN69535;
            }
        }
    }
}

\org\allbinary\logic\io\file\AbFileSystem::jclinit();

