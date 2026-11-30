<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable;

class RepaintRunnable extends \org\allbinary\thread\ARunnable {
    public $canvas = null;
    public static $jci_RepaintRunnable = false;

    public static function jclinit() {
        if (self::$jci_RepaintRunnable) {
            return;
        }
        self::$jci_RepaintRunnable = true;
    }

    public function initFields_RepaintRunnable() {
        return $this;
    }
    public function jinit_RepaintRunnable_1($canvas) {
        $this->jinit_ARunnable_0();
        $this->initFields_RepaintRunnable();
        $this->canvas = $canvas;
        return $this;
    }
    public function run_0() {
        try {
            $this->canvas->repaint_0();
            \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->process_0();
        } catch (\Throwable $jxN74552) {
            $jcN74552 = \JR::caught($jxN74552);
            if (($jcN74552 instanceof \java\lang\Exception)) {
                $e = $jcN74552;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN74552;
            }
        }
    }
}

\org\allbinary\game\displayable\RepaintRunnable::jclinit();

