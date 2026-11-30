<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing\registration;

class RegistrationConfiguration extends \java\lang\Object_ {
    public $logUtil = null;
    public $registrationCode = null;
    public $NAME = null;
    public $FILE = null;
    public static $jci_RegistrationConfiguration = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_RegistrationConfiguration) {
            return;
        }
        self::$jci_RegistrationConfiguration = true;
        self::$SINGLETON = (new \org\allbinary\logic\system\security\licensing\registration\RegistrationConfiguration())->jinit_RegistrationConfiguration_0();
    }

    public function initFields_RegistrationConfiguration() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->registrationCode = 'No Registration Code';
        $this->NAME = 'registrationid';
        $this->FILE = 'Registration.dat';
        return $this;
    }
    public function jinit_RegistrationConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_RegistrationConfiguration();
        try {
            if (\org\allbinary\logic\io\file\FileFactory::getInstance_0()->isFile_1($this->FILE)) {
                $this->read_0();
            } else {
                $this->write_0();
            }
        } catch (\Throwable $jxN70792) {
            $jcN70792 = \JR::caught($jxN70792);
            if (($jcN70792 instanceof \java\lang\Exception)) {
                $e = $jcN70792;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN70792;
            }
        }
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function read_0() {
        $fileInputStreamFactory = \org\allbinary\logic\io\FileStreamFactory::getInstance_0();
        $fileInputStream = $fileInputStreamFactory->getFileInputStreamInstance_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, $this->FILE);
        $dataInputStream = (new \java\io\DataInputStream())->jinit_DataInputStream_1($fileInputStream);
        $this->setRegistrationCode_1($dataInputStream->readUTF_0());
        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Read Configuration: ')->append_1($this->toString_0())->toString_0(), $this, 'read');
    }
    public function write_0() {
        $dataOutputStream = null;
        try {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Write Configuration: ')->append_1($this->toString_0())->toString_0(), $this, 'write');
            $fileInputStreamFactory = \org\allbinary\logic\io\FileStreamFactory::getInstance_0();
            $fileOutputStream = $fileInputStreamFactory->getFileOutputStreamInstance_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, $this->FILE);
            $dataOutputStream = (new \org\allbinary\logic\io\AbDataOutputStream())->jinit_AbDataOutputStream_1($fileOutputStream);
            $dataOutputStream->writeUTF_1($this->getRegistrationCode_0());
            $dataOutputStream->flush_0();
        } finally {
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($dataOutputStream);
        }
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Registration Code: ')->append_1($this->getRegistrationCode_0())->toString_0();
    }
    public function setRegistrationCode_1($registrationCode) {
        $this->registrationCode = $registrationCode;
    }
    public function getRegistrationCode_0() {
        return $this->registrationCode;
    }
}

\org\allbinary\logic\system\security\licensing\registration\RegistrationConfiguration::jclinit();

