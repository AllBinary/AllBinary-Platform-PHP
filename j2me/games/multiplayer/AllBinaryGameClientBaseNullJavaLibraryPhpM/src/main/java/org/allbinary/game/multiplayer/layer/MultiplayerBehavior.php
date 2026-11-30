<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\multiplayer\layer;

class MultiplayerBehavior extends \java\lang\Object_ {
    public static $jci_MultiplayerBehavior = false;
    public static $NULL_MULTIPLAYER_BEHAVIOR = null;

    public static function jclinit() {
        if (self::$jci_MultiplayerBehavior) {
            return;
        }
        self::$jci_MultiplayerBehavior = true;
        self::$NULL_MULTIPLAYER_BEHAVIOR = (new \org\allbinary\game\multiplayer\layer\MultiplayerBehavior())->jinit_MultiplayerBehavior_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }

    public function initFields_MultiplayerBehavior() {
        return $this;
    }
    public function jinit_MultiplayerBehavior_1($username) {
        $this->jinit_Object_0();
        $this->initFields_MultiplayerBehavior();
        return $this;
    }
    public function startTick_0() {
    }
    public function endTick_0() {
    }
    public function getApproximateElapsed_0() {
        return 0;
    }
}

\org\allbinary\game\multiplayer\layer\MultiplayerBehavior::jclinit();

