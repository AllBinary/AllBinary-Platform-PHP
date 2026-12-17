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
        } catch (\Throwable $jxN68965) {
            $jcN68965 = \JR::caught($jxN68965);
            if (($jcN68965 instanceof \java\lang\Exception)) {
                $e = $jcN68965;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN68965;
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
        } catch (\Throwable $jxN69258) {
            $jcN69258 = \JR::caught($jxN69258);
            if (($jcN69258 instanceof \java\lang\Exception)) {
                $e = $jcN69258;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN69258;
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
        } catch (\Throwable $jxN69876) {
            $jcN69876 = \JR::caught($jxN69876);
            if (($jcN69876 instanceof \java\lang\Exception)) {
                $e = $jcN69876;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN69876;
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
        } catch (\Throwable $jxN70357) {
            $jcN70357 = \JR::caught($jxN70357);
            if (($jcN70357 instanceof \java\lang\Exception)) {
                $e = $jcN70357;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN70357;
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
        } catch (\Throwable $jxN70870) {
            $jcN70870 = \JR::caught($jxN70870);
            if (($jcN70870 instanceof \java\lang\Exception)) {
                $e = $jcN70870;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN70870;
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
        } catch (\Throwable $jxN71488) {
            $jcN71488 = \JR::caught($jxN71488);
            if (($jcN71488 instanceof \java\lang\Exception)) {
                $e = $jcN71488;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN71488;
            }
        }
        return null;
    }
    public function getDirectories_1($path) {
        try {
            $visitorFileFilter = (new \org\allbinary\logic\io\file\filter\VisitorFileFilter())->jinit_VisitorFileFilter_1((new \org\allbinary\logic\io\file\directory\DirectoryBooleanFileVisitor())->jinit_DirectoryBooleanFileVisitor_0());
            $files = $this->subDirectory->search_2($visitorFileFilter, \org\allbinary\logic\io\file\AbFile::createAbFile_1($path));
            return $files;
        } catch (\Throwable $jxN71969) {
            $jcN71969 = \JR::caught($jxN71969);
            if (($jcN71969 instanceof \java\lang\Exception)) {
                $e = $jcN71969;
            $e->printStackTrace_0();
            \java\lang\System::$out->println_1(((('Error: ' . \JR::str($e)) . "\nMsg: ") . \JR::s($e->getMessage_0())));
            } else {
                throw $jxN71969;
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

