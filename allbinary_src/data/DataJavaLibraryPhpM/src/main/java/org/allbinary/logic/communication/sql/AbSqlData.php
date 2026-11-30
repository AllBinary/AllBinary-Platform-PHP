<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class AbSqlData extends \java\lang\Object_ {
    public static $jci_AbSqlData = false;
    public static $ANYSINGLECHARACTERMATCH = '_';
    public static $ANYMULTICHARACTERMATCH = '%';
    public static $MAXNUM = 19;
    public static $MINSTRING = 1;
    public static $MAXSTRING = 255;
    public static $MAXBLOB = 32000;

    public static function jclinit() {
        if (self::$jci_AbSqlData) {
            return;
        }
        self::$jci_AbSqlData = true;
    }

    public function initFields_AbSqlData() {
        return $this;
    }
    public function jinit_AbSqlData_0() {
        $this->jinit_Object_0();
        $this->initFields_AbSqlData();
        return $this;
    }
}

\org\allbinary\logic\communication\sql\AbSqlData::jclinit();

