<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoresCanvasNoInputProcessorFactory extends \java\lang\Object_ implements \org\allbinary\game\score\HighScoresCanvasInputProcessorFactoryInterface {
    public static $jci_HighScoresCanvasNoInputProcessorFactory = false;

    public static function jclinit() {
        if (self::$jci_HighScoresCanvasNoInputProcessorFactory) {
            return;
        }
        self::$jci_HighScoresCanvasNoInputProcessorFactory = true;
    }

    public function initFields_HighScoresCanvasNoInputProcessorFactory() {
        return $this;
    }

    public function jinit_HighScoresCanvasNoInputProcessorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HighScoresCanvasNoInputProcessorFactory();
        return $this;
    }
    public function getInstance_1($highScoresCanvas) {
        return (new \org\allbinary\game\score\HighScoresCanvasInputProcessor())->jinit_HighScoresCanvasInputProcessor_1($highScoresCanvas);
    }
}

\org\allbinary\game\score\HighScoresCanvasNoInputProcessorFactory::jclinit();

