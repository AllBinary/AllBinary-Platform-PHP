<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\filter;

class VisitorFileFilter extends \java\lang\Object_ implements \java\io\FileFilter {
    public $booleanVisitorInterface = null;
    public static $jci_VisitorFileFilter = false;

    public static function jclinit() {
        if (self::$jci_VisitorFileFilter) {
            return;
        }
        self::$jci_VisitorFileFilter = true;
    }

    public function initFields_VisitorFileFilter() {
        return $this;
    }
    public function jinit_VisitorFileFilter_1($booleanVisitorInterface) {
        $this->jinit_Object_0();
        $this->initFields_VisitorFileFilter();
        $this->booleanVisitorInterface = $booleanVisitorInterface;
        return $this;
    }
    public function accept_1_File($file) {
        $abFile = \org\allbinary\logic\io\file\FileWrapperUtil::wrapFile_1($file);
        $isFileAcceptable = \JN::booleanValue_0(($this->booleanVisitorInterface->visit_1($abFile)));
        return ($isFileAcceptable || $file->isDirectory_0());
    }
    public function accept_1_AbFile($file) {
        $isFileAcceptable = \JN::booleanValue_0(($this->booleanVisitorInterface->visit_1($file)));
        return ($isFileAcceptable || $file->isDirectory_0());
    }
    public function accept_1($a1) {
        if (\JR::isA($a1, 'File')) {
            return $this->accept_1_File($a1);
        }
        if (\JR::isA($a1, 'AbFile')) {
            return $this->accept_1_AbFile($a1);
        }
        return $this->accept_1_File($a1);
    }
}

\org\allbinary\logic\io\file\filter\VisitorFileFilter::jclinit();

