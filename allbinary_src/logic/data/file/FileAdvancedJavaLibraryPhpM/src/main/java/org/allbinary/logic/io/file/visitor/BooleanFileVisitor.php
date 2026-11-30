<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file\visitor;

class BooleanFileVisitor extends \java\lang\Object_ implements \org\allbinary\logic\util\visitor\VisitorInterface {
    public $commonStrings = null;
    public $filterStringBasicArrayList = null;
    public static $jci_BooleanFileVisitor = false;

    public static function jclinit() {
        if (self::$jci_BooleanFileVisitor) {
            return;
        }
        self::$jci_BooleanFileVisitor = true;
    }

    public function initFields_BooleanFileVisitor() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_BooleanFileVisitor_1($filterStringBasicArrayList) {
        $this->jinit_Object_0();
        $this->initFields_BooleanFileVisitor();
        $this->setFilterStringBasicArrayList_1($filterStringBasicArrayList);
        \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Filter BasicArrayList: ' . \JR::s($this->getFilterStringBasicArrayList_0()->toString_0())), $this, $this->commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function visit_1_Any($anyType) {
        return $this->visit_1($anyType);
    }
    public function visit_1_AbFile($file) {
        $list = $this->getFilterStringBasicArrayList_0();
        $size = $list->size_0();
        $nextFileFilterString = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextFileFilterString = $list->get_1($index);
            if (\JV::booleanValue_0($this->visit_2($file, $nextFileFilterString))) {
                return true;
            }
        }
        return false;
    }
    public function getFilterStringBasicArrayList_0() {
        return $this->filterStringBasicArrayList;
    }
    public function setFilterStringBasicArrayList_1($filterStringBasicArrayList) {
        $this->filterStringBasicArrayList = $filterStringBasicArrayList;
    }
    public function visit_2($file, $fileNameString) {
        return false;
    }
    public function visit_1($a1) {
        if (\JR::isA($a1, 'AbFile')) {
            return $this->visit_1_AbFile($a1);
        }
        return $this->visit_1_Any($a1);
    }
}

\org\allbinary\logic\io\file\visitor\BooleanFileVisitor::jclinit();

