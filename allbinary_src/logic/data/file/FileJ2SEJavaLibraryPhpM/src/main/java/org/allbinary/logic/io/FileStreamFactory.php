<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class FileStreamFactory extends \java\lang\Object_ {
    public static $jci_FileStreamFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_FileStreamFactory) {
            return;
        }
        self::$jci_FileStreamFactory = true;
        self::$SINGLETON = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_FileStreamFactory() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$SINGLETON, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$SINGLETON = (new \org\allbinary\logic\io\FileStreamFactory())->jinit_FileStreamFactory_0();
        }
        return self::$SINGLETON;
    }
    public function jinit_FileStreamFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_FileStreamFactory();
        return $this;
    }
    public function getFileInputStreamInstance_2($path, $fileName) {
        $FILEABPATH = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($path, $fileName);
        $file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($FILEABPATH);
        return \org\allbinary\logic\io\AbFileInputStream::createFromAbFile_1($file);
    }
    public function getFileOutputStreamInstance_2($path, $fileName) {
        $FILEABPATH = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($path, $fileName);
        $file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($FILEABPATH);
        if ($file->exists_0()) {
            $file->delete_0();
            $file->createNewFile_0();
        }
        return \org\allbinary\logic\io\AbFileOutputStream::createFromAbFile_1($file);
    }
    public function delete_2($path, $fileName) {
        $FILEABPATH = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($path, $fileName);
        $file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($FILEABPATH);
        $file->delete_0();
    }
}

\org\allbinary\logic\io\FileStreamFactory::jclinit();

