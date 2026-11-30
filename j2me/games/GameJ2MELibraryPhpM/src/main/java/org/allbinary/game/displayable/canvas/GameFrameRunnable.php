<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameFrameRunnable extends \org\allbinary\game\displayable\canvas\GameRunnable {
    public $logUtil = null;
    public $gameTickDisplayInfoSingleton = null;
    public $allBinaryGameCanvas = null;
    public $gameTickTimeDelayHelper = null;
    public static $jci_GameFrameRunnable = false;

    public static function jclinit() {
        if (self::$jci_GameFrameRunnable) {
            return;
        }
        self::$jci_GameFrameRunnable = true;
    }

    public function initFields_GameFrameRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->gameTickDisplayInfoSingleton = \org\allbinary\graphics\displayable\GameTickDisplayInfoSingleton::getInstance_0();
        $this->gameTickTimeDelayHelper = \org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0();
        return $this;
    }
    public function jinit_GameFrameRunnable_1($allBinaryGameCanvas) {
        $this->jinit_GameRunnable_0();
        $this->initFields_GameFrameRunnable();
        $this->allBinaryGameCanvas = $allBinaryGameCanvas;
        return $this;
    }
    public function run_0() {
        try {
            $allBinaryGameCanvas = $this->allBinaryGameCanvas;
            $allBinaryGameCanvas->getLoopTimeHelperP_0()->setStartTime_1($this->gameTickTimeDelayHelper->setStartTime_0());
            $this->gameTickDisplayInfoSingleton->update_0();
            $allBinaryGameCanvas->processGame_0();
            if (((!$allBinaryGameCanvas->isRunning_0()) || $allBinaryGameCanvas->isPaused_0())) {
                $allBinaryGameCanvas->notifyDonePainting_0();
            }
        } catch (\Throwable $jxN81703) {
            $jcN81703 = \JR::caught($jxN81703);
            if (($jcN81703 instanceof \java\lang\Exception)) {
                $e = $jcN81703;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN81703;
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\GameFrameRunnable::jclinit();

