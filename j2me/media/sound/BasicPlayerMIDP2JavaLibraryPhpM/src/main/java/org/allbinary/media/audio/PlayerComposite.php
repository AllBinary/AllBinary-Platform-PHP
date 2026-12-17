<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class PlayerComposite extends \java\lang\Object_ implements \javax\microedition\media\Controllable, \javax\microedition\media\Player {
    public $logUtil = null;
    public $commonStrings = null;
    public $player = null;
    public $timeElapsedHelper = null;
    public $gameTickTimeDelayHelper = null;
    public static $jci_PlayerComposite = false;

    public static function jclinit() {
        if (self::$jci_PlayerComposite) {
            return;
        }
        self::$jci_PlayerComposite = true;
    }

    public function initFields_PlayerComposite() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->timeElapsedHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(0);
        $this->gameTickTimeDelayHelper = \org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0();
        return $this;
    }
    public function jinit_PlayerComposite_2($player, $repeatTime) {
        $this->jinit_Object_0();
        $this->initFields_PlayerComposite();
        $this->player = $player;
        $this->timeElapsedHelper->delay = $repeatTime;
        return $this;
    }
    public function addPlayerListener_1($playerListener) {
        $this->player->addPlayerListener_1($playerListener);
    }
    public function removePlayerListener_1($playerListener) {
        $this->player->removePlayerListener_1($playerListener);
    }
    public function close_0() {
        $this->player->close_0();
    }
    public function deallocate_0() {
        $this->player->deallocate_0();
    }
    public function getContentType_0() {
        return $this->player->getContentType_0();
    }
    public function getDuration_0() {
        return $this->player->getDuration_0();
    }
    public function getMediaTime_0() {
        return $this->player->getMediaTime_0();
    }
    public function getTimeBase_0() {
        return ($this->player)->getTimeBase_0();
    }
    public function setTimeBase_1($timeBase) {
        ($this->player)->setTimeBase_1($timeBase);
    }
    public function prefetch_0() {
        try {
            $this->player->prefetch_0();
        } catch (\Throwable $jxN80725) {
            $jcN80725 = \JR::caught($jxN80725);
            if (($jcN80725 instanceof \java\lang\Exception)) {
                $e = $jcN80725;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'prefetch', $e);
            } else {
                throw $jxN80725;
            }
        }
    }
    public function realize_0() {
        try {
            $this->player->realize_0();
        } catch (\Throwable $jxN80876) {
            $jcN80876 = \JR::caught($jxN80876);
            if (($jcN80876 instanceof \java\lang\Exception)) {
                $e = $jcN80876;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'realize', $e);
            } else {
                throw $jxN80876;
            }
        }
    }
    public function getState_0() {
        return $this->player->getState_0();
    }
    public function setLoopCount_1($count) {
        $this->player->setLoopCount_1($count);
    }
    public function setMediaTime_1($now) {
        try {
            return $this->player->setMediaTime_1($now);
        } catch (\Throwable $jxN81153) {
            $jcN81153 = \JR::caught($jxN81153);
            if (($jcN81153 instanceof \java\lang\Exception)) {
                $e = $jcN81153;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setMediaTime', $e);
            return -1;
            } else {
                throw $jxN81153;
            }
        }
    }
    public function start_0() {
        try {
            if ($this->timeElapsedHelper->isTime_1($this->gameTickTimeDelayHelper->startTime)) {
                $this->player->start_0();
            }
        } catch (\Throwable $jxN81399) {
            $jcN81399 = \JR::caught($jxN81399);
            if (($jcN81399 instanceof \java\lang\Exception)) {
                $e = $jcN81399;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->START_METHOD_NAME, $e);
            } else {
                throw $jxN81399;
            }
        }
    }
    public function stop_0() {
        try {
            $this->player->stop_0();
        } catch (\Throwable $jxN81621) {
            $jcN81621 = \JR::caught($jxN81621);
            if (($jcN81621 instanceof \java\lang\Exception)) {
                $e = $jcN81621;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'stop', $e);
            } else {
                throw $jxN81621;
            }
        }
    }
    public function getControl_1($controlType) {
        return $this->player->getControl_1($controlType);
    }
    public function getControls_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setVolume_2($leftVolume, $rightVolume) {
        $controllable2 = ($this->player);
        $controllable2->setVolume_2($leftVolume, $rightVolume);
    }
    public function getPlayerP_0() {
        return $this->player;
    }
}

\org\allbinary\media\audio\PlayerComposite::jclinit();

