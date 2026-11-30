<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class FileListFetcher extends \java\lang\Object_ {
    public $subDirectory = null;
    public static $jci_FileListFetcher = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FileListFetcher) {
            return;
        }
        self::$jci_FileListFetcher = true;
        self::$instance = (new \org\allbinary\logic\io\file\FileListFetcher())->jinit_FileListFetcher_0();
    }

    public function initFields_FileListFetcher() {
        $this->subDirectory = \org\allbinary\logic\io\file\directory\SubDirectory::getInstance_0();
        return $this;
    }

    public function jinit_FileListFetcher_0() {
        $this->jinit_Object_0();
        $this->initFields_FileListFetcher();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getFiles_1($path) {
        try {
            $files = $this->subDirectory->search_1(\org\allbinary\logic\io\file\AbFile::createAbFile_1($path));
            return $files;
        } catch (\Throwable $jxN68933) {
            $jcN68933 = \JR::caught($jxN68933);
            if (($jcN68933 instanceof \java\lang\Exception)) {
                $e = $jcN68933;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN68933;
            }
        }
        return null;
    }
    public function getFiles_2_String_StringA($path, $includeExtensions) {
        try {
            $includeExtensionBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $size = \count($includeExtensions);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $includeExtensionBasicArrayList->add_1($includeExtensions[$index]);
            }
            $visitorFileFilter = (new \org\allbinary\logic\io\file\filter\VisitorFileFilter())->jinit_VisitorFileFilter_1((new \org\allbinary\logic\io\file\directory\DirectoryOrIncludeFileExtensionBooleanFileVisitor())->jinit_DirectoryOrIncludeFileExtensionBooleanFileVisitor_1($includeExtensionBasicArrayList));
            $files = $this->subDirectory->search_2($visitorFileFilter, \org\allbinary\logic\io\file\AbFile::createAbFile_1($path));
            return $files;
        } catch (\Throwable $jxN69226) {
            $jcN69226 = \JR::caught($jxN69226);
            if (($jcN69226 instanceof \java\lang\Exception)) {
                $e = $jcN69226;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN69226;
            }
        }
        return null;
    }
    public function getFiles_2_String_String($path, $includeExtension) {
        try {
            $includeExtensionBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $includeExtensionBasicArrayList->add_1($includeExtension);
            $visitorFileFilter = (new \org\allbinary\logic\io\file\filter\VisitorFileFilter())->jinit_VisitorFileFilter_1((new \org\allbinary\logic\io\file\directory\DirectoryOrIncludeFileExtensionBooleanFileVisitor())->jinit_DirectoryOrIncludeFileExtensionBooleanFileVisitor_1($includeExtensionBasicArrayList));
            $files = $this->subDirectory->search_2($visitorFileFilter, \org\allbinary\logic\io\file\AbFile::createAbFile_1($path));
            return $files;
        } catch (\Throwable $jxN69844) {
            $jcN69844 = \JR::caught($jxN69844);
            if (($jcN69844 instanceof \java\lang\Exception)) {
                $e = $jcN69844;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN69844;
            }
        }
        return null;
    }
    public function getFiles_3($path, $pathIncludes, $includeExtension) {
        try {
            $includeExtensionBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $includeExtensionBasicArrayList->add_1($includeExtension);
            $visitorFileFilter = (new \org\allbinary\logic\io\file\filter\VisitorFileFilter())->jinit_VisitorFileFilter_1((new \org\allbinary\logic\io\file\directory\DirectoryOrIncludeFileExtensionBooleanFileVisitor())->jinit_DirectoryOrIncludeFileExtensionBooleanFileVisitor_2($includeExtensionBasicArrayList, $pathIncludes));
            $files = $this->subDirectory->search_2($visitorFileFilter, \org\allbinary\logic\io\file\AbFile::createAbFile_1($path));
            return $files;
        } catch (\Throwable $jxN70325) {
            $jcN70325 = \JR::caught($jxN70325);
            if (($jcN70325 instanceof \java\lang\Exception)) {
                $e = $jcN70325;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN70325;
            }
        }
        return null;
    }
    public function getTrackedFiles_2_String_StringA($path, $includeExtensions) {
        try {
            $includeExtensionBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $size = \count($includeExtensions);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $includeExtensionBasicArrayList->add_1($includeExtensions[$index]);
            }
            $visitorFileFilter = (new \org\allbinary\logic\io\file\filter\VisitorFileFilter())->jinit_VisitorFileFilter_1((new \org\allbinary\logic\io\file\directory\DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor())->jinit_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor_1($includeExtensionBasicArrayList));
            $files = $this->subDirectory->search_2($visitorFileFilter, \org\allbinary\logic\io\file\AbFile::createAbFile_1($path));
            return $files;
        } catch (\Throwable $jxN70838) {
            $jcN70838 = \JR::caught($jxN70838);
            if (($jcN70838 instanceof \java\lang\Exception)) {
                $e = $jcN70838;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN70838;
            }
        }
        return null;
    }
    public function getTrackedFiles_2_String_String($path, $includeExtension) {
        try {
            $includeExtensionBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $includeExtensionBasicArrayList->add_1($includeExtension);
            $visitorFileFilter = (new \org\allbinary\logic\io\file\filter\VisitorFileFilter())->jinit_VisitorFileFilter_1((new \org\allbinary\logic\io\file\directory\DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor())->jinit_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor_1($includeExtensionBasicArrayList));
            $files = $this->subDirectory->search_2($visitorFileFilter, \org\allbinary\logic\io\file\AbFile::createAbFile_1($path));
            return $files;
        } catch (\Throwable $jxN71456) {
            $jcN71456 = \JR::caught($jxN71456);
            if (($jcN71456 instanceof \java\lang\Exception)) {
                $e = $jcN71456;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN71456;
            }
        }
        return null;
    }
    public function getDirectories_1($path) {
        try {
            $visitorFileFilter = (new \org\allbinary\logic\io\file\filter\VisitorFileFilter())->jinit_VisitorFileFilter_1((new \org\allbinary\logic\io\file\directory\DirectoryBooleanFileVisitor())->jinit_DirectoryBooleanFileVisitor_0());
            $files = $this->subDirectory->search_2($visitorFileFilter, \org\allbinary\logic\io\file\AbFile::createAbFile_1($path));
            return $files;
        } catch (\Throwable $jxN71937) {
            $jcN71937 = \JR::caught($jxN71937);
            if (($jcN71937 instanceof \java\lang\Exception)) {
                $e = $jcN71937;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN71937;
            }
        }
        return null;
    }
    public function getFiles_2($a1, $a2) {
        if (\JR::isStr($a1) && \JR::isStr($a2)) {
            return $this->getFiles_2_String_String($a1, $a2);
        }
        if (\JR::isStr($a1) && \JR::isArr($a2)) {
            return $this->getFiles_2_String_StringA($a1, $a2);
        }
        return $this->getFiles_2_String_String($a1, $a2);
    }
    public function getTrackedFiles_2($a1, $a2) {
        if (\JR::isStr($a1) && \JR::isStr($a2)) {
            return $this->getTrackedFiles_2_String_String($a1, $a2);
        }
        if (\JR::isStr($a1) && \JR::isArr($a2)) {
            return $this->getTrackedFiles_2_String_StringA($a1, $a2);
        }
        return $this->getTrackedFiles_2_String_String($a1, $a2);
    }
}

\org\allbinary\logic\io\file\FileListFetcher::jclinit();

