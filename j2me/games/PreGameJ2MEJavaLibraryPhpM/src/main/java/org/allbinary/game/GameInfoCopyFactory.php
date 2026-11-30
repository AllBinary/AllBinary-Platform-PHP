<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class GameInfoCopyFactory extends \java\lang\Object_ {
    public static $jci_GameInfoCopyFactory = false;

    public static function jclinit() {
        if (self::$jci_GameInfoCopyFactory) {
            return;
        }
        self::$jci_GameInfoCopyFactory = true;
    }

    public function initFields_GameInfoCopyFactory() {
        return $this;
    }

    public function jinit_GameInfoCopyFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameInfoCopyFactory();
        return $this;
    }
    public static function getInstanceMaxLevel_2($gameInfo, $maxLevel) {
        return (new \org\allbinary\game\GameInfo())->jinit_GameInfo_5($gameInfo->getGameType_0(), $gameInfo->getGameMode_0(), $gameInfo->getPlayerType_0(), $maxLevel, $gameInfo->getCurrentLevel_0());
    }
    public static function getInstance_1($gameInfo) {
        return (new \org\allbinary\game\GameInfo())->jinit_GameInfo_5($gameInfo->getGameType_0(), $gameInfo->getGameMode_0(), $gameInfo->getPlayerType_0(), $gameInfo->getHighestLevel_0(), $gameInfo->getCurrentLevel_0());
    }
}

\org\allbinary\game\GameInfoCopyFactory::jclinit();

