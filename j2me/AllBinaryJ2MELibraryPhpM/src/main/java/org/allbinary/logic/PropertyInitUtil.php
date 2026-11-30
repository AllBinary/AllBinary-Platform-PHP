<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic;

class PropertyInitUtil extends \java\lang\Object_ {
    public static $jci_PropertyInitUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PropertyInitUtil) {
            return;
        }
        self::$jci_PropertyInitUtil = true;
        self::$instance = (new \org\allbinary\logic\PropertyInitUtil())->jinit_PropertyInitUtil_0();
    }

    public function initFields_PropertyInitUtil() {
        return $this;
    }

    public function jinit_PropertyInitUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PropertyInitUtil();
        return $this;
    }
    public static function getInstance_1($value) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('PropertyInitUtil: ')->appendint_1($value)->toString_0(), $logUtil, $commonStrings->CONSTRUCTOR);
        return self::$instance;
    }
}

\org\allbinary\logic\PropertyInitUtil::jclinit();

