<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class InitGameProcessor extends \org\allbinary\canvas\Processor {
    public $gameCanvas = null;
    public static $jci_InitGameProcessor = false;

    public static function jclinit() {
        if (self::$jci_InitGameProcessor) {
            return;
        }
        self::$jci_InitGameProcessor = true;
    }

    public function initFields_InitGameProcessor() {
        return $this;
    }
    public function jinit_InitGameProcessor_1($gameCanvas) {
        $this->jinit_Processor_0();
        $this->initFields_InitGameProcessor();
        $this->gameCanvas = $gameCanvas;
        return $this;
    }
    public function process_0() {
        if (\org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0()->isInGame_0()) {
            $this->gameCanvas->setProcessGameProcessorInit_0();
        }
    }
}

\org\allbinary\game\displayable\canvas\InitGameProcessor::jclinit();

