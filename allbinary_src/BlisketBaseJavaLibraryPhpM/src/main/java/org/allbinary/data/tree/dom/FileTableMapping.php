<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class FileTableMapping extends \java\lang\Object_ implements \org\allbinary\data\tables\TableMappingInterface {
    public $file = null;
    public static $jci_FileTableMapping = false;

    public static function jclinit() {
        if (self::$jci_FileTableMapping) {
            return;
        }
        self::$jci_FileTableMapping = true;
    }

    public function initFields_FileTableMapping() {
        return $this;
    }
    public function jinit_FileTableMapping_1($file) {
        $this->jinit_Object_0();
        $this->initFields_FileTableMapping();
        $this->file = $file;
        return $this;
    }
    public function getKey_0() {
        return $this->file->getPath_0();
    }
    public function toVector_0() {
        $filePropertyVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $filePropertyVector->add_1($this->file->getAbsolutePath_0());
        $filePropertyVector->add_1($this->file->getCanonicalPath_0());
        $filePropertyVector->add_1($this->file->getName_0());
        $filePropertyVector->add_1($this->file->getParent_0());
        $filePropertyVector->add_1($this->file->getPath_0());
        return $filePropertyVector;
    }
    public function toHashMap_0() {
        $filePropertyHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $pathData = \org\allbinary\logic\io\path\AbPathData::getInstance_0();
        $pathUtil = \org\allbinary\logic\io\path\PathUtil::getInstance_0();
        $rootFileName = $pathData->getNameFromPath_1($pathUtil->getWithoutExtension_1($this->file->getPath_0()));
        $fileData = \org\allbinary\logic\io\file\FileData::getInstance_0();
        $filePropertyHashMap->put_2($fileData->ROOT_NAME, $rootFileName);
        $filePropertyHashMap->put_2($fileData->ISFILE, \JS::toString_0(\java\lang\Boolean::valueOf_1($this->file->isFile_0())));
        $filePropertyHashMap->put_2($fileData->ISDIRECTORY, \JS::toString_0(\java\lang\Boolean::valueOf_1($this->file->isDirectory_0())));
        $filePropertyHashMap->put_2($fileData->ISHIDDEN, \JS::toString_0(\java\lang\Boolean::valueOf_1($this->file->isHidden_0())));
        $filePropertyHashMap->put_2($fileData->ISABSOLUTE, \JS::toString_0(\java\lang\Boolean::valueOf_1($this->file->isAbsolute_0())));
        $filePropertyHashMap->put_2($fileData->ABSOLUTE_PATH, $this->file->getAbsolutePath_0());
        $filePropertyHashMap->put_2($fileData->CANONICAL_PATH, $this->file->getCanonicalPath_0());
        $filePropertyHashMap->put_2($fileData->NAME, $this->file->getName_0());
        $filePropertyHashMap->put_2($fileData->PARENT, $this->file->getParent_0());
        $filePropertyHashMap->put_2($fileData->PATH, $this->file->getPath_0());
        return $filePropertyHashMap;
    }
}

\org\allbinary\data\tree\dom\FileTableMapping::jclinit();

