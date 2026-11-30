<?php
// Generated Code Do Not Modify
namespace org\allbinary\system;

class Memory extends \java\lang\Object_ {
    public static $jci_Memory = false;

    public static function jclinit() {
        if (self::$jci_Memory) {
            return;
        }
        self::$jci_Memory = true;
    }

    public function initFields_Memory() {
        return $this;
    }

    public function jinit_Memory_0() {
        $this->jinit_Object_0();
        $this->initFields_Memory();
        return $this;
    }
    public static function getInfo_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
}

\org\allbinary\system\Memory::jclinit();

