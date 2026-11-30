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
        $file = (new \java\io\File())->jinit_File_1($path);
        return ($file->isDirectory_0() || $file->isFile_0());
    }
    public function isDirectory_1($path) {
        return (new \java\io\File())->jinit_File_1($path)->isDirectory_0();
    }
    public function getFilesAsStringArrayForPath_1($currentDirPath) {
        $file = (new \java\io\File())->jinit_File_1($currentDirPath);
        if ($file->exists_0()) {
            return $file->list_0();
        } else {
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0();
        }
    }
    public function readAsString_1($fileName) {
        $bytes = \JR::newArray(1000000, 0);
        return $this->readAsString_2($fileName, $bytes);
    }
    public function readAsString_2($fileName, $bytes) {
        $closeable = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
        try {
            $idFile = (new \java\io\FileInputStream())->jinit_FileInputStream_1($fileName);
            $closeable = $idFile;
            $size = $idFile->read_1($bytes);
            if (($size > 0)) {
                return \JR::newString($bytes, 0, $size);
            }
        } catch (\Throwable $jxN70587) {
            $jcN70587 = \JR::caught($jxN70587);
            if (($jcN70587 instanceof \java\lang\Exception)) {
                $e = $jcN70587;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'readAsString', $e);
            } else {
                throw $jxN70587;
            }
        } finally {
            $this->close_1($closeable);
        }
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function close_1($closeable) {
        try {
            if (($closeable !== null)) {
                $inputStream = ($closeable);
                $inputStream->close_0();
            }
            return true;
        } catch (\Throwable $jxN71043) {
            $jcN71043 = \JR::caught($jxN71043);
            if (($jcN71043 instanceof \java\lang\Exception)) {
                $e = $jcN71043;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CLOSE, $e);
            return false;
            } else {
                throw $jxN71043;
            }
        }
    }
    public static function main_1($args) {
        $isDirectory = \org\allbinary\logic\io\file\AbFileSystem::getInstance_0()->isDirectory_1('c:');
        \java\lang\System::$out->println_1(('isDirectory: ' . \JR::bstr($isDirectory)));
    }
}

\org\allbinary\logic\io\file\AbFileSystem::jclinit();

