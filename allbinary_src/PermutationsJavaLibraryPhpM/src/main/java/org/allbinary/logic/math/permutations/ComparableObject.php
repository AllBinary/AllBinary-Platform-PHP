<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math\permutations;

class ComparableObject extends \java\lang\Object_ implements \java\lang\Comparable {
    public static $jci_ComparableObject = false;

    public static function jclinit() {
        if (self::$jci_ComparableObject) {
            return;
        }
        self::$jci_ComparableObject = true;
    }

    public function initFields_ComparableObject() {
        return $this;
    }

    public function jinit_ComparableObject_0() {
        $this->jinit_Object_0();
        $this->initFields_ComparableObject();
        return $this;
    }
    public function compareTo_1($anyType) {
        if ((\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this) < \org\allbinary\TsUtil::getInstance_0()->hashCode_1($anyType))) {
            return -1;
        } else if ((\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this) > \org\allbinary\TsUtil::getInstance_0()->hashCode_1($anyType))) {
            return 1;
        }
        return 0;
    }
}

\org\allbinary\logic\math\permutations\ComparableObject::jclinit();

