<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class StartIntermissionProcessor extends \org\allbinary\canvas\Processor {
    public $logUtil = null;
    public $commonStrings = null;
    public $gameCanvas = null;
    public $WAIT = 0;
    public static $jci_StartIntermissionProcessor = false;

    public static function jclinit() {
        if (self::$jci_StartIntermissionProcessor) {
            return;
        }
        self::$jci_StartIntermissionProcessor = true;
    }

    public function initFields_StartIntermissionProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->WAIT = 5000;
        return $this;
    }
    public function jinit_StartIntermissionProcessor_1($gameCanvas) {
        $this->jinit_Processor_0();
        $this->initFields_StartIntermissionProcessor();
        $this->gameCanvas = $gameCanvas;
        return $this;
    }
    public function process_0() {
        if ($this->gameCanvas->getStartIntermissionInterface_0()->getTimeDelayHelper_0()->isElapsedTNT_1($this->WAIT)) {
            $this->logUtil->putF_3('Intermission End', $this, $this->commonStrings->PROCESS);
            $this->gameCanvas->getStartIntermissionInterface_0()->setEnabled_1(false);
        }
    }
}

\org\allbinary\game\displayable\canvas\StartIntermissionProcessor::jclinit();

