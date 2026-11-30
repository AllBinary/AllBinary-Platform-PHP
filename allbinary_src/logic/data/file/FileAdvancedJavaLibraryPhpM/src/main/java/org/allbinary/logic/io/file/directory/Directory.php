<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\directory;

class Directory extends \java\lang\Object_ {
    public static $jci_Directory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_Directory) {
            return;
        }
        self::$jci_Directory = true;
        self::$instance = (new \org\allbinary\logic\io\file\directory\Directory())->jinit_Directory_0();
    }

    public function initFields_Directory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_Directory_0() {
        $this->jinit_Object_0();
        $this->initFields_Directory();
        return $this;
    }
    public function create_1_AbPath($directoryAbPath) {
        return $this->create_1($directoryAbPath->toFileSystemString_0());
    }
    public function remove_1_AbPath($existingDirectoryAbPath) {
        $this->remove_1($existingDirectoryAbPath->toFileSystemString_0());
    }
    public function create_1_String($directory) {
        try {
            $directoryFile = \org\allbinary\logic\io\file\FileFactory::getInstance_0()->getInstance_1($directory);
            if ((!$directoryFile->isDirectory_0())) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Creating Directories: ' . \JR::s($directory)), $this, 'create');
                if ((!$directoryFile->mkdirs_0())) {
                    return false;
                }
            }
            return true;
        } catch (\Throwable $jxN68653) {
            $jcN68653 = \JR::caught($jxN68653);
            if (($jcN68653 instanceof \java\lang\Exception)) {
                $e = $jcN68653;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4(('Error Creating Directories: ' . \JR::s($directory)), $this, 'create', $e);
            return false;
            } else {
                throw $jxN68653;
            }
        }
    }
    public function remove_1_String($existingDirectory) {
        $existingDirectoryFile = \org\allbinary\logic\io\file\FileFactory::getInstance_0()->getInstance_1($existingDirectory);
        if ($existingDirectoryFile->isDirectory_0()) {
            if ((\count($existingDirectoryFile->list_0()) > 0)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((('Did not remove category: ' . \JR::s($existingDirectory)) . ' because files exist')));
            } else if ($existingDirectoryFile->delete_0()) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Successfully Removed: ' . \JR::s($existingDirectory)), 'Directory', 'remove');
            }
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Category Directory Is Missing:' . \JR::s($existingDirectory))));
        }
    }
    public function search_2_FileFilter_AbFile($fileFilter, $file) {
        return $this->search_3($fileFilter, $file, false);
    }
    public function search_3_FileFilter_AbFile_boolean($fileFilter, $file, $isRecursiveSearch) {
        $fileList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $recursiveFileList = null;
        if ($file->isDirectory_0()) {
            $fileArray = $file->listFilesFileFilter_1($fileFilter);
            if (($fileArray === null)) {
                return $fileList;
            }
            $files = \org\allbinary\logic\io\file\FileWrapperUtil::wrapFiles_1($fileArray);
            if (($files === null)) {
                return $fileList;
            }
            $size = \count($files);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $fileList->add_1($files[$index]);
                if ($isRecursiveSearch) {
                    $recursiveFileList = $this->search_3($fileFilter, $files[$index], $isRecursiveSearch);
                    $fileList->addAllList_1($recursiveFileList);
                }
            }
        }
        return $fileList;
    }
    public function search_1($file) {
        return $this->search_2($file, false);
    }
    public function search_2_AbFile_boolean($file, $isRecursiveSearch) {
        $fileList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $recursiveFileList = null;
        if ($file->isDirectory_0()) {
            $fileArray = $file->listFiles_0();
            if (($fileArray === null)) {
                return $fileList;
            }
            $files = \org\allbinary\logic\io\file\FileWrapperUtil::wrapFiles_1($fileArray);
            if (($files === null)) {
                return $fileList;
            }
            $index = 0;
            for (; ($index < \count($files)); $index = \JR::i32($index + 1)) {
                $fileList->add_1($files[$index]);
                if ($isRecursiveSearch) {
                    $recursiveFileList = $this->search_2($files[$index], $isRecursiveSearch);
                    $fileList->addAllList_1($recursiveFileList);
                }
            }
        }
        return $fileList;
    }
    public function search_2_String_AbFile($searchValue, $file) {
        return $this->search_3($searchValue, $file, false);
    }
    public function search_3_String_AbFile_boolean($searchValue, $file, $isRecursiveSearch) {
        $fileList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $recursiveFileList = null;
        if ($file->isDirectory_0()) {
            $fileArray = $file->listFiles_0();
            if (($fileArray === null)) {
                return $fileList;
            }
            $files = \org\allbinary\logic\io\file\FileWrapperUtil::wrapFiles_1($fileArray);
            if (($files === null)) {
                return $fileList;
            }
            $index = 0;
            for (; ($index < \count($files)); $index = \JR::i32($index + 1)) {
                if ((\JS::indexOf_1($files[$index]->getPath_0(), $searchValue) >= 0)) {
                    $fileList->add_1($files[$index]);
                }
                if ($isRecursiveSearch) {
                    $recursiveFileList = $this->search_3($searchValue, $files[$index], $isRecursiveSearch);
                    $fileList->addAllList_1($recursiveFileList);
                }
            }
        }
        return $fileList;
    }
    public function search_2_int_AbFile($level, $file) {
        return $this->search_3($level, $file, false);
    }
    public function search_3_int_AbFile_boolean($level, $file, $isRecursiveSearch) {
        $fileList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $recursiveFileList = null;
        if ($file->isDirectory_0()) {
            $fileArray = $file->listFiles_0();
            if (($fileArray === null)) {
                return $fileList;
            }
            $files = \org\allbinary\logic\io\file\FileWrapperUtil::wrapFiles_1($fileArray);
            if (($files === null)) {
                return $fileList;
            }
            $index = 0;
            for (; ($index < \count($files)); $index = \JR::i32($index + 1)) {
                $fileList->add_1($files[$index]);
                if (($level <= 0)) {
                    return $fileList;
                }
                $recursiveFileList = $this->search_3(\JR::i32($level - 1), $files[$index], $isRecursiveSearch);
                $fileList->addAllList_1($recursiveFileList);
            }
        }
        return $fileList;
    }
    public function create_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->create_1_String($a1);
        }
        if (\JR::isA($a1, 'AbPath')) {
            return $this->create_1_AbPath($a1);
        }
        return $this->create_1_String($a1);
    }
    public function remove_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->remove_1_String($a1);
        }
        if (\JR::isA($a1, 'AbPath')) {
            return $this->remove_1_AbPath($a1);
        }
        return $this->remove_1_String($a1);
    }
    public function search_2($a1, $a2) {
        if (\JR::isInt($a1) && \JR::isA($a2, 'AbFile')) {
            return $this->search_2_int_AbFile($a1, $a2);
        }
        if (\JR::isStr($a1) && \JR::isA($a2, 'AbFile')) {
            return $this->search_2_String_AbFile($a1, $a2);
        }
        if (\JR::isA($a1, 'AbFile') && \JR::isBool($a2)) {
            return $this->search_2_AbFile_boolean($a1, $a2);
        }
        if (\JR::isA($a1, 'FileFilter') && \JR::isA($a2, 'AbFile')) {
            return $this->search_2_FileFilter_AbFile($a1, $a2);
        }
        return $this->search_2_int_AbFile($a1, $a2);
    }
    public function search_3($a1, $a2, $a3) {
        if (\JR::isInt($a1) && \JR::isA($a2, 'AbFile') && \JR::isBool($a3)) {
            return $this->search_3_int_AbFile_boolean($a1, $a2, $a3);
        }
        if (\JR::isStr($a1) && \JR::isA($a2, 'AbFile') && \JR::isBool($a3)) {
            return $this->search_3_String_AbFile_boolean($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'FileFilter') && \JR::isA($a2, 'AbFile') && \JR::isBool($a3)) {
            return $this->search_3_FileFilter_AbFile_boolean($a1, $a2, $a3);
        }
        return $this->search_3_int_AbFile_boolean($a1, $a2, $a3);
    }
}

\org\allbinary\logic\io\file\directory\Directory::jclinit();

