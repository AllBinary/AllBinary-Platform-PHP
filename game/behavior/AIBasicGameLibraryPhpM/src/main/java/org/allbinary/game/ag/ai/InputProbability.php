<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class InputProbability extends \java\lang\Object_ {
    public $likelyhoodIntegerArray = null;
    public $repeatLikelyhoodIntegerArray = null;
    public $max = 0;
    public $timeDelayHelper = null;
    public static $jci_InputProbability = false;
    public static $INPUT_PROBABILITY = null;

    public static function jclinit() {
        if (self::$jci_InputProbability) {
            return;
        }
        self::$jci_InputProbability = true;
        self::$INPUT_PROBABILITY = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0);
    }

    public function initFields_InputProbability() {
        return $this;
    }
    public function jinit_InputProbability_4($likelyhoodIntegerArray, $repeatLikelyhoodIntegerArray, $max, $timeDelayHelper) {
        $this->jinit_Object_0();
        $this->initFields_InputProbability();
        $this->likelyhoodIntegerArray = $likelyhoodIntegerArray;
        $this->repeatLikelyhoodIntegerArray = $repeatLikelyhoodIntegerArray;
        $this->max = $max;
        $this->timeDelayHelper = $timeDelayHelper;
        return $this;
    }
    public function getLikelyhoodIntegerArray_0() {
        return $this->likelyhoodIntegerArray;
    }
    public function getRepeatLikelyhoodIntegerArray_0() {
        return $this->repeatLikelyhoodIntegerArray;
    }
    public function getMax_0() {
        return $this->max;
    }
    public function getTimeDelayHelper_0() {
        return $this->timeDelayHelper;
    }
    public function toHashtable_0() {
        $hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        $hashtable->put_2(self::$INPUT_PROBABILITY, $this);
        return $hashtable;
    }
}

\org\allbinary\game\ag\ai\InputProbability::jclinit();

