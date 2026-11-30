<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class BaseGameBehavior extends \org\allbinary\game\displayable\canvas\DemoGameBehavior {
    public static $jci_BaseGameBehavior = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_BaseGameBehavior) {
            return;
        }
        self::$jci_BaseGameBehavior = true;
        self::$instanceC = (new \org\allbinary\game\displayable\canvas\BaseGameBehavior())->jinit_BaseGameBehavior_0();
    }

    public function initFields_BaseGameBehavior() {
        return $this;
    }

    public function jinit_BaseGameBehavior_0() {
        $this->jinit_DemoGameBehavior_0();
        $this->initFields_BaseGameBehavior();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function init_0() {
        $gameAdState = \org\allbinary\business\advertisement\GameAdStateFactory::getInstance_0()->getCurrentInstance_0();
        $gameAdState->playingAdState_0();
    }
    public function pause_1($allBinaryGameCanvas) {
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        if ($features->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL_AS_GAME_THREAD)) {
            $currentDisplayableFactory = \org\allbinary\graphics\opengles\CurrentDisplayableFactory::getInstance_0();
            $currentDisplayableFactory->setRunnable_1($allBinaryGameCanvas->gamePauseRunnable);
        }
    }
    public function unPause_1($allBinaryGameCanvas) {
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL_AS_GAME_THREAD)) {
            $currentDisplayableFactory = \org\allbinary\graphics\opengles\CurrentDisplayableFactory::getInstance_0();
            $currentDisplayableFactory->setRunnable_1($allBinaryGameCanvas->gameRunnable);
            $currentDisplayableFactory->setDisplayable_1($allBinaryGameCanvas);
        }
    }
    public function updateTouch_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->updateTouch2_0();
    }
    public function updateScreenButtonPaintable_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->updateScreenButtonPaintable2_0();
    }
    public function setGameState_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->updateGameState_0();
    }
    public function removeAllGameKeyInputListeners_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->removeAllGameKeyInputListeners2_0();
    }
    public function updateEndGameProcessor_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->updateEndGameProcessor2_0();
    }
    public function buildGame_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->buildGame2_0();
    }
    public function run_1($allBinaryGameCanvas) {
        $allBinaryGameCanvas->run2_0();
    }
    public function setHighScore_6($abeClientInformation, $allBinaryGameCanvas, $name, $score, $autoSubmit, $isLast) {
        $allBinaryGameCanvas->setHighScore2_5($abeClientInformation, $name, $score, $autoSubmit, $isLast);
    }
}

\org\allbinary\game\displayable\canvas\BaseGameBehavior::jclinit();

