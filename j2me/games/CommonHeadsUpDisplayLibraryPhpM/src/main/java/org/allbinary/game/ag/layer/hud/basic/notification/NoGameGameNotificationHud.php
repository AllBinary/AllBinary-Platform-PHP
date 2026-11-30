<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic\notification;

class NoGameGameNotificationHud extends \org\allbinary\game\ag\layer\hud\basic\notification\GameNotificationHud {
    public static $jci_NoGameGameNotificationHud = false;

    public static function jclinit() {
        if (self::$jci_NoGameGameNotificationHud) {
            return;
        }
        self::$jci_NoGameGameNotificationHud = true;
    }

    public function initFields_NoGameGameNotificationHud() {
        return $this;
    }
    public function jinit_NoGameGameNotificationHud_0() {
        $this->jinit_GameNotificationHud_4(\org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0()->TOPCENTER, \org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0()->HORIZONTAL, 2, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->RED);
        $this->initFields_NoGameGameNotificationHud();
        $this->updateMaxWidth = 40;
        $this->updateMaxHeight = 14;
        return $this;
    }
}

\org\allbinary\game\ag\layer\hud\basic\notification\NoGameGameNotificationHud::jclinit();

