<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class MESSAGES extends \java\lang\Object_ {
    public static $jci_MESSAGES = false;
    public static $CONTACTADMIN = 'Please contact the administrator.';

    public static function jclinit() {
        if (self::$jci_MESSAGES) {
            return;
        }
        self::$jci_MESSAGES = true;
    }

    public function initFields_MESSAGES() {
        return $this;
    }
    public function jinit_MESSAGES_0() {
        $this->jinit_Object_0();
        $this->initFields_MESSAGES();
        return $this;
    }
}

\org\allbinary\globals\MESSAGES::jclinit();

