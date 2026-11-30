<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\part;

class PartInterfaceUtil extends \java\lang\Object_ {
    public static $jci_PartInterfaceUtil = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_PartInterfaceUtil) {
            return;
        }
        self::$jci_PartInterfaceUtil = true;
        self::$SINGLETON = \JR::newArray(0, null);
    }

    public function initFields_PartInterfaceUtil() {
        return $this;
    }

    public function jinit_PartInterfaceUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PartInterfaceUtil();
        return $this;
    }
    public static function getZeroArray_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\part\PartInterfaceUtil::jclinit();

