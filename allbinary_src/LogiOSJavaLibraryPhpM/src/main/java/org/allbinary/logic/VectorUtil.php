<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic;

class VectorUtil extends \java\lang\Object_ {
    public static $jci_VectorUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_VectorUtil) {
            return;
        }
        self::$jci_VectorUtil = true;
        self::$instance = (new \org\allbinary\logic\VectorUtil())->jinit_VectorUtil_0();
    }

    public function initFields_VectorUtil() {
        return $this;
    }

    public function jinit_VectorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_VectorUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getSize_1($anyType) {
        $vector = $anyType;
        return $vector->size_0();
    }
    public function elementAt_2($anyType, $index) {
        $vector = $anyType;
        return $vector->elementAt_1($index);
    }
}

\org\allbinary\logic\VectorUtil::jclinit();

