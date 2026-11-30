<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ImmutableBasicArrayList extends \org\allbinary\util\BasicArrayListS {
    public $name = null;
    public static $jci_ImmutableBasicArrayList = false;

    public static function jclinit() {
        if (self::$jci_ImmutableBasicArrayList) {
            return;
        }
        self::$jci_ImmutableBasicArrayList = true;
    }

    public function initFields_ImmutableBasicArrayList() {
        return $this;
    }
    public function jinit_ImmutableBasicArrayList_2($name, $size) {
        $this->jinit_BasicArrayListS_1($size);
        $this->initFields_ImmutableBasicArrayList();
        $this->name = $name;
        return $this;
    }
    public function add_1($e) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($this->name, $this);
        return true;
    }
    public function addAt_2($index, $element) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($this->name, $this);
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\util\ImmutableBasicArrayList::jclinit();

