<?php
// Generated Code Do Not Modify
namespace org\allbinary\content;

class NotificationUtil extends \java\lang\Object_ {
    public $notificationManager = null;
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
        $this->notificationManager = \org\allbinary\data\resource\ResourceUtil::getInstance_0()->getContext_0()->getSystemService_1(\org\allbinary\content\Context::$NOTIFICATION_SERVICE);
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
        $context = \org\allbinary\data\resource\ResourceUtil::getInstance_0()->getContext_0();
        $intent = \org\allbinary\content\CommandUriAction::getInstance_0()->getIntent_1($command);
        $integer = \org\allbinary\data\resource\ResourceUtil::getInstance_0()->getResourceId_1($resource);
        $notification = (new \org\allbinary\content\Notification())->jinit_Notification_3(\JN::intValue_0($integer), $message, \java\lang\System::currentTimeMillis_0());
        $pendingIntent = \org\allbinary\content\PendingIntent::getActivity_4($context, 0, $intent, 0);
        $notification->setLatestEventInfo_4($context, $command->getLabel_0(), $message, $pendingIntent);
        $this->notificationManager->notify_2(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($command), $notification);
    }
}

\org\allbinary\content\NotificationUtil::jclinit();

