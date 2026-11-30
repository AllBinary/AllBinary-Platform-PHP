<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class UrlGlobalsData extends \java\lang\Object_ {
    public static $jci_UrlGlobalsData = false;
    public static $NAME = 'URLGLOBALS_NAME';
    public static $WEBAPPPATH = 'URLGLOBALS_WEBAPPPATH';
    public static $TESTINGMODE = 'URLGLOBALS_TESTINGMODE';
    public static $TESTINGHTMLPATH = 'URLGLOBALS_TESTINGHTMLPATH';
    public static $MAINPATH = 'URLGLOBALS_MAINPATH';

    public static function jclinit() {
        if (self::$jci_UrlGlobalsData) {
            return;
        }
        self::$jci_UrlGlobalsData = true;
    }

    public function initFields_UrlGlobalsData() {
        return $this;
    }
    public function jinit_UrlGlobalsData_0() {
        $this->jinit_Object_0();
        $this->initFields_UrlGlobalsData();
        return $this;
    }
}

\org\allbinary\globals\UrlGlobalsData::jclinit();

