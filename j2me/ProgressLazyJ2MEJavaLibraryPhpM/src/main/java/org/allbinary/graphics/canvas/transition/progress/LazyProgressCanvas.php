<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class LazyProgressCanvas extends \org\allbinary\graphics\canvas\transition\progress\ProgressCanvas {
    public static $jci_LazyProgressCanvas = false;

    public static function jclinit() {
        if (self::$jci_LazyProgressCanvas) {
            return;
        }
        self::$jci_LazyProgressCanvas = true;
    }

    public function initFields_LazyProgressCanvas() {
        return $this;
    }
    public function jinit_LazyProgressCanvas_3($title, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ProgressCanvas_3($title, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_LazyProgressCanvas();
        return $this;
    }
    public function start_0() {
        parent::start_0();
        $this->hasPainted = false;
    }
    public function end_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->END_METHOD_NAME);
            $this->endActual_0();
            $this->paintable = $this->GAUGE_PAINTABLE;
            \org\allbinary\image\ImageCacheFactory::getInstance_0()->runTask_0();
            \org\allbinary\image\ImageCacheFactory::getInstance_0()->progressEnded_0();
        } catch (\Throwable $jxN79026) {
            $jcN79026 = \JR::caught($jxN79026);
            if (($jcN79026 instanceof \java\lang\Exception)) {
                $e = $jcN79026;
            $this->logUtil->putF_3($this->commonStrings->EXCEPTION, $this, $this->commonStrings->END_METHOD_NAME);
            } else {
                throw $jxN79026;
            }
        }
    }
    public function inGame_0() {
        $this->inGameProcessor = \org\allbinary\canvas\Processor::getInstance_0();
    }
    public function endFromInitialLazyLoadingComplete_0() {
        parent::endFromInitialLazyLoadingComplete_0();
        $this->paintable = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
    }
    public function endIfPaintedSinceStart_0() {
        if (((\JR::same($this->paintable, $this->GAUGE_PAINTABLE)) && $this->hasPainted)) {
            $this->endFromInitialLazyLoadingComplete_0();
        }
    }
}

\org\allbinary\graphics\canvas\transition\progress\LazyProgressCanvas::jclinit();

