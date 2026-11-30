<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class FileUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $directory = null;
    public $logConfigTypeFactory = null;
    public $commonStrings = null;
    public $streamUtil = null;
    public $WRITE_LABEL = null;
    public $DATA_LABEL = null;
    public $WRITE_METHOD = null;
    public static $jci_FileUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FileUtil) {
            return;
        }
        self::$jci_FileUtil = true;
        self::$instance = (new \org\allbinary\logic\io\file\FileUtil())->jinit_FileUtil_0();
    }

    public function initFields_FileUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->directory = \org\allbinary\logic\io\file\directory\Directory::getInstance_0();
        $this->logConfigTypeFactory = \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->streamUtil = \org\allbinary\logic\io\StreamUtil::getInstance_0();
        $this->WRITE_LABEL = 'Write file: ';
        $this->DATA_LABEL = ' data: ';
        $this->WRITE_METHOD = 'write';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_FileUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_FileUtil();
        return $this;
    }
    public function write_2_InputStream_AbFile($inputStream, $file) {
        $dataOutputStream = \org\allbinary\logic\io\DataOutputStreamFactory::getInstance_0()->getInstanceForAbFile_1($file);
        $this->write_2($inputStream, $dataOutputStream);
    }
    public function write_2_InputStream_AbDataOutputStream($inputStream, $dataOutputStream) {
        try {
            $dataOutputStream = \org\allbinary\logic\io\StreamUtil::getInstance_0()->get_3($inputStream, $dataOutputStream, \JR::newArray(16384, 0));
            $dataOutputStream->flush_0();
        } finally {
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($dataOutputStream);
        }
    }
    public function write_3($inputStream, $dataOutputStream, $buffer) {
        try {
            $dataOutputStream = \org\allbinary\logic\io\StreamUtil::getInstance_0()->get_3($inputStream, $dataOutputStream, $buffer);
            $dataOutputStream->flush_0();
        } finally {
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($dataOutputStream);
        }
    }
    public function copy_2_AbFileInputStream_AbDataOutputStream($dataInputStream, $dataOutputStream) {
        try {
            $dataOutputStream = \org\allbinary\logic\io\StreamUtil::getInstance_0()->get_3($dataInputStream, $dataOutputStream, \JR::newArray(16384, 0));
            $dataOutputStream->flush_0();
        } finally {
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($dataOutputStream);
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($dataInputStream);
        }
    }
    public function fixPath_4($file, $path, $realPath, $cloud) {
        $beginIndex = \JR::i32(\JS::indexOf_1($file->getPath_0(), $cloud) + \JS::length_0($cloud));
        $endIndex = \JS::indexOf_1($file->getPath_0(), $file->getName_0());
        $fixedPathString = (\JR::s($realPath->toFileSystemString_0()) . \JR::s(\JS::substring_2($file->getPath_0(), $beginIndex, $endIndex)));
        $fixedPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($fixedPathString, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->directory->create_1($fixedPath);
        $string = $fixedPath->toFileSystemString_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
            $this->logUtil->putF_3($string, $this, 'fixPath');
        }
        $outPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($string, $file->getName_0());
        return $outPath;
    }
    public function copyToCloud_4_AbFile_AbPath_AbPath_String($file, $path, $realPath, $cloud) {
        $this->copyToCloud_6($file, $path, $realPath, $cloud, false, false);
    }
    public function copyToCloud_6($file, $path, $realPath, $cloud, $overwriteNewer, $overwriteAll) {
        try {
            $outPath = $this->fixPath_4($file, $path, $realPath, $cloud);
            $outFile = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($outPath);
            if ((!$this->copyPrepare_4($file, $outFile, $overwriteNewer, $overwriteAll))) {
                return;
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1('Out File: ');
                    $stringBuffer->append_1($outFile->getPath_0());
                    $stringBuffer->append_1(' In File: ');
                    $stringBuffer->append_1($file->getPath_0());
                    $stringBuffer->append_1(' to cloud.');
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), 'copyToCloud');
                }
            }
            $dataOutputStream = \org\allbinary\logic\io\DataOutputStreamFactory::getInstance_0()->getInstanceForAbFile_1($outFile);
            $fileInputStream = (new \org\allbinary\logic\io\AbFileLocalInputStream())->jinit_AbFileLocalInputStream_1($file);
            $this->copy_2($fileInputStream, $dataOutputStream);
        } catch (\Throwable $jxN74925) {
            $jcN74925 = \JR::caught($jxN74925);
            if (($jcN74925 instanceof \java\lang\Exception)) {
                $e = $jcN74925;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILEERROR)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Error Copying File File: ');
                $stringBuffer->append_1($file->toString_0());
                $stringBuffer->append_1(' to cloud.');
                $this->logUtil->put_4($stringBuffer->toString_0(), $this->getInstance_0(), 'copyToCloud', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN74925;
            }
        }
    }
    public function copyToCloud_2($file, $outFile) {
        $this->copyToCloud_4($file, $outFile, false, false);
    }
    public function copyToCloud_4_AbFile_AbFile_boolean_boolean($file, $outFile, $overwriteNewer, $overwriteAll) {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((!$this->copyPrepare_4($file, $outFile, $overwriteNewer, $overwriteAll))) {
                return;
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                    $stringBuffer->delete_2(0, $stringBuffer->length_0());
                    $stringBuffer->append_1('Out File: ');
                    $stringBuffer->append_1($outFile->getPath_0());
                    $stringBuffer->append_1(' In File: ');
                    $stringBuffer->append_1($file->getPath_0());
                    $stringBuffer->append_1(' to cloud.');
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), 'copyToCloud');
                }
            }
            $dataOutputStream = \org\allbinary\logic\io\DataOutputStreamFactory::getInstance_0()->getInstanceForAbFile_1($outFile);
            $fileInputStream = (new \org\allbinary\logic\io\AbFileLocalInputStream())->jinit_AbFileLocalInputStream_1($file);
            $this->copy_2($fileInputStream, $dataOutputStream);
        } catch (\Throwable $jxN76142) {
            $jcN76142 = \JR::caught($jxN76142);
            if (($jcN76142 instanceof \java\lang\Exception)) {
                $e = $jcN76142;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILEERROR)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Error Copying File File: ');
                $stringBuffer->append_1($file->toString_0());
                $stringBuffer->append_1(' to cloud.');
                $this->logUtil->put_4($stringBuffer->toString_0(), $this->getInstance_0(), 'copyToCloud', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN76142;
            }
        }
    }
    public function copyPrepare_4($fromFile, $toFile, $overwriteNewer, $overwriteAll) {
        if ($toFile->exists_0()) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ($overwriteAll) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                    $stringBuffer->delete_2(0, $stringBuffer->length_0());
                    $stringBuffer->append_1('Overwriting File: ');
                    $stringBuffer->append_1($toFile->getPath_0());
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), 'copyFile');
                }
                $toFile->delete_0();
                $toFile->createNewFile_0();
            } else if ((($toFile->lastModified_0() < $fromFile->lastModified_0()) && $overwriteNewer)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                    $stringBuffer->delete_2(0, $stringBuffer->length_0());
                    $stringBuffer->append_1('Newer by: ');
                    $stringBuffer->appendlong_1(\JR::lsub($fromFile->lastModified_0(), $toFile->lastModified_0()));
                    $stringBuffer->append_1('ms ');
                    $stringBuffer->append_1('Copying File: ');
                    $stringBuffer->append_1($toFile->getPath_0());
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), 'copyFile');
                }
                $toFile->delete_0();
                $toFile->createNewFile_0();
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                    $stringBuffer->delete_2(0, $stringBuffer->length_0());
                    $stringBuffer->append_1('File Already Exists');
                    if ($overwriteNewer) {
                        $stringBuffer->append_1(' And Is Not Older');
                    } else {
                        $stringBuffer->append_1(' And Not A In Overwrite Mode');
                    }
                    $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->COLON_SEP);
                    $stringBuffer->append_1($toFile->getPath_0());
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), 'copyFile');
                }
                return false;
            }
        } else {
            $toFile->createNewFile_0();
        }
        return true;
    }
    public function copyFile_2($fromFile, $toFile) {
        $this->copyFile_4($fromFile, $toFile, false, false);
    }
    public function copyFile_4($fromFile, $toFile, $overwriteNewer, $overwriteAll) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Copying ');
                $stringBuffer->appendlong_1($fromFile->length_0());
                $stringBuffer->append_1(' bytes from File: ');
                $stringBuffer->append_1($fromFile->getPath_0());
                $stringBuffer->append_1(' to: ');
                $stringBuffer->append_1($toFile->getPath_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), 'copyFile');
            }
            if ((!$this->copyPrepare_4($fromFile, $toFile, $overwriteNewer, $overwriteAll))) {
                return;
            }
            $dataOutputStream = \org\allbinary\logic\io\DataOutputStreamFactory::getInstance_0()->getInstanceForAbFile_1($toFile);
            $fileInputStream = \org\allbinary\logic\io\AbFileInputStream::createFromAbFile_1($fromFile);
            $this->copy_2($fileInputStream, $dataOutputStream);
        } catch (\Throwable $jxN78531) {
            $jcN78531 = \JR::caught($jxN78531);
            if (($jcN78531 instanceof \java\lang\Exception)) {
                $e = $jcN78531;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILEERROR)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Error Copying File fromFile: ');
                $stringBuffer->append_1($fromFile->toString_0());
                $stringBuffer->append_1(' to: ');
                $stringBuffer->append_1($toFile->toString_0());
                $this->logUtil->put_4($stringBuffer->toString_0(), $this->getInstance_0(), 'copyFile', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN78531;
            }
        }
    }
    public static function getNewDirectory_1($fromFile) {
        $newDirectory = $fromFile->getPath_0();
        $separatorChar = \org\allbinary\logic\io\file\FilePathData::getInstance_0()->PATH_START;
        if (\org\allbinary\logic\io\AbIOSystem::getInstance_0()->isType_1('com.vobject.appengine.java.io')) {
            $separatorChar = \org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR;
        }
        $lastIndex = \JS::lastIndexOf_1($newDirectory, $separatorChar);
        if (($lastIndex >= \JS::length_0($newDirectory))) {
            $newDirectory = \JS::substring_2($newDirectory, 0, \JR::i32(\JS::length_0($newDirectory) - 1));
            $lastIndex = \JS::lastIndexOf_1($newDirectory, $separatorChar);
        }
        return \JS::substring_2($newDirectory, $lastIndex, \JS::length_0($newDirectory));
    }
    public function copyDirectoryPortion_6($fromDirectoryAbPath, $toDirectoryAbPath, $overwriteNewer, $overwriteAll, $current, $total) {
        $file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($fromDirectoryAbPath);
        if ((!$file->isDirectory_0())) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Not a directory: ' . \JR::s($file->getPath_0()))));
        }
        $fileList = $this->directory->search_2($file, true);
        $size = $fileList->size_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Searched: ');
        $stringBuffer->append_1($file->getPath_0());
        $stringBuffer->append_1(' Total: ');
        $stringBuffer->appendint_1($size);
        $portion = \JR::i32(\JR::idiv($size, $total) + 1);
        $start = \JR::i32($portion * $current);
        $end = \JR::i32($start + $portion);
        if (($end > $size)) {
            $end = $size;
        }
        $stringBuffer->append_1(' Section: ');
        $stringBuffer->appendint_1($start);
        $stringBuffer->append_1(' - ');
        $stringBuffer->appendint_1($end);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), 'copySomeFilesToDirectory()');
        }
        $nextFile = null;
        $index = $start;
        for (; ($index < $end); $index = \JR::i32($index + 1)) {
            $nextFile = $fileList->get_1($index);
            if ($nextFile->isDirectory_0()) {
            } else {
                $path = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($nextFile->getPath_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING)->getPath_0();
                $beginIndex = \JS::length_0($fromDirectoryAbPath->getPath_0());
                if ((\JS::indexOf_1($path, \org\allbinary\globals\URLGLOBALS::getWebappPath_0()) < 0)) {
                    $beginIndex = \JR::i32($beginIndex - \JS::length_0((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2(\org\allbinary\globals\URLGLOBALS::getWebappPath_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING)->getPath_0()));
                }
                $newPath = (\JR::s($toDirectoryAbPath->toFileSystemString_0()) . \JR::s(\JS::substring_1($path, $beginIndex)));
                $toFile = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($newPath, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING));
                $this->copyFile_4($nextFile, $toFile, $overwriteNewer, $overwriteAll);
            }
        }
    }
    public function copyDirectory_2($fromFile, $to) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Copying Directory from: ');
                $stringBuffer->append_1($fromFile->getPath_0());
                $stringBuffer->append_1(' to: ');
                $stringBuffer->append_1($to->getPath_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), 'copyDirectory');
            }
            $newDirectory = \org\allbinary\logic\io\file\FileUtil::getNewDirectory_1($fromFile);
            $newDirectoryAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2(((\JR::s($to->getPath_0()) . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR)) . \JR::s($newDirectory)), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            if ((!$this->directory->create_1($newDirectoryAbPath))) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Failed to create directory: ' . \JR::str($newDirectoryAbPath))));
            }
            $fileArray = \org\allbinary\logic\io\file\FileWrapperUtil::wrapFiles_1($fromFile->listFiles_0());
            $size = \count($fileArray);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Copying ');
                $stringBuffer->appendint_1($size);
                $stringBuffer->append_1(' files from: ');
                $stringBuffer->append_1($fromFile->getPath_0());
                $stringBuffer->append_1(' to: ');
                $stringBuffer->append_1($to->getPath_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), 'copyDirectory');
            }
            $file = null;
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $file = $fileArray[$index];
                if ($file->isFile_0()) {
                    $this->copyFile_2($file, \org\allbinary\logic\io\file\AbFile::createAbFilePathAndName_2($newDirectoryAbPath->toString_0(), $file->getName_0()));
                } else if ($file->isDirectory_0()) {
                    $this->copyDirectory_2($file, \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($newDirectoryAbPath));
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('File Copy Error'));
                }
            }
        } catch (\Throwable $jxN81768) {
            $jcN81768 = \JR::caught($jxN81768);
            if (($jcN81768 instanceof \java\lang\Exception)) {
                $e = $jcN81768;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILEERROR)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Error Copying Directory fromFile: ');
                $stringBuffer->append_1($fromFile->toString_0());
                $stringBuffer->append_1(' to: ');
                $stringBuffer->append_1($to->toString_0());
                $this->logUtil->put_4($stringBuffer->toString_0(), $this->getInstance_0(), 'copyDirectory', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN81768;
            }
        }
    }
    public function copy_2_AbPath_AbPath($fromAbPath, $to) {
        $COPY = 'copy';
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Copying AbPaths from: ');
                $stringBuffer->append_1($fromAbPath->toString_0());
                $stringBuffer->append_1(' to: ');
                $stringBuffer->append_1($to->toString_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), $COPY);
            }
            if (($fromAbPath === null)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Cannot Copy From A Null Location'));
            }
            if (($to === null)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Cannot Copy To A Null Location'));
            }
            $fromLocationFile = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($fromAbPath);
            $toLocationFile = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($to);
            if ($fromLocationFile->isFile_0()) {
                if ($toLocationFile->isDirectory_0()) {
                    $file = \org\allbinary\logic\io\file\AbFile::createAbFileWithChild_2($toLocationFile, $fromLocationFile->getName_0());
                    $this->copyFile_2($fromLocationFile, $file);
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                        $stringBuffer->append_1('Copied file=');
                        $stringBuffer->append_1($fromLocationFile->getName_0());
                        $stringBuffer->append_1(' from: ');
                        $stringBuffer->append_1($fromLocationFile->getPath_0());
                        $stringBuffer->append_1(' to: ');
                        $stringBuffer->append_1($toLocationFile->getPath_0());
                        $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), $COPY);
                    }
                } else {
                    $this->copyFile_2($fromLocationFile, $toLocationFile);
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                        $stringBuffer->append_1('Copied file with new name ');
                        $stringBuffer->append_1(' from: ');
                        $stringBuffer->append_1($fromLocationFile->getPath_0());
                        $stringBuffer->append_1(' to: ');
                        $stringBuffer->append_1($toLocationFile->getPath_0());
                        $this->logUtil->putF_3($stringBuffer->toString_0(), $this->getInstance_0(), $COPY);
                    }
                }
            } else if (($fromLocationFile->isDirectory_0() && $toLocationFile->isDirectory_0())) {
                if ((\JS::charAt_1($fromAbPath->toFileSystemString_0(), \JR::i32(\JS::length_0($fromAbPath->toFileSystemString_0()) - 1)) == \java\io\File::$separatorChar)) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                        $this->logUtil->putF_3('Copying subdirectories', $this->getInstance_0(), $COPY);
                    }
                    $fileArray = \org\allbinary\logic\io\file\FileWrapperUtil::wrapFiles_1($fromLocationFile->listFiles_0());
                    $index = 0;
                    for (; ($index < \count($fileArray)); $index = \JR::i32($index + 1)) {
                        $file = $fileArray[$index];
                        if ($file->isFile_0()) {
                            $aFile = \org\allbinary\logic\io\file\AbFile::createAbFileWithChild_2($toLocationFile, $file->getName_0());
                            $this->copyFile_2($file, $aFile);
                        } else if ($file->isDirectory_0()) {
                            $this->copyDirectory_2($file, $toLocationFile);
                        } else {
                            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('File Copy Error'));
                        }
                    }
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                        $this->logUtil->putF_3('Copied subdirectories', $this->getInstance_0(), $COPY);
                    }
                } else {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                        $this->logUtil->putF_3('Copyinhg directory', $this->getInstance_0(), $COPY);
                    }
                    $this->copyDirectory_2($fromLocationFile, $toLocationFile);
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILE)) {
                        $this->logUtil->putF_3('Copied directory', $this->getInstance_0(), $COPY);
                    }
                }
            }
            return true;
        } catch (\Throwable $jxN83639) {
            $jcN83639 = \JR::caught($jxN83639);
            if (($jcN83639 instanceof \java\lang\Exception)) {
                $e = $jcN83639;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, $this->logConfigTypeFactory->FILEERROR)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Error Copying fromAbPath: ');
                $stringBuffer->append_1($fromAbPath->toString_0());
                $stringBuffer->append_1(' to: ');
                $stringBuffer->append_1($to->toString_0());
                $this->logUtil->put_4($stringBuffer->toString_0(), $this->getInstance_0(), $COPY, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN83639;
            }
        }
    }
    public function shouldSkip_2($file, $skipFiles) {
        $size = \count($skipFiles);
        $skipFile = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $skipFile = $skipFiles[$index];
            if ((\JS::compareTo_1($file->getPath_0(), $skipFile) == 0)) {
                return true;
            }
        }
        return false;
    }
    public function write_2_String_String($filePath, $string) {
        $dataOutputStream = null;
        try {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->WRITE_LABEL)->append_1($filePath)->append_1($this->DATA_LABEL)->append_1($string)->toString_0(), $this, $this->WRITE_METHOD);
            $fileInputStreamFactory = \org\allbinary\logic\io\FileStreamFactory::getInstance_0();
            $fileOutputStream = $fileInputStreamFactory->getFileOutputStreamInstance_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, $filePath);
            $dataOutputStream = (new \org\allbinary\logic\io\AbDataOutputStream())->jinit_AbDataOutputStream_1($fileOutputStream);
            $dataOutputStream->write_3(\JS::getBytes_0($string), 0, \JS::length_0($string));
            $dataOutputStream->flush_0();
        } finally {
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($dataOutputStream);
        }
    }
    public function loadFileAsList_3($file, $max, $byteArray1) {
        return \org\allbinary\logic\io\file\FileUtil2::getInstance_0()->loadFileAsList_3($file, $max, $byteArray1);
    }
    public function write_2($a1, $a2) {
        if (\JR::isStr($a1) && \JR::isStr($a2)) {
            return $this->write_2_String_String($a1, $a2);
        }
        if (\JR::isA($a1, 'InputStream') && \JR::isA($a2, 'AbFile')) {
            return $this->write_2_InputStream_AbFile($a1, $a2);
        }
        if (\JR::isA($a1, 'InputStream') && \JR::isA($a2, 'AbDataOutputStream')) {
            return $this->write_2_InputStream_AbDataOutputStream($a1, $a2);
        }
        return $this->write_2_String_String($a1, $a2);
    }
    public function copy_2($a1, $a2) {
        if (\JR::isA($a1, 'AbFileInputStream') && \JR::isA($a2, 'AbDataOutputStream')) {
            return $this->copy_2_AbFileInputStream_AbDataOutputStream($a1, $a2);
        }
        if (\JR::isA($a1, 'AbPath') && \JR::isA($a2, 'AbPath')) {
            return $this->copy_2_AbPath_AbPath($a1, $a2);
        }
        return $this->copy_2_AbFileInputStream_AbDataOutputStream($a1, $a2);
    }
    public function copyToCloud_4($a1, $a2, $a3, $a4) {
        if (\JR::isA($a1, 'AbFile') && \JR::isA($a2, 'AbFile') && \JR::isBool($a3) && \JR::isBool($a4)) {
            return $this->copyToCloud_4_AbFile_AbFile_boolean_boolean($a1, $a2, $a3, $a4);
        }
        if (\JR::isA($a1, 'AbFile') && \JR::isA($a2, 'AbPath') && \JR::isA($a3, 'AbPath') && \JR::isStr($a4)) {
            return $this->copyToCloud_4_AbFile_AbPath_AbPath_String($a1, $a2, $a3, $a4);
        }
        return $this->copyToCloud_4_AbFile_AbFile_boolean_boolean($a1, $a2, $a3, $a4);
    }
}

\org\allbinary\logic\io\file\FileUtil::jclinit();

