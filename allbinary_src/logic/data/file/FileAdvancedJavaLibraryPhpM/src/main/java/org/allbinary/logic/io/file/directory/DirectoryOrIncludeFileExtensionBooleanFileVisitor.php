<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\directory;

class DirectoryOrIncludeFileExtensionBooleanFileVisitor extends \org\allbinary\logic\io\file\visitor\IncludeFileExtensionsBooleanFileVisitor {
    public $includesString = null;
    public static $jci_DirectoryOrIncludeFileExtensionBooleanFileVisitor = false;

    public static function jclinit() {
        if (self::$jci_DirectoryOrIncludeFileExtensionBooleanFileVisitor) {
            return;
        }
        self::$jci_DirectoryOrIncludeFileExtensionBooleanFileVisitor = true;
    }

    public function initFields_DirectoryOrIncludeFileExtensionBooleanFileVisitor() {
        return $this;
    }
    public function jinit_DirectoryOrIncludeFileExtensionBooleanFileVisitor_1($filterStringBasicArrayList) {
        $this->jinit_IncludeFileExtensionsBooleanFileVisitor_1($filterStringBasicArrayList);
        $this->initFields_DirectoryOrIncludeFileExtensionBooleanFileVisitor();
        $this->includesString = null;
        return $this;
    }
    public function jinit_DirectoryOrIncludeFileExtensionBooleanFileVisitor_2($filterStringBasicArrayList, $includesString) {
        $this->jinit_IncludeFileExtensionsBooleanFileVisitor_1($filterStringBasicArrayList);
        $this->initFields_DirectoryOrIncludeFileExtensionBooleanFileVisitor();
        $this->includesString = $includesString;
        return $this;
    }
    public function visit_1_AbFile($file) {
        if ($file->isDirectory_0()) {
            return true;
        }
        if ((($this->includesString === null) || (\JS::indexOf_1($file->getAbsolutePath_0(), $this->includesString) >= 0))) {
            return parent::visit_1_AbFile($file);
        } else {
            return false;
        }
    }
    public function visit_1_Any($a1) {
        return parent::visit_1_Any($a1);
    }
    public function visit_1($a1) {
        if (\JR::isA($a1, 'AbFile')) {
            return $this->visit_1_AbFile($a1);
        }
        return $this->visit_1_Any($a1);
    }
}

\org\allbinary\logic\io\file\directory\DirectoryOrIncludeFileExtensionBooleanFileVisitor::jclinit();

