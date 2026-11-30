<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoresCanvasChangeLevelInputProcessorFactory extends \java\lang\Object_ implements \org\allbinary\game\score\HighScoresCanvasInputProcessorFactoryInterface {
    public static $jci_HighScoresCanvasChangeLevelInputProcessorFactory = false;

    public static function jclinit() {
        if (self::$jci_HighScoresCanvasChangeLevelInputProcessorFactory) {
            return;
        }
        self::$jci_HighScoresCanvasChangeLevelInputProcessorFactory = true;
    }

    public function initFields_HighScoresCanvasChangeLevelInputProcessorFactory() {
        return $this;
    }

    public function jinit_HighScoresCanvasChangeLevelInputProcessorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HighScoresCanvasChangeLevelInputProcessorFactory();
        return $this;
    }
    public function getInstance_1($highScoresCanvas) {
        return (new \org\allbinary\game\score\HighScoresCanvasLevelChangeInputProcessor())->jinit_HighScoresCanvasLevelChangeInputProcessor_1($highScoresCanvas);
    }
}

\org\allbinary\game\score\HighScoresCanvasChangeLevelInputProcessorFactory::jclinit();

