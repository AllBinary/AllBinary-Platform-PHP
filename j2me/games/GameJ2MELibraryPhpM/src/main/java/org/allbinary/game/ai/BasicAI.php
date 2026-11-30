<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ai;

class BasicAI extends \org\allbinary\ai\ArtificialIntelligence implements \org\allbinary\game\input\GameKeyEventSourceInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $gameKeyEventFactory = null;
    public $ownerLayerInterface = null;
    public $gameInput = null;
    public $lastKey = 0;
    public static $jci_BasicAI = false;
    public static $AI_VISITOR = null;
    public static $ID = null;

    public static function jclinit() {
        if (self::$jci_BasicAI) {
            return;
        }
        self::$jci_BasicAI = true;
        self::$AI_VISITOR = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(2);
        self::$ID = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(1);
    }

    public function initFields_BasicAI() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->gameKeyEventFactory = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0();
        $this->lastKey = -1;
        return $this;
    }
    public function jinit_BasicAI_2($ownerLayerInterface, $gameInput) {
        $this->jinit_ArtificialIntelligence_0();
        $this->initFields_BasicAI();
        $this->ownerLayerInterface = $ownerLayerInterface;
        $this->gameInput = $gameInput;
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function processKeyAI_1($key) {
        if (($key != -1)) {
            $this->gameInput->add_1($this->gameKeyEventFactory->getInstanceForKey_2($this, $key));
        }
    }
    public function setLastKey_1($lastKey) {
        $this->lastKey = $lastKey;
    }
    public function getLastKey_0() {
        return $this->lastKey;
    }
    public function getOwnerLayerInterface_0() {
        return $this->ownerLayerInterface;
    }
    public function getGameInput_0() {
        return $this->gameInput;
    }
    public function getName_0() {
        return \JR::getClass($this)->getName_0();
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        $stringBuffer->append_1($this->getName_0());
        $stringBuffer->append_1(' LastKey: ');
        $stringBuffer->append_1(\org\allbinary\game\displayable\canvas\CanvasUtil::getKeyName_1($this->getLastKey_0()));
        return $stringBuffer->toString_0();
    }
    public function getSourceId_0() {
        return 1;
    }
}

\org\allbinary\game\ai\BasicAI::jclinit();

