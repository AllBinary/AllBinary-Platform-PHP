<?php
// Generated Code Do Not Modify
namespace org\allbinary\midlet;

class ProgressMidlet extends \org\allbinary\midlet\AllBinaryMidlet {
    public $abeClientInformation = null;
    public static $jci_ProgressMidlet = false;

    public static function jclinit() {
        if (self::$jci_ProgressMidlet) {
            return;
        }
        self::$jci_ProgressMidlet = true;
    }

    public function initFields_ProgressMidlet() {
        return $this;
    }
    public function jinit_ProgressMidlet_1($clientInformationFactory) {
        $this->jinit_AllBinaryMidlet_0();
        $this->initFields_ProgressMidlet();
        \org\allbinary\globals\Globals::getInstance_0()->init_2(\org\allbinary\TsUtil::getInstance_0()->getClassClassLoader_1($this), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->preInit_0();
        $this->abeClientInformation = $clientInformationFactory->getInstance_0();
        return $this;
    }
    public function preInit_0() {
    }
    public function exitProgress_1($isProgress) {
        $processor = \org\allbinary\midlet\MidletExitProcessorFactory::getInstance_0()->getExitInstance_1($this);
        try {
            $primaryThreadPool = \org\allbinary\thread\PrimaryThreadPool::getInstance_0();
            $runnable = (new \org\allbinary\midlet\ExitRunnable())->jinit_ExitRunnable_3($this, $processor, $isProgress);
            $primaryThreadPool->runTask_1($runnable);
        } catch (\Throwable $jxN72303) {
            $jcN72303 = \JR::caught($jxN72303);
            if (($jcN72303 instanceof \java\lang\Exception)) {
                $e = $jcN72303;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'exit', $e);
            try {
                $processor->process_0();
            } catch (\Throwable $jxN72536) {
                $jcN72536 = \JR::caught($jxN72536);
                if (($jcN72536 instanceof \java\lang\Exception)) {
                    $e2 = $jcN72536;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'exit', $e);
                } else {
                    throw $jxN72536;
                }
            }
            } else {
                throw $jxN72303;
            }
        }
    }
}

\org\allbinary\midlet\ProgressMidlet::jclinit();

