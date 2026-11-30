<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class DemoRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $logUtil = null;
    public $commonStrings = null;
    public $demoGameMidlet = null;
    public $startDemoGameMidletEvent = null;
    public static $jci_DemoRunnable = false;

    public static function jclinit() {
        if (self::$jci_DemoRunnable) {
            return;
        }
        self::$jci_DemoRunnable = true;
    }

    public function initFields_DemoRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_DemoRunnable_1($demoGameMidlet) {
        $this->jinit_Object_0();
        $this->initFields_DemoRunnable();
        $this->demoGameMidlet = $demoGameMidlet;
        $this->startDemoGameMidletEvent = (new \org\allbinary\game\midlet\DemoGameMidletEvent())->jinit_DemoGameMidletEvent_2($this->demoGameMidlet, \org\allbinary\game\midlet\DemoGameMidletStateFactory::getInstance_0()->START_DEMO);
        return $this;
    }
    public function run_0() {
        try {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->append_1('GameCanvasRunnableInterface')->toString_0(), $this, $this->commonStrings->RUN);
            $this->demoGameMidlet->commandAction_2(\org\allbinary\graphics\displayable\command\MyCommandsFactory::getInstance_0()->SET_DISPLAYABLE, \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0());
            $this->demoGameMidlet->setGameCanvasRunnableInterface_1($this->demoGameMidlet->createDemoGameCanvasRunnableInterface_0());
            $this->demoGameMidlet->demoSetup_0();
            \org\allbinary\game\midlet\DemoGameMidletEventHandler::getInstance_0()->fireEvent_1($this->startDemoGameMidletEvent);
            $this->demoGameMidlet->startGameCanvasRunnableInterface_0();
            $this->demoGameMidlet->postDemoSetup_0();
            $this->logUtil->putF_3($this->commonStrings->END_RUNNABLE, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN77248) {
            $jcN77248 = \JR::caught($jxN77248);
            if (($jcN77248 instanceof \java\lang\Exception)) {
                $e = $jcN77248;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN77248;
            }
        }
    }
}

\org\allbinary\game\midlet\DemoRunnable::jclinit();

