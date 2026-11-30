<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class AbFile extends \java\lang\Object_ implements \org\allbinary\logic\io\file\AbFileInterface {
    public $file = null;
    public static $jci_AbFile = false;
    public static $NULL_FILE = null;

    public static function jclinit() {
        if (self::$jci_AbFile) {
            return;
        }
        self::$jci_AbFile = true;
        self::$NULL_FILE = \org\allbinary\logic\io\file\AbFile::createAbFileFromRawPath_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }

    public function initFields_AbFile() {
        return $this;
    }
    public static function createAbFileWithChild_2($file, $childPathName) {
        return (new \org\allbinary\logic\io\file\AbFile())->jinit_AbFile_1((new \java\io\File())->jinit_File_2($file->getFile_0(), $childPathName));
    }
    public static function createAbFile_1($filePath) {
        return (new \org\allbinary\logic\io\file\AbFile())->jinit_AbFile_1((new \java\io\File())->jinit_File_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($filePath, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING)->toFileSystemString_0()));
    }
    public static function createAbFilePathAndName_2($filePath, $fileName) {
        return (new \org\allbinary\logic\io\file\AbFile())->jinit_AbFile_1((new \java\io\File())->jinit_File_2((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($filePath, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING)->toFileSystemString_0(), $fileName));
    }
    public static function createAbFileFromAbPath_1($abPath) {
        return (new \org\allbinary\logic\io\file\AbFile())->jinit_AbFile_1((new \java\io\File())->jinit_File_1($abPath->toFileSystemString_0()));
    }
    public static function createAbFileFromRawPath_1($filePath) {
        return (new \org\allbinary\logic\io\file\AbFile())->jinit_AbFile_1((new \java\io\File())->jinit_File_1($filePath));
    }
    public function jinit_AbFile_1($file) {
        $this->jinit_Object_0();
        $this->initFields_AbFile();
        $this->file = $file;
        return $this;
    }
    public function getFile_0() {
        return $this->file;
    }
    public function getName_0() {
        return $this->file->getName_0();
    }
    public function getParent_0() {
        return $this->file->getParent_0();
    }
    public function getParentFile_0() {
        return $this->file->getParentFile_0();
    }
    public function getPath_0() {
        return $this->file->getPath_0();
    }
    public function isAbsolute_0() {
        return $this->file->isAbsolute_0();
    }
    public function getAbsolutePath_0() {
        return $this->file->getAbsolutePath_0();
    }
    public function getAbsoluteFile_0() {
        return $this->file->getAbsoluteFile_0();
    }
    public function getCanonicalPath_0() {
        return $this->file->getCanonicalPath_0();
    }
    public function getCanonicalFile_0() {
        return $this->file->getCanonicalFile_0();
    }
    public function toURI_0() {
        return $this->file->toURI_0();
    }
    public function canRead_0() {
        return $this->file->canRead_0();
    }
    public function canWrite_0() {
        return $this->file->canWrite_0();
    }
    public function exists_0() {
        return $this->file->exists_0();
    }
    public function isDirectory_0() {
        return $this->file->isDirectory_0();
    }
    public function isFile_0() {
        return $this->file->isFile_0();
    }
    public function isHidden_0() {
        return $this->file->isHidden_0();
    }
    public function lastModified_0() {
        return $this->file->lastModified_0();
    }
    public function length_0() {
        return $this->file->length_0();
    }
    public function createNewFile_0() {
        return $this->file->createNewFile_0();
    }
    public function delete_0() {
        return $this->file->delete_0();
    }
    public function deleteOnExit_0() {
        $this->file->deleteOnExit_0();
    }
    public function list_0() {
        return $this->file->list_0();
    }
    public function listWithFilter_1($filter) {
        return $this->file->list_1($filter);
    }
    public function listFiles_0() {
        return $this->file->listFiles_0();
    }
    public function listFilesFileNameFilter_1($filter) {
        return $this->file->listFiles_1($filter);
    }
    public function listFilesFileFilter_1($filter) {
        return $this->file->listFiles_1($filter);
    }
    public function mkdir_0() {
        return $this->file->mkdir_0();
    }
    public function mkdirs_0() {
        return $this->file->mkdirs_0();
    }
    public function renameTo_1($dest) {
        return $this->file->renameTo_1($dest->getFile_0());
    }
    public function setLastModified_1($time) {
        return $this->file->setLastModified_1($time);
    }
    public function setReadOnly_0() {
        return $this->file->setReadOnly_0();
    }
    public function setWritable_2($writable, $ownerOnly) {
        return $this->file->setExecutable_2($writable, $ownerOnly);
    }
    public function setWritable_1($writable) {
        return $this->file->setWritable_1($writable);
    }
    public function setReadable_2($readable, $ownerOnly) {
        return $this->file->setReadable_2($readable, $ownerOnly);
    }
    public function setReadable_1($readable) {
        return $this->file->setReadable_1($readable);
    }
    public function setExecutable_2($executable, $ownerOnly) {
        return $this->file->setExecutable_2($executable, $ownerOnly);
    }
    public function setExecutable_1($executable) {
        return $this->file->setExecutable_1($executable);
    }
    public function canExecute_0() {
        return $this->file->canExecute_0();
    }
    public function getTotalSpace_0() {
        return $this->file->getTotalSpace_0();
    }
    public function getFreeSpace_0() {
        return $this->file->getFreeSpace_0();
    }
    public function getUsableSpace_0() {
        return $this->file->getUsableSpace_0();
    }
    public function compareTo_1($pathname) {
        return $this->file->compareTo_1($pathname);
    }
    public function equals_1($obj) {
        return \org\allbinary\TsUtil::getInstance_0()->equalsNotstring_2($this->file, $obj);
    }
    public function hashCode_0() {
        return $this->file->hashCode_0();
    }
    public function toString_0() {
        return $this->file->toString_0();
    }
}

\org\allbinary\logic\io\file\AbFile::jclinit();

