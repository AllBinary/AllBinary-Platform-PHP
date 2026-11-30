<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\directory;

class DirectoryFileVisitor extends \java\lang\Object_ implements \org\allbinary\logic\util\visitor\VisitorInterface, \java\io\FileFilter {
    public static $jci_DirectoryFileVisitor = false;

    public static function jclinit() {
        if (self::$jci_DirectoryFileVisitor) {
            return;
        }
        self::$jci_DirectoryFileVisitor = true;
    }

    public function initFields_DirectoryFileVisitor() {
        return $this;
    }
    public function jinit_DirectoryFileVisitor_0() {
        $this->jinit_Object_0();
        $this->initFields_DirectoryFileVisitor();
        return $this;
    }
    public function accept_1($arg0) {
        return \JN::booleanValue_0(($this->visit_1($arg0)));
    }
    public function visit_1($anyType) {
        $file = $anyType;
        $index = 1;
        $aFile = $file->getParentFile_0();
        while (((($aFile = $aFile->getParentFile_0())) !== null)) {
            $index = \JR::i32($index + 1);
        }
        if (($file->isDirectory_0() && ($index < 5))) {
            return true;
        }
        return false;
    }
}

\org\allbinary\logic\io\file\directory\DirectoryFileVisitor::jclinit();

