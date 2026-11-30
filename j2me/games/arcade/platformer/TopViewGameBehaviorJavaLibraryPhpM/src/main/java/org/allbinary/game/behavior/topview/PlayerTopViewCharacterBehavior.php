<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\behavior\topview;

class PlayerTopViewCharacterBehavior extends \org\allbinary\game\behavior\topview\TopViewCharacterBehavior {
    public $logUtil = null;
    public static $jci_PlayerTopViewCharacterBehavior = false;

    public static function jclinit() {
        if (self::$jci_PlayerTopViewCharacterBehavior) {
            return;
        }
        self::$jci_PlayerTopViewCharacterBehavior = true;
    }

    public function initFields_PlayerTopViewCharacterBehavior() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_PlayerTopViewCharacterBehavior_0() {
        $this->jinit_TopViewCharacterBehavior_0();
        $this->initFields_PlayerTopViewCharacterBehavior();
        return $this;
    }
    public function terrainEvent_6($layer, $direction, $x, $y, $geographicMapInterfaceArray, $geographicMapCellPosition) {
        \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->fireEvent_1(\org\allbinary\game\tracking\TrackingEventCircularStaticPool::getInstance_0()->getNextInstance_1($layer));
    }
    public function terrainMove_4($layer, $geographicMapInterfaceArray, $x, $y) {
        $basicGeographicMapUtil = \org\allbinary\media\graphics\geography\map\BasicGeographicMapUtil::getInstance_0();
        $basicGeographicMapUtil->setPosition_3($geographicMapInterfaceArray, $x, $y);
    }
    public function moveIfOnScreen_3($layer, $ax, $ay) {
    }
    public function isTiledLayerMoveable_3($terrainTiledLayer, $x, $y) {
        return ((((\JR::i32($terrainTiledLayer->getXP_0() + \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->getLastWidth_0()) < $terrainTiledLayer->getWidth_0()) || ($x < 0))) && ((($terrainTiledLayer->getXP_0() > 0) || ($x > 0))));
    }
}

\org\allbinary\game\behavior\topview\PlayerTopViewCharacterBehavior::jclinit();

