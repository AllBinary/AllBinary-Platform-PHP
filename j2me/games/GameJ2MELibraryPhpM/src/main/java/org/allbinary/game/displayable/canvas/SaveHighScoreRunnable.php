<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class SaveHighScoreRunnable extends \java\lang\Object_ implements \java\lang\Runnable {
    public $progressCanvas = null;
    public $isLast = false;
    public $textBox = null;
    public static $jci_SaveHighScoreRunnable = false;

    public static function jclinit() {
        if (self::$jci_SaveHighScoreRunnable) {
            return;
        }
        self::$jci_SaveHighScoreRunnable = true;
    }

    public function initFields_SaveHighScoreRunnable() {
        $this->progressCanvas = \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0();
        return $this;
    }
    public function jinit_SaveHighScoreRunnable_2($isLast, $textBox) {
        $this->jinit_Object_0();
        $this->initFields_SaveHighScoreRunnable();
        $this->isLast = $isLast;
        $this->textBox = $textBox;
        return $this;
    }
    public function run_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            if ($this->isLast) {
                $this->textBox->submit_0();
            } else {
                $this->textBox->saveHighScore_0();
            }
        } catch (\Throwable $jxN82651) {
            $jcN82651 = \JR::caught($jxN82651);
            if (($jcN82651 instanceof \java\lang\Exception)) {
                $e = $jcN82651;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $logUtil->put_4($commonStrings->EXCEPTION, $this, 'run', $e);
            $this->progressCanvas->end_0();
            } else {
                throw $jxN82651;
            }
        }
    }
}

\org\allbinary\game\displayable\canvas\SaveHighScoreRunnable::jclinit();

