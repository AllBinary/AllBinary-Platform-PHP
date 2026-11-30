<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class ProfilingRefreshHelper extends \org\allbinary\canvas\AndroidGameStatistics {
    public $firstTime = false;
    public $bestFrameProcessingTime = 0;
    public $worstFrameProcessingTime = 0;
    public $frameProcessingTimeElapsed = 0;
    public static $jci_ProfilingRefreshHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ProfilingRefreshHelper) {
            return;
        }
        self::$jci_ProfilingRefreshHelper = true;
        self::$instance = (new \org\allbinary\canvas\ProfilingRefreshHelper())->jinit_ProfilingRefreshHelper_0();
    }

    public function initFields_ProfilingRefreshHelper() {
        $this->firstTime = true;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ProfilingRefreshHelper_0() {
        $this->jinit_AndroidGameStatistics_0();
        $this->initFields_ProfilingRefreshHelper();
        return $this;
    }
    public function initView_1($view) {
        parent::initView_1($view);
        $this->frameProcessingTimeElapsed = $this->getTimeDelayHelper_0()->getStartTime_0();
        $this->bestFrameProcessingTime = \java\lang\Integer::$MAX_VALUE;
        $this->worstFrameProcessingTime = 0;
    }
    public function nextFrame_0() {
        $this->frameProcessingTimeElapsed = \JR::lsub(\java\lang\System::currentTimeMillis_0(), $this->frameProcessingTimeElapsed);
        if (($this->firstTime != true)) {
            if (($this->frameProcessingTimeElapsed > $this->worstFrameProcessingTime)) {
                $this->worstFrameProcessingTime = \JR::i32($this->frameProcessingTimeElapsed);
            }
            if (($this->frameProcessingTimeElapsed < $this->bestFrameProcessingTime)) {
                $this->bestFrameProcessingTime = \JR::i32($this->frameProcessingTimeElapsed);
            }
        } else {
            $this->firstTime = false;
        }
        parent::nextFrame_0();
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(parent::toString_0())->append_1(' Worst: ')->appendint_1($this->worstFrameProcessingTime)->append_1(' Best: ')->appendint_1($this->bestFrameProcessingTime)->toString_0();
    }
}

\org\allbinary\canvas\ProfilingRefreshHelper::jclinit();

