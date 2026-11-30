<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\directory;

class SubDirectory extends \java\lang\Object_ {
    public $directory = null;
    public static $jci_SubDirectory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SubDirectory) {
            return;
        }
        self::$jci_SubDirectory = true;
        self::$instance = (new \org\allbinary\logic\io\file\directory\SubDirectory())->jinit_SubDirectory_0();
    }

    public function initFields_SubDirectory() {
        $this->directory = \org\allbinary\logic\io\file\directory\Directory::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_SubDirectory_0() {
        $this->jinit_Object_0();
        $this->initFields_SubDirectory();
        return $this;
    }
    public function search_2_FileFilter_AbFile($fileFilter, $file) {
        return $this->directory->search_3($fileFilter, $file, true);
    }
    public function search_1($file) {
        return $this->directory->search_2($file, true);
    }
    public function search_2_String_AbFile($searchValue, $file) {
        return $this->directory->search_3($searchValue, $file, true);
    }
    public function search_2_int_AbFile($level, $file) {
        return $this->directory->search_3($level, $file, true);
    }
    public static function toString_1($files) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $NEW_LINE = \org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE;
        $size = $files->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $file = $files->get_1($index);
            $stringBuffer->append_1($file->getPath_0());
            $stringBuffer->append_1($NEW_LINE);
        }
        return $stringBuffer->toString_0();
    }
    public function search_2($a1, $a2) {
        if (\JR::isInt($a1) && \JR::isA($a2, 'AbFile')) {
            return $this->search_2_int_AbFile($a1, $a2);
        }
        if (\JR::isStr($a1) && \JR::isA($a2, 'AbFile')) {
            return $this->search_2_String_AbFile($a1, $a2);
        }
        if (\JR::isA($a1, 'FileFilter') && \JR::isA($a2, 'AbFile')) {
            return $this->search_2_FileFilter_AbFile($a1, $a2);
        }
        return $this->search_2_int_AbFile($a1, $a2);
    }
}

\org\allbinary\logic\io\file\directory\SubDirectory::jclinit();

