<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\store\theme;

class ThemeComparator extends \java\lang\Object_ implements \java\util\Comparator {
    public static $jci_ThemeComparator = false;

    public static function jclinit() {
        if (self::$jci_ThemeComparator) {
            return;
        }
        self::$jci_ThemeComparator = true;
    }

    public function initFields_ThemeComparator() {
        return $this;
    }
    public function jinit_ThemeComparator_0() {
        $this->jinit_Object_0();
        $this->initFields_ThemeComparator();
        return $this;
    }
    public function compare_2($anyType, $object2) {
        $string = $anyType;
        $string2 = $object2;
        return \JS::compareTo_1($string, $string2);
    }
}

\org\allbinary\business\category\store\theme\ThemeComparator::jclinit();

