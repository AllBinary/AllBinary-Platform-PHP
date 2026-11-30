<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class DemoGameBehavior extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_DemoGameBehavior = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DemoGameBehavior) {
            return;
        }
        self::$jci_DemoGameBehavior = true;
        self::$instance = (new \org\allbinary\game\displayable\canvas\DemoGameBehavior())->jinit_DemoGameBehavior_0();
    }

    public function initFields_DemoGameBehavior() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_DemoGameBehavior_0() {
        $this->jinit_Object_0();
        $this->initFields_DemoGameBehavior();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_0() {
    }
    public function pause_1($allBinaryGameCanvas) {
    }
    public function unPause_1($allBinaryGameCanvas) {
    }
    public function updateTouch_1($allBinaryGameCanvas) {
    }
    public function updateScreenButtonPaintable_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->setTouchPaintableP_1(\org\allbinary\graphics\paint\NullPaintable::getInstance_0());
    }
    public function setGameState_1($allBinaryGameCanvas) {
    }
    public function removeAllGameKeyInputListeners_1($allBinaryGameCanvas) {
    }
    public function updateEndGameProcessor_1($allBinaryGameCanvas) {
    }
    public function buildGame_1($allBinaryGameCanvas) {
    }
    public function run_1($allBinaryGameCanvas) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3(\JV::toString_0(\org\allbinary\game\GameTypeFactory::getInstance_0()->BOT), $this, $commonStrings->RUN);
    }
    public function setHighScore_6($abeClientInformation, $allBinaryGameCanvas, $name, $score, $autoSubmit, $isLast) {
    }
}

\org\allbinary\game\displayable\canvas\DemoGameBehavior::jclinit();

