<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class AllBinaryMediaManager extends \java\lang\Object_ {
    public static $jci_AllBinaryMediaManager = false;
    public static $THIS = 'AllBinaryMediaManagerPC';
    public static $CREATE_PLAYER = 'createPlayer';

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
        \org\allbinary\graphics\canvas\transition\progress\ProgressCanvasFactory::getInstance_0()->addNormalPortion_2(50, 'Media Manager');
        (new \org\allbinary\media\audio\Sounds())->jinit_Sounds_1($soundsFactoryInterface)->init_0();
    }
    public static function shutdown_1($soundsFactoryInterface) {
        (new \org\allbinary\media\audio\Sounds())->jinit_Sounds_1($soundsFactoryInterface)->stopAll_0();
        (new \org\allbinary\media\audio\Sounds())->jinit_Sounds_1($soundsFactoryInterface)->closeAll_0();
        \org\allbinary\TsUtil::getInstance_0()->gc_0();
    }
    public static function createPlayer_1($resource) {
        if (((($resource !== null) && (\javax\microedition\media\Manager::$TONE_DEVICE_LOCATOR !== null)) && \JS::startsWith_1($resource, \javax\microedition\media\Manager::$TONE_DEVICE_LOCATOR))) {
            return \org\allbinary\media\audio\AllBinaryMediaManager::createPlayerFromInputStream_2((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY), \org\allbinary\audio\AudioContentTypeDataFactory::getInstance_0()->MIME_AUDIO_TONE->getName_0());
        } else if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0()->SOUND)) {
            try {
                $inputStream = \org\allbinary\data\resource\ResourceUtil::getInstance_0()->getResourceAsStream_1($resource);
                $bufferedInputStream = (new \java\io\BufferedInputStream())->jinit_BufferedInputStream_1($inputStream);
                return (new \org\allbinary\media\audio\PCClipWavPlayer())->jinit_PCClipWavPlayer_1($bufferedInputStream);
            } catch (\Throwable $jxN77140) {
                $jcN77140 = \JR::caught($jxN77140);
                if (($jcN77140 instanceof \java\lang\Exception)) {
                    $e = $jcN77140;
                $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
                $commonString = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonString->EXCEPTION, self::$THIS, self::$CREATE_PLAYER, $e);
                return \org\allbinary\media\audio\NoPlayer::$NO_PLAYER;
                } else {
                    throw $jxN77140;
                }
            }
        } else {
            return \org\allbinary\media\audio\NoPlayer::$NO_PLAYER;
        }
    }
    public static function createPlayerFromInputStream_2($stream, $type) {
        throw \JR::t((new \javax\microedition\media\MediaException())->jinit_MediaException_1('No Impl'));
    }
    public static function playTone_3($frequency, $time, $volume) {
        throw \JR::t((new \javax\microedition\media\MediaException())->jinit_MediaException_1('No Impl'));
    }
    public static function isInitialized_0() {
        return true;
    }
}

\org\allbinary\media\audio\AllBinaryMediaManager::jclinit();

