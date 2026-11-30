<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class BasicColorArrayIndexer extends \java\lang\Object_ {
    public $basicColorArray = null;
    public $circularIndexUtil = null;
    public static $jci_BasicColorArrayIndexer = false;

    public static function jclinit() {
        if (self::$jci_BasicColorArrayIndexer) {
            return;
        }
        self::$jci_BasicColorArrayIndexer = true;
    }

    public function initFields_BasicColorArrayIndexer() {
        return $this;
    }
    public function jinit_BasicColorArrayIndexer_1($basicColorArray) {
        $this->jinit_Object_0();
        $this->initFields_BasicColorArrayIndexer();
        $this->basicColorArray = $basicColorArray;
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1(\count($this->basicColorArray));
        return $this;
    }
    public function next_0() {
        $this->circularIndexUtil->next_0();
    }
    public function get_0() {
        return $this->basicColorArray[$this->circularIndexUtil->getIndex_0()];
    }
    public function getBasicColorArray_0() {
        return $this->basicColorArray;
    }
}

\org\allbinary\graphics\color\BasicColorArrayIndexer::jclinit();

