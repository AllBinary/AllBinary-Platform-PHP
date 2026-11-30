<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class CreateGameRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $logUtil = null;
    public $commonStrings = null;
    public $demoGameMidlet = null;
    public $hashtable = null;
    public $startGameMidletEvent = null;
    public static $jci_CreateGameRunnable = false;

    public static function jclinit() {
        if (self::$jci_CreateGameRunnable) {
            return;
        }
        self::$jci_CreateGameRunnable = true;
    }

    public function initFields_CreateGameRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_CreateGameRunnable_2($demoGameMidlet, $hashtable) {
        $this->jinit_Object_0();
        $this->initFields_CreateGameRunnable();
        $this->demoGameMidlet = $demoGameMidlet;
        $this->hashtable = $hashtable;
        $this->startGameMidletEvent = (new \org\allbinary\game\midlet\DemoGameMidletEvent())->jinit_DemoGameMidletEvent_2($this, \org\allbinary\game\midlet\DemoGameMidletStateFactory::getInstance_0()->START_GAME);
        return $this;
    }
    public function run_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START_RUNNABLE, $this, $this->commonStrings->RUN);
            $progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
            $this->demoGameMidlet->commandAction_2(\org\allbinary\graphics\displayable\command\MyCommandsFactory::getInstance_0()->SET_DISPLAYABLE, $progressCanvas);
            $this->demoGameMidlet->stopGameCanvasRunnableInterface_0();
            $this->demoGameMidlet->setGameCanvasRunnableInterface_1($this->demoGameMidlet->createGameCanvasRunnableInterface_0());
            $this->demoGameMidlet->getGameCanvasRunnableInterface_0()->setLoadStateHashtable_1($this->hashtable);
            $this->demoGameMidlet->startGameCanvasRunnableInterface_0();
            \org\allbinary\game\midlet\DemoGameMidletEventHandler::getInstance_0()->fireEvent_1($this->startGameMidletEvent);
            $this->logUtil->putF_3($this->commonStrings->END_RUNNABLE, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN84069) {
            $jcN84069 = \JR::caught($jxN84069);
            if (($jcN84069 instanceof \java\lang\Exception)) {
                $e = $jcN84069;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN84069;
            }
        }
    }
}

\org\allbinary\game\midlet\CreateGameRunnable::jclinit();

