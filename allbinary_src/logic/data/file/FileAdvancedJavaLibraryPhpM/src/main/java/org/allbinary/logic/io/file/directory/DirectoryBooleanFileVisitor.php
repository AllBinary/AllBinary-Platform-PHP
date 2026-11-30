<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\directory;

class DirectoryBooleanFileVisitor extends \java\lang\Object_ implements \org\allbinary\logic\util\visitor\VisitorInterface {
    public static $jci_DirectoryBooleanFileVisitor = false;

    public static function jclinit() {
        if (self::$jci_DirectoryBooleanFileVisitor) {
            return;
        }
        self::$jci_DirectoryBooleanFileVisitor = true;
    }

    public function initFields_DirectoryBooleanFileVisitor() {
        return $this;
    }
    public function jinit_DirectoryBooleanFileVisitor_0() {
        $this->jinit_Object_0();
        $this->initFields_DirectoryBooleanFileVisitor();
        return $this;
    }
    public function visit_1_Any($anyType) {
        return $this->visit_1($anyType);
    }
    public function visit_1_AbFile($file) {
        if ($file->isDirectory_0()) {
            return true;
        }
        return false;
    }
    public function visit_1($a1) {
        if (\JR::isA($a1, 'AbFile')) {
            return $this->visit_1_AbFile($a1);
        }
        return $this->visit_1_Any($a1);
    }
}

\org\allbinary\logic\io\file\directory\DirectoryBooleanFileVisitor::jclinit();

