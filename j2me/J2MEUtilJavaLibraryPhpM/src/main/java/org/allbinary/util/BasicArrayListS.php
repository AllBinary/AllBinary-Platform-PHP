<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class BasicArrayListS extends \org\allbinary\util\BasicArrayList {
    public static $jci_BasicArrayListS = false;

    public static function jclinit() {
        if (self::$jci_BasicArrayListS) {
            return;
        }
        self::$jci_BasicArrayListS = true;
    }

    public function initFields_BasicArrayListS() {
        return $this;
    }
    public function jinit_BasicArrayListS_1($size) {
        $this->jinit_BasicArrayList_1(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT_ARRAY);
        $this->initFields_BasicArrayListS();
        if (($size < 0)) {
            throw \JR::t((new \java\lang\IllegalArgumentException())->jinit_IllegalArgumentException_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Init Size Exception: ')->appendint_1($size)->toString_0()));
        }
        $this->objectArray = \JR::newArray($size, null);
        return $this;
    }
}

\org\allbinary\util\BasicArrayListS::jclinit();

