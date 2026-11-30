<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class ScoreComparator extends \java\lang\Object_ implements \javax\microedition\rms\RecordComparator {
    public $logUtil = null;
    public $isHighestBest = false;
    public static $jci_ScoreComparator = false;

    public static function jclinit() {
        if (self::$jci_ScoreComparator) {
            return;
        }
        self::$jci_ScoreComparator = true;
    }

    public function initFields_ScoreComparator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ScoreComparator_1($isHighestBest) {
        $this->jinit_Object_0();
        $this->initFields_ScoreComparator();
        $this->isHighestBest = $isHighestBest;
        return $this;
    }
    public function getBestScore_0() {
        return ($this->isHighestBest ? \java\lang\Long::$MAX_VALUE : 0);
    }
    public function compare_2($recordOne, $recordTwo) {
        $byteArrayInputStreamOne = (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($recordOne);
        $inputStreamOne = (new \java\io\DataInputStream())->jinit_DataInputStream_1($byteArrayInputStreamOne);
        $byteArrayInputStreamTwo = (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($recordTwo);
        $inputStreamTwo = (new \java\io\DataInputStream())->jinit_DataInputStream_1($byteArrayInputStreamTwo);
        $scoreOne = 0;
        $scoreTwo = 0;
        try {
            $inputStreamOne->readUTF_0();
            $inputStreamTwo->readUTF_0();
            $scoreOne = $inputStreamOne->readLong_0();
            $scoreTwo = $inputStreamTwo->readLong_0();
        } catch (\Throwable $jxN69725) {
            $jcN69725 = \JR::caught($jxN69725);
            if (($jcN69725 instanceof \java\io\EOFException)) {
                $e = $jcN69725;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'compare', $e);
            } else if (($jcN69725 instanceof \java\io\IOException)) {
                $e = $jcN69725;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'compare', $e);
            } else if (($jcN69725 instanceof \java\lang\Exception)) {
                $e = $jcN69725;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'compare', $e);
            } else {
                throw $jxN69725;
            }
        }
        if ($this->isHighestBest) {
            return $this->getHighTooLow_2($scoreOne, $scoreTwo);
        } else {
            return $this->getLowTooHigh_2($scoreOne, $scoreTwo);
        }
    }
    public function getHighTooLow_2($scoreOne, $scoreTwo) {
        if (($scoreOne > $scoreTwo)) {
            return \javax\microedition\rms\RecordComparator_jstatics::$PRECEDES;
        } else if (($scoreOne < $scoreTwo)) {
            return \javax\microedition\rms\RecordComparator_jstatics::$FOLLOWS;
        } else {
            return \javax\microedition\rms\RecordComparator_jstatics::$EQUIVALENT;
        }
    }
    public function getLowTooHigh_2($scoreOne, $scoreTwo) {
        if (($scoreOne < $scoreTwo)) {
            return \javax\microedition\rms\RecordComparator_jstatics::$PRECEDES;
        } else if (($scoreOne > $scoreTwo)) {
            return \javax\microedition\rms\RecordComparator_jstatics::$FOLLOWS;
        } else {
            return \javax\microedition\rms\RecordComparator_jstatics::$EQUIVALENT;
        }
    }
}

\org\allbinary\game\score\ScoreComparator::jclinit();

