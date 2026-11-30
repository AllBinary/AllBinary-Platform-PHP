<?php
// Generated Code Do Not Modify
namespace org\allbinary\midlet;

class ProgressMidlet extends \org\allbinary\midlet\AllBinaryMidlet {
    public $logUtil = null;
    public $abeClientInformation = null;
    public static $jci_ProgressMidlet = false;

    public static function jclinit() {
        if (self::$jci_ProgressMidlet) {
            return;
        }
        self::$jci_ProgressMidlet = true;
    }

    public function initFields_ProgressMidlet() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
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
        } catch (\Throwable $jxN72723) {
            $jcN72723 = \JR::caught($jxN72723);
            if (($jcN72723 instanceof \java\lang\Exception)) {
                $e = $jcN72723;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'exit', $e);
            try {
                $processor->process_0();
            } catch (\Throwable $jxN72938) {
                $jcN72938 = \JR::caught($jxN72938);
                if (($jcN72938 instanceof \java\lang\Exception)) {
                    $e2 = $jcN72938;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'exit', $e);
                } else {
                    throw $jxN72938;
                }
            }
            } else {
                throw $jxN72723;
            }
        }
    }
}

\org\allbinary\midlet\ProgressMidlet::jclinit();

