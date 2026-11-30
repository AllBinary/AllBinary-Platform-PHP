<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class AllBinaryMediaManager extends \java\lang\Object_ {
    public static $jci_AllBinaryMediaManager = false;
    public static $THIS = 'AllBinaryMediaManagerAndroid';
    public static $mostUsedTotal = 0;

    public static function jclinit() {
        if (self::$jci_AllBinaryMediaManager) {
            return;
        }
        self::$jci_AllBinaryMediaManager = true;
    }

    public function initFields_AllBinaryMediaManager() {
        return $this;
    }
    public function jinit_AllBinaryMediaManager_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryMediaManager();
        return $this;
    }
    public static function isMuted_0() {
        return false;
    }
    public static function setMuted_1($aMuted) {
    }
    public static function update_0() {
        return true;
    }
    public static function init_1($soundsFactoryInterface) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonString = \org\allbinary\string\CommonStrings::getInstance_0();
        $logUtil->putF_3($commonString->START, self::$THIS, $commonString->INIT);
        \org\allbinary\media\audio\AllBinaryMediaManager::shutdown_1($soundsFactoryInterface);
        \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0()->addNormalPortion_2(50, 'Media Manager');
        \org\allbinary\TsUtil::getInstance_0()->gc_0();
        (new \org\allbinary\media\audio\Sounds())->jinit_Sounds_1($soundsFactoryInterface)->init_0();
        $logUtil->putF_3($commonString->END, self::$THIS, $commonString->INIT);
    }
    public static function shutdown_1($soundsFactoryInterface) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonString = \org\allbinary\string\CommonStrings::getInstance_0();
        $logUtil->putF_3($commonString->START, self::$THIS, 'shutdown');
        if ($soundsFactoryInterface->isInitialized_0()) {
            (new \org\allbinary\media\audio\Sounds())->jinit_Sounds_1($soundsFactoryInterface)->stopAll_0();
            $soundInterfaceArray = $soundsFactoryInterface->getSoundInterfaceArray_0();
            $player = null;
            $player2 = null;
            $androidMediaPlayerWrapper = null;
            $i = 0;
            for (; ($i < \count($soundInterfaceArray)); $i = \JR::i32($i + 1)) {
                if (($soundInterfaceArray[$i] !== null)) {
                    $player = $soundInterfaceArray[$i]->getPlayerP_0();
                    if (($player !== null)) {
                        $player2 = ($player)->getPlayerP_0();
                        if (($player2 instanceof \org\allbinary\media\audio\AndroidMediaPlayerWrapper)) {
                            $androidMediaPlayerWrapper = $player2;
                            \org\allbinary\media\audio\MediaPlayerUtil::getInstance_0()->waitForMediaPlayer_1($androidMediaPlayerWrapper->getMediaPlayer_0());
                        } else {
                            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Unknown Property Player: ' . \JR::s(\JR::getClass($player)->getName_0()))));
                        }
                    }
                }
            }
            (new \org\allbinary\media\audio\Sounds())->jinit_Sounds_1($soundsFactoryInterface)->closeAll_0();
            \org\allbinary\TsUtil::getInstance_0()->gc_0();
            $soundsFactoryInterface->setInitialized_1(false);
            self::$mostUsedTotal = 0;
        }
        $logUtil->putF_3($commonString->START, self::$THIS, 'shutdown');
    }
    public static function createPlayer_1($resource) {
        self::$mostUsedTotal = \JR::i32(self::$mostUsedTotal + 1);
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0()->SOUND)) {
            try {
                return (new \org\allbinary\media\audio\AndroidMediaPlayerWrapper())->jinit_AndroidMediaPlayerWrapper_1($resource);
            } catch (\Throwable $jxN77139) {
                $jcN77139 = \JR::caught($jxN77139);
                if (($jcN77139 instanceof \java\lang\Exception)) {
                    $e = $jcN77139;
                $logUtil->put_4((('Could not create AndroidMediaPlayerWrapper using NoPlayer at ' . \JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->TOTAL_LABEL)) . (self::$mostUsedTotal)), self::$THIS, 'createPlayer', $e);
                return \org\allbinary\media\audio\NoPlayer::$NO_PLAYER;
                } else {
                    throw $jxN77139;
                }
            }
        } else {
            return \org\allbinary\media\audio\NoPlayer::$NO_PLAYER;
        }
    }
    public static function createPlayerFromInputStream_2($stream, $type) {
        throw \JR::t((new \javax\microedition\media\MediaException())->jinit_MediaException_1('No Input Stream Player'));
    }
    public static function playTone_3($frequency, $time, $volume) {
        throw \JR::t((new \javax\microedition\media\MediaException())->jinit_MediaException_1('No Tone Player'));
    }
    public static function isInitialized_0() {
        return true;
    }
}

\org\allbinary\media\audio\AllBinaryMediaManager::jclinit();

