<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class TitleProgressBarPortionSetProgressRunnable extends \org\allbinary\graphics\canvas\transition\progress\ProgressRunnable {
    public $logUtil = null;
    public static $jci_TitleProgressBarPortionSetProgressRunnable = false;

    public static function jclinit() {
        if (self::$jci_TitleProgressBarPortionSetProgressRunnable) {
            return;
        }
        self::$jci_TitleProgressBarPortionSetProgressRunnable = true;
    }

    public function initFields_TitleProgressBarPortionSetProgressRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TitleProgressBarPortionSetProgressRunnable_2($midletActivity, $progressCanvas) {
        $this->jinit_ProgressRunnable_2($midletActivity, $progressCanvas);
        $this->initFields_TitleProgressBarPortionSetProgressRunnable();
        return $this;
    }
    public function run_0() {
        try {
            $progressCanvas = $this->progressCanvas;
            $this->midletActivity->onSetProgress_2(\JR::d2i((\JR::f32($this->progressCanvas->getValue_0() + \JR::f32(\JR::ddiv($this->progressCanvas->getMaxValue_0(), \JR::f32($progressCanvas->getPortion_0())))))), $this->progressCanvas->getText_0());
        } catch (\Throwable $jxN80439) {
            $jcN80439 = \JR::caught($jxN80439);
            if (($jcN80439 instanceof \java\lang\Exception)) {
                $e = $jcN80439;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN80439;
            }
        }
    }
}

\org\allbinary\graphics\canvas\transition\progress\TitleProgressBarPortionSetProgressRunnable::jclinit();

