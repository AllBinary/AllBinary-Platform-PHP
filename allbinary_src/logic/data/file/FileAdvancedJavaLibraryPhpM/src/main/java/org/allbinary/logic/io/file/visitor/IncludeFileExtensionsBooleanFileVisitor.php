<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\visitor;

class IncludeFileExtensionsBooleanFileVisitor extends \org\allbinary\logic\io\file\visitor\BooleanFileVisitor {
    public static $jci_IncludeFileExtensionsBooleanFileVisitor = false;

    public static function jclinit() {
        if (self::$jci_IncludeFileExtensionsBooleanFileVisitor) {
            return;
        }
        self::$jci_IncludeFileExtensionsBooleanFileVisitor = true;
    }

    public function initFields_IncludeFileExtensionsBooleanFileVisitor() {
        return $this;
    }
    public function jinit_IncludeFileExtensionsBooleanFileVisitor_1($filterStringBasicArrayList) {
        $this->jinit_BooleanFileVisitor_1($filterStringBasicArrayList);
        $this->initFields_IncludeFileExtensionsBooleanFileVisitor();
        return $this;
    }
    public function visit_1_AbFile($file) {
        if (($this->getFilterStringBasicArrayList_0()->size_0() == 0)) {
            return false;
        }
        return parent::visit_1_AbFile($file);
    }
    public function visit_2($file, $fileNameString) {
        $fileNameAndExtension = $file->getPath_0();
        if ((\JS::length_0($fileNameAndExtension) > \JS::length_0($fileNameString))) {
            $startIndex = \JR::i32(\JS::length_0($fileNameAndExtension) - \JS::length_0($fileNameString));
            $fileName = \JS::substring_1($fileNameAndExtension, $startIndex);
            if ((\JS::compareTo_1($fileName, $fileNameString) == 0)) {
                return true;
            }
        }
        return false;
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

\org\allbinary\logic\io\file\visitor\IncludeFileExtensionsBooleanFileVisitor::jclinit();

