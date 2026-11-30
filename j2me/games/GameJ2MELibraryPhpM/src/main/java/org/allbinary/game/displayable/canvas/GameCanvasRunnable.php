<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameCanvasRunnable extends \org\allbinary\game\displayable\canvas\GameRunnable {
    public $logUtil = null;
    public $gameTickDisplayInfoSingleton = null;
    public $allBinaryGameCanvas = null;
    public $gameTickTimeDelayHelper = null;
    public static $jci_GameCanvasRunnable = false;

    public static function jclinit() {
        if (self::$jci_GameCanvasRunnable) {
            return;
        }
        self::$jci_GameCanvasRunnable = true;
    }

    public function initFields_GameCanvasRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->gameTickDisplayInfoSingleton = \org\allbinary\graphics\displayable\GameTickDisplayInfoSingleton::getInstance_0();
        $this->gameTickTimeDelayHelper = \org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0();
        return $this;
    }
    public function jinit_GameCanvasRunnable_1($allBinaryGameCanvas) {
        $this->jinit_GameRunnable_0();
        $this->initFields_GameCanvasRunnable();
        $this->allBinaryGameCanvas = $allBinaryGameCanvas;
        return $this;
    }
    public function run_0() {
        try {
            $this->allBinaryGameCanvas->getLoopTimeHelperP_0()->setStartTime_1($this->gameTickTimeDelayHelper->setStartTime_0());
            $this->gameTickDisplayInfoSingleton->update_0();
            $this->allBinaryGameCanvas->processGame_0();
        } catch (\Throwable $jxN81666) {
            $jcN81666 = \JR::caught($jxN81666);
            if (($jcN81666 instanceof \java\lang\Exception)) {
                $e = $jcN81666;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN81666;
            }
        }
    }
    public function processLoopSleep_0() {
        $this->allBinaryGameCanvas->processLoopSleep_0();
    }
}

\org\allbinary\game\displayable\canvas\GameCanvasRunnable::jclinit();

