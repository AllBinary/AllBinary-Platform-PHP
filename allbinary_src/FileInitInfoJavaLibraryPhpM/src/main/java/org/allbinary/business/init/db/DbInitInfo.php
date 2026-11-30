<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init\db;

class DbInitInfo extends \org\allbinary\business\init\db\DbConnectionInfo {
    public $commonStrings = null;
    public $directory = null;
    public $httpData = null;
    public $GET_URL = null;
    public $PACKAGE = null;
    public $initFileName = null;
    public $hasRead = false;
    public static $jci_DbInitInfo = false;

    public static function jclinit() {
        if (self::$jci_DbInitInfo) {
            return;
        }
        self::$jci_DbInitInfo = true;
    }

    public function initFields_DbInitInfo() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->directory = \org\allbinary\logic\io\file\directory\Directory::getInstance_0();
        $this->httpData = \org\allbinary\logic\communication\http\HttpData::getInstance_0();
        $this->GET_URL = 'getUrl';
        $this->PACKAGE = \org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->DBINITPATH;
        $this->hasRead = false;
        return $this;
    }
    public function jinit_DbInitInfo_2($initFileName, $read) {
        $this->jinit_DbConnectionInfo_0();
        $this->initFields_DbInitInfo();
        $this->initFileName = $initFileName;
        if ($read) {
            $this->updateIfNeeded_0();
        } else {
            $this->setHasRead_1(true);
        }
        return $this;
    }
    public function getUrl_0() {
        $url = parent::getUrl_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADER)) {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((\JR::s($this->httpData->URL_LABEL) . \JR::s($url)), $this, $this->GET_URL);
        }
        return $url;
    }
    public function write_0() {
        $PATH = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . \JR::s($this->PACKAGE)), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->directory->create_1($PATH);
        $FILEABPATH = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . \JR::s($this->PACKAGE)), $this->initFileName);
        try {
            $newFile = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($FILEABPATH);
            $newFile->createNewFile_0();
            $dataOutputStream = \org\allbinary\logic\io\DataOutputStreamFactory::getInstance_0()->getInstanceForAbFile_1($newFile);
            try {
                $cryptedJdbcDriver = \JV::getBytes_0((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(1)->encrypt_1($this->getJdbcDriver_0()));
                $cryptedName = \JV::getBytes_0((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(2)->encrypt_1($this->getName_0()));
                $cryptedUserName = \JV::getBytes_0((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(3)->encrypt_1($this->getUserName_0()));
                $cryptedPassword = \JV::getBytes_0((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(4)->encrypt_1($this->getPassword_0()));
                $cryptedSchema = \JV::getBytes_0((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(5)->encrypt_1($this->getSchema_0()));
                $cryptedServer = \JV::getBytes_0((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(6)->encrypt_1($this->getServer_0()));
                $cryptedPort = \JV::getBytes_0((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(7)->encrypt_1($this->getPort_0()));
                $dataOutputStream->writeUTF_1(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::encode_1($cryptedJdbcDriver));
                $dataOutputStream->writeUTF_1(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::encode_1($cryptedName));
                $dataOutputStream->writeUTF_1(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::encode_1($cryptedUserName));
                $dataOutputStream->writeUTF_1(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::encode_1($cryptedPassword));
                $dataOutputStream->writeUTF_1(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::encode_1($cryptedSchema));
                $dataOutputStream->writeUTF_1(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::encode_1($cryptedServer));
                $dataOutputStream->writeUTF_1(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::encode_1($cryptedPort));
                $this->hasRead = false;
            } finally {
                \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($dataOutputStream);
            }
        } catch (\Throwable $jxN73542) {
            $jcN73542 = \JR::caught($jxN73542);
            if (($jcN73542 instanceof \java\lang\Exception)) {
                $e = $jcN73542;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4(('Failed Write: ' . \JR::s($FILEABPATH->toString_0())), $this, 'write', $e);
            }
            } else {
                throw $jxN73542;
            }
        }
    }
    public function load_0() {
        $FILEABPATH = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . \JR::s($this->PACKAGE)), $this->initFileName);
        try {
            $file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($FILEABPATH);
            if ($file->isFile_0()) {
                $iFile = \org\allbinary\logic\io\AbFileInputStream::createFromAbFile_1($file);
                $iData = (new \org\allbinary\logic\io\AbDataInputStream())->jinit_AbDataInputStream_1($iFile);
                try {
                    $decryptedJdbcDriver = \JR::newString(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::decode_1($iData->readUTF_0()));
                    $decryptedName = \JR::newString(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::decode_1($iData->readUTF_0()));
                    $decryptedUserName = \JR::newString(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::decode_1($iData->readUTF_0()));
                    $decryptedPassword = \JR::newString(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::decode_1($iData->readUTF_0()));
                    $decryptedSchema = \JR::newString(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::decode_1($iData->readUTF_0()));
                    $decryptedServer = \JR::newString(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::decode_1($iData->readUTF_0()));
                    $decryptedPort = \JR::newString(\org\allbinary\logic\system\security\crypt\DatabaseEncoder::decode_1($iData->readUTF_0()));
                    $this->setJdbcDriver_1((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(1)->decrypt_1($decryptedJdbcDriver));
                    $this->setName_1((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(2)->decrypt_1($decryptedName));
                    $this->setUserName_1((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(3)->decrypt_1($decryptedUserName));
                    $this->setPassword_1((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(4)->decrypt_1($decryptedPassword));
                    $this->setSchema_1((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(5)->decrypt_1($decryptedSchema));
                    $this->setServer_1((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(6)->decrypt_1($decryptedServer));
                    $this->setPort_1((new \org\allbinary\logic\system\security\crypt\WeakCrypt())->jinit_WeakCrypt_1(7)->decrypt_1($decryptedPort));
                    $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
                } finally {
                    \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($iData);
                }
            } else {
                $this->hasRead = false;
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADER)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Not a File - Failed Loading: ' . \JR::s($FILEABPATH->toString_0())), $this, $this->commonStrings->LOAD);
                }
            }
        } catch (\Throwable $jxN75011) {
            $jcN75011 = \JR::caught($jxN75011);
            if (($jcN75011 instanceof \java\lang\Exception)) {
                $e = $jcN75011;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4(('Failed Loading: ' . \JR::s($FILEABPATH->toString_0())), $this, $this->commonStrings->LOAD, $e);
            }
            } else {
                throw $jxN75011;
            }
        }
    }
    public function setHasRead_1($value) {
        $this->hasRead = $value;
    }
    public function updateIfNeeded_0() {
        try {
            if ((!$this->hasRead)) {
                $this->hasRead = true;
                $this->load_0();
            }
        } catch (\Throwable $jxN76756) {
            $jcN76756 = \JR::caught($jxN76756);
            if (($jcN76756 instanceof \java\lang\Exception)) {
                $e = $jcN76756;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this, 'updateIfNeeded', $e);
            }
            } else {
                throw $jxN76756;
            }
        }
    }
    public function getName_0() {
        $this->updateIfNeeded_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADER)) {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Name: ' . \JR::s(parent::getName_0())), $this, 'getName');
        }
        return parent::getName_0();
    }
    public function getUserName_0() {
        $this->updateIfNeeded_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADER)) {
            \org\allbinary\logic\communication\log\PreLogUtil::put_3(('Name: ' . \JR::str(parent::getUserName_0())), $this, 'getUserName');
        }
        return parent::getUserName_0();
    }
    public function getPassword_0() {
        $this->updateIfNeeded_0();
        return parent::getPassword_0();
    }
    public function getSchema_0() {
        $this->updateIfNeeded_0();
        return parent::getSchema_0();
    }
    public function getServer_0() {
        $this->updateIfNeeded_0();
        return parent::getServer_0();
    }
    public function getPort_0() {
        $this->updateIfNeeded_0();
        return parent::getPort_0();
    }
}

\org\allbinary\business\init\db\DbInitInfo::jclinit();

