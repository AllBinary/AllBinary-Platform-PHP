<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\request\session;

class WeblisketSessionData extends \java\lang\Object_ {
    public static $jci_WeblisketSessionData = false;
    public static $INVALIDATESESSION = 'SESSION_INVALIDATE_SESSION';
    public static $ATTEMPTS = 'SESSION_ATTEMPTS';
    public static $TIMEOUT = 'SESSION_TIMEOUT';
    public static $REMOVABLEUSERNAME = 'SESSION_REMOVABLE_USER_NAME';
    public static $REMOVABLEPASSWORD = 'SESSION_REMOVABLE_PASSWORD';
    public static $REMOVABLENEWPASSWORD = 'SESSION_REMOVABLE_NEW_PASSWORD';
    public static $REMOVABLEREENTERNEWPASSWORD = 'SESSION_REMOVABLE_REENTER_NEW_PASSWORD';
    public static $AUTHENTICATED = 'SESSION_AUTHENTICATED';

    public static function jclinit() {
        if (self::$jci_WeblisketSessionData) {
            return;
        }
        self::$jci_WeblisketSessionData = true;
    }

    public function initFields_WeblisketSessionData() {
        return $this;
    }
    public function jinit_WeblisketSessionData_0() {
        $this->jinit_Object_0();
        $this->initFields_WeblisketSessionData();
        return $this;
    }
}

\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::jclinit();

