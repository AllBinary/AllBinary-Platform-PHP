<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\directory;

class DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor extends \org\allbinary\logic\io\file\visitor\IncludeFileExtensionsBooleanFileVisitor {
    public $trackedStrings = null;
    public $gitProcessHelper = null;
    public $includesString = null;
    public static $jci_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor = false;

    public static function jclinit() {
        if (self::$jci_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor) {
            return;
        }
        self::$jci_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor = true;
    }

    public function initFields_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor() {
        $this->trackedStrings = \org\allbinary\logic\io\file\directory\TrackedStrings::getInstance_0();
        $this->gitProcessHelper = \org\allbinary\java\runtime\process\git\GitProcessHelper::getInstance_0();
        return $this;
    }
    public function jinit_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor_1($filterStringBasicArrayList) {
        $this->jinit_IncludeFileExtensionsBooleanFileVisitor_1($filterStringBasicArrayList);
        $this->initFields_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor();
        $this->includesString = null;
        return $this;
    }
    public function jinit_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor_2($filterStringBasicArrayList, $includesString) {
        $this->jinit_IncludeFileExtensionsBooleanFileVisitor_1($filterStringBasicArrayList);
        $this->initFields_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor();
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
    public function visit_2($file, $fileNameString) {
        $filePath = $file->getPath_0();
        if (parent::visit_2($file, $fileNameString)) {
            if ((!(((\JS::contains_1($filePath, $this->trackedStrings->APPLICATION) || \JS::contains_1($filePath, $this->trackedStrings->APP)) || \JS::contains_1($filePath, $this->trackedStrings->HTML_TEMP))))) {
                if ((!((\JS::contains_1($filePath, $this->trackedStrings->TARGET_PATH_WINDOWS) || \JS::contains_1($filePath, $this->trackedStrings->TARGET_PATH_UNIX))))) {
                    if ($this->gitProcessHelper->isTracked_1($file)) {
                        return true;
                    } else {
                    }
                } else {
                }
            } else {
            }
        }
        return false;
    }
    public static function main_1($args) {
        $commonFileStrings = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0();
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $list->add_1($commonFileStrings->JAVA);
        $filePath = "G:\\mnt\\bc\\mydev\\games\\ZeptoRacer\\platform\\j2se\\ZeptoRacerStaticPathsJ2SEM\\target\\dependency\\org\\allbinary\\logic\\system\\security\\licensing\\ZeptoRacerPCClientInformation.java";
        $result = (new \org\allbinary\logic\io\file\directory\DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor())->jinit_DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor_1($list)->visit_1(\org\allbinary\logic\io\file\AbFile::createAbFileFromRawPath_1($filePath));
        \java\lang\System::$out->println_1(((\JR::s($filePath) . ' is Tracked: ') . \JR::bstr($result)));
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

\org\allbinary\logic\io\file\directory\DirectoryOrIncludeFileExtensionAndTrackedBooleanFileVisitor::jclinit();

