<?php
// Generated Code Do Not Modify
namespace org\allbinary\midlet;

class ExitRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $logUtil = null;
    public $commonStrings = null;
    public $midlet = null;
    public $processor = null;
    public $isProgress = false;
    public static $jci_ExitRunnable = false;

    public static function jclinit() {
        if (self::$jci_ExitRunnable) {
            return;
        }
        self::$jci_ExitRunnable = true;
    }

    public function initFields_ExitRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_ExitRunnable_3($midlet, $processor, $isProgress) {
        $this->jinit_Object_0();
        $this->initFields_ExitRunnable();
        $this->midlet = $midlet;
        $this->isProgress = $isProgress;
        $this->processor = $processor;
        return $this;
    }
    public function run_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START_RUNNABLE, $this, $this->commonStrings->RUN);
            $this->midlet->destroyAppInRunnable_2(false, $this->isProgress);
            $this->midlet->setDisplay_1(\javax\microedition\lcdui\NullCanvas::$NULL_CANVAS);
            $this->midlet->notifyDestroyed_0();
            $this->logUtil->putF_3($this->commonStrings->END_RUNNABLE, $this, $this->commonStrings->RUN);
            $this->processor->process_0();
        } catch (\Throwable $jxN75483) {
            $jcN75483 = \JR::caught($jxN75483);
            if (($jcN75483 instanceof \java\lang\Exception)) {
                $e = $jcN75483;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            try {
                $this->processor->process_0();
            } catch (\Throwable $jxN75849) {
                $jcN75849 = \JR::caught($jxN75849);
                if (($jcN75849 instanceof \java\lang\Exception)) {
                    $e2 = $jcN75849;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
                } else {
                    throw $jxN75849;
                }
            }
            } else {
                throw $jxN75483;
            }
        }
    }
}

\org\allbinary\midlet\ExitRunnable::jclinit();

