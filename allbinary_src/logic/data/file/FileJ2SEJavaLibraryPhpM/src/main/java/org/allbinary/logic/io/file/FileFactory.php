<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class FileFactory extends \java\lang\Object_ {
    public static $jci_FileFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FileFactory) {
            return;
        }
        self::$jci_FileFactory = true;
        self::$instance = (new \org\allbinary\logic\io\file\FileFactory())->jinit_FileFactory_0();
    }

    public function initFields_FileFactory() {
        return $this;
    }

    public function jinit_FileFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_FileFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInstance_1($filePath) {
        return \org\allbinary\logic\io\file\AbFile::createAbFileFromRawPath_1($filePath);
    }
    public function getInstance_2($file, $childFilePath) {
        return \org\allbinary\logic\io\file\AbFile::createAbFileWithChild_2($file, $childFilePath);
    }
    public function isFile_1($path) {
        $file = \org\allbinary\logic\io\file\AbFile::createAbFile_1($path);
        if ($file->exists_0()) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\logic\io\file\FileFactory::jclinit();

