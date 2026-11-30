<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class DemoGameStartupRunnable extends \org\allbinary\thread\ABRunnable {
    public $logUtil = null;
    public $demoCanvas = null;
    public static $jci_DemoGameStartupRunnable = false;
    public static $TYPE = 4;

    public static function jclinit() {
        if (self::$jci_DemoGameStartupRunnable) {
            return;
        }
        self::$jci_DemoGameStartupRunnable = true;
    }

    public function initFields_DemoGameStartupRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_DemoGameStartupRunnable_1($demoCanvas) {
        $this->jinit_ABRunnable_0();
        $this->initFields_DemoGameStartupRunnable();
        $this->demoCanvas = $demoCanvas;
        return $this;
    }
    public function run_0() {
        try {
            $this->setRunning_1(true);
            $this->demoCanvas->stopGameDemo_0();
            $this->demoCanvas->create_0();
            $this->demoCanvas->start_0();
            $this->setRunning_1(false);
        } catch (\Throwable $jxN81943) {
            $jcN81943 = \JR::caught($jxN81943);
            if (($jcN81943 instanceof \java\lang\Exception)) {
                $e = $jcN81943;
            $this->setRunning_1(false);
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN81943;
            }
        }
    }
    public function getType_0() {
        return self::$TYPE;
    }
}

\org\allbinary\game\displayable\canvas\DemoGameStartupRunnable::jclinit();

