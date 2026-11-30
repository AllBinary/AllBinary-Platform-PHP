<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\tactical;

class BasicRandomAI extends \org\allbinary\game\ai\BasicAI {
    public $i_random = 0;
    public $inputProbability = null;
    public $visitor = null;
    public $keyArray = null;
    public $myRandomFactory = null;
    public static $jci_BasicRandomAI = false;

    public static function jclinit() {
        if (self::$jci_BasicRandomAI) {
            return;
        }
        self::$jci_BasicRandomAI = true;
    }

    public function initFields_BasicRandomAI() {
        $this->i_random = 0;
        $this->keyArray = \JR::arr([\javax\microedition\lcdui\Canvas::$UP, \javax\microedition\lcdui\Canvas::$DOWN, \javax\microedition\lcdui\Canvas::$LEFT, \javax\microedition\lcdui\Canvas::$RIGHT, \javax\microedition\lcdui\Canvas::$KEY_NUM1, \javax\microedition\lcdui\Canvas::$KEY_NUM7, \javax\microedition\lcdui\Canvas::$KEY_NUM9]);
        $this->myRandomFactory = \org\allbinary\game\rand\MyRandomFactory::getInstance_0();
        return $this;
    }
    public function jinit_BasicRandomAI_4($ownerLayerInterface, $gameInput, $inputProbability, $visitor) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_BasicRandomAI();
        $this->inputProbability = $inputProbability;
        $this->visitor = $visitor;
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        if ($this->inputProbability->getTimeDelayHelper_0()->isTime_1(\org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0()->startTime)) {
            $this->i_random = $this->myRandomFactory->getAbsoluteNextInt_1($this->inputProbability->getMax_0());
            $repeat = false;
            $repeatLikelyhoodIntegerArray = $this->inputProbability->getRepeatLikelyhoodIntegerArray_0();
            if ((($this->getLastKey_0() != -1) && (\JV::intValue_0($repeatLikelyhoodIntegerArray[$this->getLastKey_0()]) >= $this->i_random))) {
                $repeat = true;
            }
            if ((!$repeat)) {
                $likelyhoodIntegerArray = $this->inputProbability->getLikelyhoodIntegerArray_0();
                $this->i_random = $this->myRandomFactory->getAbsoluteNextInt_1($this->inputProbability->getMax_0());
                $size = \count($this->keyArray);
                $likelyhoodIntegerKeyArray = null;
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $key = $this->keyArray[$index];
                    $likelyhoodIntegerKeyArray = $likelyhoodIntegerArray[$key];
                    if (((\count($likelyhoodIntegerArray) >= $key) && ($likelyhoodIntegerKeyArray[0] !== null))) {
                        if ((($this->i_random >= \JV::intValue_0($likelyhoodIntegerKeyArray[0])) && ($this->i_random < \JV::intValue_0($likelyhoodIntegerKeyArray[1])))) {
                            $this->setLastKey_1($key);
                            break;
                        }
                    }
                }
            }
            $this->visitor->visit_1($this);
        }
    }
}

\org\allbinary\game\ag\ai\tactical\BasicRandomAI::jclinit();

