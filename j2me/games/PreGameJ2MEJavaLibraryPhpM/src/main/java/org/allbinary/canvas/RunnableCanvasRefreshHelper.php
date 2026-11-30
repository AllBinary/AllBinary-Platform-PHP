<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class RunnableCanvasRefreshHelper extends \org\allbinary\canvas\Processor {
    public $runnableCanvas = null;
    public static $jci_RunnableCanvasRefreshHelper = false;

    public static function jclinit() {
        if (self::$jci_RunnableCanvasRefreshHelper) {
            return;
        }
        self::$jci_RunnableCanvasRefreshHelper = true;
    }

    public function initFields_RunnableCanvasRefreshHelper() {
        return $this;
    }
    public function jinit_RunnableCanvasRefreshHelper_1($runnableCanvas) {
        $this->jinit_Processor_0();
        $this->initFields_RunnableCanvasRefreshHelper();
        $this->runnableCanvas = $runnableCanvas;
        return $this;
    }
    public function process_0() {
        $this->runnableCanvas->repaint_0();
    }
}

\org\allbinary\canvas\RunnableCanvasRefreshHelper::jclinit();

