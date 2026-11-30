<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\init;

class DefaultGameInitializationListener extends \java\lang\Object_ implements \org\allbinary\game\configuration\event\GameInitializedListenerInterface {
    public $logUtil = null;
    public $swtJOGLProcessor = null;
    public $firstTime = false;
    public static $jci_DefaultGameInitializationListener = false;

    public static function jclinit() {
        if (self::$jci_DefaultGameInitializationListener) {
            return;
        }
        self::$jci_DefaultGameInitializationListener = true;
    }

    public function initFields_DefaultGameInitializationListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->swtJOGLProcessor = \org\allbinary\graphics\threed\SWTJOGLProcessor::getInstance_0();
        $this->firstTime = true;
        return $this;
    }
    public function jinit_DefaultGameInitializationListener_0() {
        $this->jinit_Object_0();
        $this->initFields_DefaultGameInitializationListener();
        $gameInitializedEventHandler = \org\allbinary\game\configuration\event\GameInitializedEventHandler::getInstance_0();
        $gameInitializedEventHandler->removeAllListeners_0();
        $gameInitializedEventHandler->addListenerInterface_1($this);
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onGameInitialized_1($gameInitializedEvent) {
        $ON_GAME_INITIALIZED = 'onGameInitialized';
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            $this->logUtil->putF_3($commonStrings->START, $this, $ON_GAME_INITIALIZED);
            while ((!$this->swtJOGLProcessor->isHolderCreated_0())) {
                $this->logUtil->putF_3($commonStrings->UPDATE, $this, $ON_GAME_INITIALIZED);
                \java\lang\Thread::sleep_1(20);
            }
            \org\allbinary\game\resource\FeatureResourceInitializationUtil::getInstance_0()->init_1($gameInitializedEvent->getLevel_0());
            if ($this->firstTime) {
                $this->firstTime = false;
            } else {
                $this->swtJOGLProcessor->onSurfaceChanged_0();
            }
        } catch (\Throwable $jxN77361) {
            $jcN77361 = \JR::caught($jxN77361);
            if (($jcN77361 instanceof \java\lang\Exception)) {
                $e = $jcN77361;
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $ON_GAME_INITIALIZED, $e);
            } else {
                throw $jxN77361;
            }
        }
    }
}

\org\allbinary\game\init\DefaultGameInitializationListener::jclinit();

