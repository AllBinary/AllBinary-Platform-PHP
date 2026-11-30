<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\multiplayer\layer;

class RemoteInfo extends \java\lang\Object_ {
    public static $jci_RemoteInfo = false;
    public static $NEW_PLAYER_ID = 0;
    public static $REMOTE_INFO = null;

    public static function jclinit() {
        if (self::$jci_RemoteInfo) {
            return;
        }
        self::$jci_RemoteInfo = true;
        self::$REMOTE_INFO = (new \org\allbinary\game\multiplayer\layer\RemoteInfo())->jinit_RemoteInfo_4(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, -1, -1, self::$NEW_PLAYER_ID);
    }

    public function initFields_RemoteInfo() {
        return $this;
    }
    public function jinit_RemoteInfo_4($username, $actorSessionId, $playerInputId, $id) {
        $this->jinit_Object_0();
        $this->initFields_RemoteInfo();
        return $this;
    }
}

\org\allbinary\game\multiplayer\layer\RemoteInfo::jclinit();

