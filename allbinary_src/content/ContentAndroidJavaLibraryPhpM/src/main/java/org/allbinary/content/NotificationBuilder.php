<?php
// Generated Code Do Not Modify
namespace org\allbinary\content;

class NotificationBuilder extends \java\lang\Object_ {
    public static $jci_NotificationBuilder = false;
    public static $NULL_NOTIFICATION_BUILDER = null;

    public static function jclinit() {
        if (self::$jci_NotificationBuilder) {
            return;
        }
        self::$jci_NotificationBuilder = true;
        self::$NULL_NOTIFICATION_BUILDER = (new \org\allbinary\content\NotificationBuilder())->jinit_NotificationBuilder_0();
    }

    public function initFields_NotificationBuilder() {
        return $this;
    }

    public function jinit_NotificationBuilder_0() {
        $this->jinit_Object_0();
        $this->initFields_NotificationBuilder();
        return $this;
    }
    public function build_5($context, $command, $message, $integer, $pendingIntent) {
        return \org\allbinary\android\NullParcelable::$NULL_PARCELABLE;
    }
}

\org\allbinary\content\NotificationBuilder::jclinit();

