<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class ToDomHelper extends \java\lang\Object_ {
    public static $jci_ToDomHelper = false;

    public static function jclinit() {
        if (self::$jci_ToDomHelper) {
            return;
        }
        self::$jci_ToDomHelper = true;
    }

    public function initFields_ToDomHelper() {
        return $this;
    }
    public function jinit_ToDomHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_ToDomHelper();
        return $this;
    }
    public static function convertNull_1($value) {
        if (($value === null)) {
            $value = \org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING;
        }
        return $value;
    }
}

\org\allbinary\data\tree\dom\ToDomHelper::jclinit();

