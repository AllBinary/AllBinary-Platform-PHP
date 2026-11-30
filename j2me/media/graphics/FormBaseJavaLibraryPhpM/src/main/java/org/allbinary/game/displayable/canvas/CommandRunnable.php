<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class CommandRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $logUtil = null;
    public $commonStrings = null;
    public $commandFormInputProcessor = null;
    public $command = null;
    public static $jci_CommandRunnable = false;

    public static function jclinit() {
        if (self::$jci_CommandRunnable) {
            return;
        }
        self::$jci_CommandRunnable = true;
    }

    public function initFields_CommandRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_CommandRunnable_2($commandFormInputProcessor, $command) {
        $this->jinit_Object_0();
        $this->initFields_CommandRunnable();
        $this->commandFormInputProcessor = $commandFormInputProcessor;
        $this->command = $command;
        return $this;
    }
    public function run_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START_RUNNABLE, $this, $this->commonStrings->RUN);
            $canvas = $this->commandFormInputProcessor->getCanvas_0();
            $commandListener = $canvas->getCustomCommandListener_0();
            $commandListener->commandAction_2($this->command, $canvas);
            $this->logUtil->putF_3($this->commonStrings->END_RUNNABLE, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN78266) {
            $jcN78266 = \JR::caught($jxN78266);
            if (($jcN78266 instanceof \java\lang\Exception)) {
                $e = $jcN78266;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN78266;
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\CommandRunnable::jclinit();

