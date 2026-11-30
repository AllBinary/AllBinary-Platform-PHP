<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp;

class EmailData extends \java\lang\Object_ {
    public static $jci_EmailData = false;
    public static $SERVER = 'EMAIL_SERVER';
    public static $NAME = 'EMAIL_NAME';
    public static $FROM = 'EMAIL_FROM';
    public static $TO = 'EMAIL_TO';
    public static $CC = 'EMAIL_CC';
    public static $BCC = 'EMAIL_BCC';
    public static $SUBJECT = 'EMAIL_SUBJECT';
    public static $CONTENT = 'EMAIL_CONTENT';

    public static function jclinit() {
        if (self::$jci_EmailData) {
            return;
        }
        self::$jci_EmailData = true;
    }

    public function initFields_EmailData() {
        return $this;
    }
    public function jinit_EmailData_0() {
        $this->jinit_Object_0();
        $this->initFields_EmailData();
        return $this;
    }
}

\org\allbinary\logic\communication\smtp\EmailData::jclinit();

