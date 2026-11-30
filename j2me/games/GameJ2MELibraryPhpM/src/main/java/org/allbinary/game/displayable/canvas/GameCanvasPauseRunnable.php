<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GameCanvasPauseRunnable extends \org\allbinary\game\displayable\canvas\GameRunnable {
    public $logUtil = null;
    public $allBinaryGameCanvas = null;
    public static $jci_GameCanvasPauseRunnable = false;

    public static function jclinit() {
        if (self::$jci_GameCanvasPauseRunnable) {
            return;
        }
        self::$jci_GameCanvasPauseRunnable = true;
    }

    public function initFields_GameCanvasPauseRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GameCanvasPauseRunnable_1($allBinaryGameCanvas) {
        $this->jinit_GameRunnable_0();
        $this->initFields_GameCanvasPauseRunnable();
        $this->allBinaryGameCanvas = $allBinaryGameCanvas;
        return $this;
    }
    public function run_0() {
    }
    public function processLoopSleep_0() {
        try {
            $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
            $isOpenGL = $features->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL);
            if ($isOpenGL) {
                $this->allBinaryGameCanvas->processSleep_0();
            }
        } catch (\Throwable $jxN81823) {
            $jcN81823 = \JR::caught($jxN81823);
            if (($jcN81823 instanceof \java\lang\Exception)) {
                $e = $jcN81823;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN81823;
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\GameCanvasPauseRunnable::jclinit();

