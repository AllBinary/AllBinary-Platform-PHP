<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class PlayerGameInputGameLayer extends \org\allbinary\game\layer\AllBinaryGameLayer implements \org\allbinary\game\input\PlayerGameInputCompositeInterface {
    public $playerGameInput = null;
    public static $jci_PlayerGameInputGameLayer = false;

    public static function jclinit() {
        if (self::$jci_PlayerGameInputGameLayer) {
            return;
        }
        self::$jci_PlayerGameInputGameLayer = true;
    }

    public function initFields_PlayerGameInputGameLayer() {
        return $this;
    }
    public function jinit_PlayerGameInputGameLayer_1($playerInputId) {
        $this->jinit_AllBinaryGameLayer_3(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, 0, 0), (new \org\allbinary\view\StaticViewPosition())->jinit_StaticViewPosition_3(0, 0, 0));
        $this->initFields_PlayerGameInputGameLayer();
        $this->playerGameInput = (new \org\allbinary\game\input\PlayerGameInput())->jinit_PlayerGameInput_3($this->getGameKeyEventList_0(), (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), $playerInputId);
        $canvasStrings = \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0();
        $this->logUtil->putF_3('Danger Danger Danger: Should Not Be Called Except For Testing Input', $this, $canvasStrings->PAINT);
        return $this;
    }
    public function getPlayerGameInput_0() {
        return $this->playerGameInput;
    }
    public function initInputProcessors_0() {
    }
    public function processInput_1($myManager) {
    }
    public function paint_1($graphics) {
    }
}

\org\allbinary\game\layer\PlayerGameInputGameLayer::jclinit();

