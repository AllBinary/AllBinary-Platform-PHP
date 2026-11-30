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
        } catch (\Throwable $jxN71893) {
            $jcN71893 = \JR::caught($jxN71893);
            if (($jcN71893 instanceof \java\lang\Exception)) {
                $e = $jcN71893;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'exit', $e);
            try {
                $processor->process_0();
            } catch (\Throwable $jxN72108) {
                $jcN72108 = \JR::caught($jxN72108);
                if (($jcN72108 instanceof \java\lang\Exception)) {
                    $e2 = $jcN72108;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'exit', $e);
                } else {
                    throw $jxN72108;
                }
            }
            } else {
                throw $jxN71893;
            }
        }
    }
}

\org\allbinary\midlet\ProgressMidlet::jclinit();

