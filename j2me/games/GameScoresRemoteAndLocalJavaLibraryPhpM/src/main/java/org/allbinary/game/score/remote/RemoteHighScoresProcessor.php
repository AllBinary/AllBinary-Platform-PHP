<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score\remote;

class RemoteHighScoresProcessor extends \java\lang\Object_ implements \org\allbinary\game\score\remote\RemoteHighScoresProcessorInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $noCrypt = null;
    public static $jci_RemoteHighScoresProcessor = false;

    public static function jclinit() {
        if (self::$jci_RemoteHighScoresProcessor) {
            return;
        }
        self::$jci_RemoteHighScoresProcessor = true;
    }

    public function initFields_RemoteHighScoresProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->noCrypt = (new \org\allbinary\logic\system\security\crypt\jcehelper\NoCrypt())->jinit_NoCrypt_0();
        return $this;
    }
    public function jinit_RemoteHighScoresProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_RemoteHighScoresProcessor();
        return $this;
    }
    public function process_3($remoteHighScores, $abeClientInformation, $gameInfo) {
        $this->logUtil->putF_3('Begin Remote HighScores Retrieval', $this, $this->commonStrings->PROCESS);
        $gameInfoData = \org\allbinary\game\GameInfoData::getInstance_0();
        $hashtable = $abeClientInformation->toHashtable_0();
        \org\allbinary\util\HashtableUtil::getInstance_0()->putAll_2($gameInfo->toHashtable_0(), $hashtable);
        $hashtable->put_2($gameInfoData->SOFTWARE_INFORMATION, \JV::toString_0($remoteHighScores->getSoftwareInformation_0()));
        $hashtable->put_2($remoteHighScores->ASCENDING, \JV::toString_0($remoteHighScores->getAscending_0()));
        $displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $hashtable->put_2($displayInfoSingleton->ORIENTATION, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->toStringb_1($displayInfoSingleton->isPortrait_0()));
        $hashtable->put_2(\org\allbinary\game\score\remote\RemoteHighScoresData::getInstance_0()->GAME_CONFIGURATION, \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->toString_0());
        if (\org\allbinary\logic\communication\xmlrpc\XmlRpcAbeClient::$isOnline) {
            $resultHashtable = (new \org\allbinary\game\score\remote\XmlRpcRemoteHighScoresClient())->jinit_XmlRpcRemoteHighScoresClient_3($abeClientInformation, 'highscoresservicessl.php', 'HighScoresService.process')->get_2($hashtable, $this->noCrypt);
            $remoteHighScores->update_1($resultHashtable);
        }
    }
}

\org\allbinary\game\score\remote\RemoteHighScoresProcessor::jclinit();

