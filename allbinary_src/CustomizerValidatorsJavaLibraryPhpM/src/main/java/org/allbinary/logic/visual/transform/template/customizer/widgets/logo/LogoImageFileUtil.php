<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\widgets\logo;

class LogoImageFileUtil extends \java\lang\Object_ {
    public $directory = null;
    public $fileName = null;
    public $imageFileAbPath = null;
    public static $jci_LogoImageFileUtil = false;

    public static function jclinit() {
        if (self::$jci_LogoImageFileUtil) {
            return;
        }
        self::$jci_LogoImageFileUtil = true;
    }

    public function initFields_LogoImageFileUtil() {
        $this->directory = \org\allbinary\logic\io\file\directory\Directory::getInstance_0();
        return $this;
    }
    public function jinit_LogoImageFileUtil_2($imageAbPath, $imageFile) {
        $this->jinit_Object_0();
        $this->initFields_LogoImageFileUtil();
        $this->fileName = $imageFile;
        $this->imageFileAbPath = $imageAbPath;
        return $this;
    }
    public function saveFiles_1($fileItem) {
        if (($this->fileName === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Image File Name Was Null'));
        }
        if ((!$this->directory->create_1($this->imageFileAbPath))) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Unable to save file to non creatable directory'));
        }
        $originalImageFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1((\JR::s($this->imageFileAbPath->toString_0()) . \JR::s($this->fileName)));
        $originalImageFile->createNewFile_0();
        \org\allbinary\logic\io\file\FileUtil::getInstance_0()->write_2((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($fileItem->get_0()), $originalImageFile);
    }
}

\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoImageFileUtil::jclinit();

