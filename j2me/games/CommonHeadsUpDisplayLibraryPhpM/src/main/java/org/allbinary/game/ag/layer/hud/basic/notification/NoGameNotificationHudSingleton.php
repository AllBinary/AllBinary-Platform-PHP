<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic\notification;

class NoGameNotificationHudSingleton extends \java\lang\Object_ {
    public $logUtil = null;
    public $gameNotificationHud = null;
    public static $jci_NoGameNotificationHudSingleton = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NoGameNotificationHudSingleton) {
            return;
        }
        self::$jci_NoGameNotificationHudSingleton = true;
        self::$instance = (new \org\allbinary\game\ag\layer\hud\basic\notification\NoGameNotificationHudSingleton())->jinit_NoGameNotificationHudSingleton_0();
    }

    public function initFields_NoGameNotificationHudSingleton() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->gameNotificationHud = \org\allbinary\game\ag\layer\hud\basic\notification\GameNotificationHud::$NULL_GAME_NOTIFICATION;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_NoGameNotificationHudSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_NoGameNotificationHudSingleton();
        try {
            $basicHudFactory = \org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0();
            $this->gameNotificationHud = (new \org\allbinary\game\ag\layer\hud\basic\notification\NoGameGameNotificationHud())->jinit_NoGameGameNotificationHud_0();
        } catch (\Throwable $jxN69101) {
            $jcN69101 = \JR::caught($jxN69101);
            if (($jcN69101 instanceof \java\lang\Exception)) {
                $e = $jcN69101;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN69101;
            }
        }
        return $this;
    }
    public function getGameNotificationHud_0() {
        return $this->gameNotificationHud;
    }
}

\org\allbinary\game\ag\layer\hud\basic\notification\NoGameNotificationHudSingleton::jclinit();

