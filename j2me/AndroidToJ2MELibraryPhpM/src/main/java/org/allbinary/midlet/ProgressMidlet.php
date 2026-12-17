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
        } catch (\Throwable $jxN72347) {
            $jcN72347 = \JR::caught($jxN72347);
            if (($jcN72347 instanceof \java\lang\Exception)) {
                $e = $jcN72347;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'exit', $e);
            try {
                $processor->process_0();
            } catch (\Throwable $jxN72580) {
                $jcN72580 = \JR::caught($jxN72580);
                if (($jcN72580 instanceof \java\lang\Exception)) {
                    $e2 = $jcN72580;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'exit', $e);
                } else {
                    throw $jxN72580;
                }
            }
            } else {
                throw $jxN72347;
            }
        }
    }
}

\org\allbinary\midlet\ProgressMidlet::jclinit();

