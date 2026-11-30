<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\sort;

class StringComparator extends \java\lang\Object_ implements \java\util\Comparator {
    public static $jci_StringComparator = false;

    public static function jclinit() {
        if (self::$jci_StringComparator) {
            return;
        }
        self::$jci_StringComparator = true;
    }

    public function initFields_StringComparator() {
        return $this;
    }
    public function jinit_StringComparator_0() {
        $this->jinit_Object_0();
        $this->initFields_StringComparator();
        return $this;
    }
    public function compare_2($anyType, $object2) {
        $string = $anyType;
        $string2 = $object2;
        return \JS::compareTo_1($string, $string2);
    }
}

\org\allbinary\logic\control\sort\StringComparator::jclinit();

