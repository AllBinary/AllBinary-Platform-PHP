<?php
// Generated Code Do Not Modify
namespace org\allbinary\content;

class NotificationUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $notificationManager = null;
    public $notificationBuilder = null;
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
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->notificationManager = \org\allbinary\data\resource\ResourceUtil::getInstance_0()->getContext_0()->getSystemService_1(\android\content\Context::$NOTIFICATION_SERVICE);
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_NotificationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_NotificationUtil();
        $SDK_VERSION = \org\allbinary\android\AndroidInfoFactory::getInstance_0()->getVersion_0();
        if (($SDK_VERSION > 22)) {
            $this->notificationBuilder = (new \org\allbinary\content\NotificationBuilderAPI23())->jinit_NotificationBuilderAPI23_0();
        } else {
            $this->notificationBuilder = \org\allbinary\content\NotificationBuilder::$NULL_NOTIFICATION_BUILDER;
        }
        return $this;
    }
    public function notify_3($command, $resource, $message) {
        $context = \org\allbinary\data\resource\ResourceUtil::getInstance_0()->getContext_0();
        $intent = \org\allbinary\content\CommandUriAction::getInstance_0()->getIntent_1($command);
        $integer = \org\allbinary\data\resource\ResourceUtil::getInstance_0()->getResourceId_1($resource);
        $FLAG_IMMUTABLE = \JR::shl(1, 26);
        $SDK_VERSION = \org\allbinary\android\AndroidInfoFactory::getInstance_0()->getVersion_0();
        $pendingIntent = \android\app\PendingIntent::getActivity_4($context, 0, $intent, (($SDK_VERSION > 22) ? $FLAG_IMMUTABLE : 0));
        if (($this->notificationBuilder === null)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->EXCEPTION, $this, $commonStrings->NOT_IMPLEMENTED);
            return;
        }
        $this->notificationBuilder->build_5($context, $command, $message, $integer, $pendingIntent);
    }
}

\org\allbinary\content\NotificationUtil::jclinit();

