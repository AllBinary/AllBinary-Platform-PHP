<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class NullGameCanvas extends \org\allbinary\game\displayable\canvas\AllBinaryGameCanvas {
    public $runningNull = false;
    public static $jci_NullGameCanvas = false;
    public static $instance = null;
    public static $NO_GAME = 'No Background Game';
    public static $TYPE = 1;

    public static function jclinit() {
        if (self::$jci_NullGameCanvas) {
            return;
        }
        self::$jci_NullGameCanvas = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_NullGameCanvas() {
        $this->runningNull = true;
        return $this;
    }
    public static function createNull_0() {
        try {
            return (new \org\allbinary\game\displayable\canvas\NullGameCanvas())->jinit_NullGameCanvas_1(\org\allbinary\game\layer\AllBinaryGameLayerManager::getNullInstance_0());
        } catch (\Throwable $jxN83306) {
            $jcN83306 = \JR::caught($jxN83306);
            if (($jcN83306 instanceof \java\lang\Exception)) {
                $e = $jcN83306;
            \org\allbinary\logic\communication\log\LogUtil::getInstance_0()->put_4(\org\allbinary\string\CommonStrings::getInstance_0()->EXCEPTION, 'NullGameCanvas', \org\allbinary\string\CommonStrings::getInstance_0()->GET_INSTANCE, $e);
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
            } else {
                throw $jxN83306;
            }
        }
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = \org\allbinary\game\displayable\canvas\NullGameCanvas::createNull_0();
        }
        return self::$instance;
    }
    public static function createCanvas_1($gameLayerManager) {
        $nullGameCanvas = (new \org\allbinary\game\displayable\canvas\NullGameCanvas())->jinit_NullGameCanvas_1($gameLayerManager);
        $nullGameCanvas->setInitialized_1(true);
        $nullGameCanvas->setTitle_1(self::$NO_GAME);
        return $nullGameCanvas;
    }
    public function jinit_NullGameCanvas_1($gameLayerManager) {
        $this->jinit_AllBinaryGameCanvas_5(\javax\microedition\lcdui\NullCommandListener::$NULL_COMMAND_LISTENER, $gameLayerManager, \org\allbinary\game\score\NoHighScoresFactory::getInstance_0(), \org\allbinary\game\init\BasicBuildGameInitializerFactory::$NULL_BASE_BUILD_GMAE_INITIALIZER_FACTORY, false);
        $this->initFields_NullGameCanvas();
        parent::setWait_1(1200);
        return $this;
    }
    public function isGameOver_0() {
        return false;
    }
    public function setRunning_1($running) {
        $this->runningNull = $running;
    }
    public function isRunning_0() {
        return $this->runningNull;
    }
    public function pause_0() {
        $this->setPaused_1(true);
    }
    public function unPause_0() {
        $this->setPaused_1(false);
    }
    public function initCommands_1($cmdListener) {
        $this->removeAllCommands_0();
        $this->setCommandListener_1($cmdListener);
    }
    public function buildGameInit_1($isProgress) {
    }
    public function draw_1_Graphics($graphics) {
    }
    public function run_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START_RUNNABLE, $this, $this->commonStrings->RUN);
            $this->logUtil->putF_3($this->commonStrings->END_RUNNABLE, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN84728) {
            $jcN84728 = \JR::caught($jxN84728);
            if (($jcN84728 instanceof \java\lang\Exception)) {
                $e = $jcN84728;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN84728;
            }
        }
    }
    public function getType_0() {
        return self::$TYPE;
    }
    public function draw_1_GL($a1) {
        return parent::draw_1_GL($a1);
    }
    public function draw_1($a1) {
        if (\JR::isA($a1, 'Graphics')) {
            return $this->draw_1_Graphics($a1);
        }
        return $this->draw_1_GL($a1);
    }
}

\org\allbinary\game\displayable\canvas\NullGameCanvas::jclinit();

