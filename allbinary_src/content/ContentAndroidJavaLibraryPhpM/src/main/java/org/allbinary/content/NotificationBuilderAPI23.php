<?php
// Generated Code Do Not Modify
namespace org\allbinary\content;

class NotificationBuilderAPI23 extends \org\allbinary\content\NotificationBuilder {
    public static $jci_NotificationBuilderAPI23 = false;

    public static function jclinit() {
        if (self::$jci_NotificationBuilderAPI23) {
            return;
        }
        self::$jci_NotificationBuilderAPI23 = true;
    }

    public function initFields_NotificationBuilderAPI23() {
        return $this;
    }

    public function jinit_NotificationBuilderAPI23_0() {
        $this->jinit_NotificationBuilder_0();
        $this->initFields_NotificationBuilderAPI23();
        return $this;
    }
    public function build_5($context, $command, $message, $integer, $pendingIntent) {
        $notification = (new \android\app\Notification_Builder())->jinit_Builder_1($context)->setSmallIcon_1(\JN::intValue_0($integer))->setTicker_1($message)->setWhen_1(\java\lang\System::currentTimeMillis_0())->setContentTitle_1($command->getLabel_0())->setContentText_1($message)->setContentIntent_1($pendingIntent)->build_0();
        return $notification;
    }
}

\org\allbinary\content\NotificationBuilderAPI23::jclinit();

