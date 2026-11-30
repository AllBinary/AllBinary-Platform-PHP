<?php
// Generated Code Do Not Modify
namespace org\allbinary\content;

class NotificationUtil extends \java\lang\Object_ {
    public static $jci_NotificationUtil = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NotificationUtil) {
            return;
        }
        self::$jci_NotificationUtil = true;
        self::$SINGLETON = (new \org\allbinary\content\NotificationUtil())->jinit_NotificationUtil_0();
    }

    public function initFields_NotificationUtil() {
        return $this;
    }

    public function jinit_NotificationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_NotificationUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function notify_3($command, $resource, $message) {
    }
}

\org\allbinary\content\NotificationUtil::jclinit();

