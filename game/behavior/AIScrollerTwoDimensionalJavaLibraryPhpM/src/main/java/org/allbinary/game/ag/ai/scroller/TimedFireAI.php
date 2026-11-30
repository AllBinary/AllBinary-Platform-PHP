<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\scroller;

class TimedFireAI extends \org\allbinary\game\ai\BasicAI {
    public $maxFireDelayTimeHelper = null;
    public $delay = 0;
    public static $jci_TimedFireAI = false;
    public static $TIME = null;

    public static function jclinit() {
        if (self::$jci_TimedFireAI) {
            return;
        }
        self::$jci_TimedFireAI = true;
        self::$TIME = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(1);
    }

    public function initFields_TimedFireAI() {
        $this->maxFireDelayTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0);
        return $this;
    }
    public function jinit_TimedFireAI_3($delay, $ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_TimedFireAI();
        $this->delay = $delay;
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        $timeFiredInterface = $this->getOwnerLayerInterface_0();
        if (($this->maxFireDelayTimeHelper->isTime_1(\org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0()->startTime) && (\JR::arith('PLUS', $timeFiredInterface->getLastFireTime_0(), $this->maxFireDelayTimeHelper->delay) < $this->maxFireDelayTimeHelper->getStartTime_0()))) {
            parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$KEY_NUM1);
            $this->maxFireDelayTimeHelper->delay = $this->delay;
        }
    }
}

\org\allbinary\game\ag\ai\scroller\TimedFireAI::jclinit();

