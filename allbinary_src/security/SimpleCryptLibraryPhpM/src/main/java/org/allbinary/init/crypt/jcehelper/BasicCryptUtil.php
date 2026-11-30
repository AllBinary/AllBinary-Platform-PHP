<?php
// Generated Code Do Not Modify
namespace org\allbinary\init\crypt\jcehelper;

class BasicCryptUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $tsUtil = null;
    public $XML_START = null;
    public static $jci_BasicCryptUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicCryptUtil) {
            return;
        }
        self::$jci_BasicCryptUtil = true;
        self::$instance = (new \org\allbinary\init\crypt\jcehelper\BasicCryptUtil())->jinit_BasicCryptUtil_0();
    }

    public function initFields_BasicCryptUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        $this->XML_START = '<?xml';
        return $this;
    }

    public function jinit_BasicCryptUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicCryptUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getDecryptedInputStream_2($inputStream, $cryptInterface) {
        $buffer = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
        $ch = 0;
        while (true) {
            $ch = $inputStream->read_0();
            if (($ch == -1)) {
                break;
            }
            $buffer->write_1($ch);
        }
        $decrypted = $cryptInterface->decrypt_1($buffer->toByteArray_0());
        $decryptedString = \JR::newString($decrypted);
        $index = \JS::indexOf_1($decryptedString, $this->XML_START);
        if (($index > 0)) {
            $decryptedString = \JS::substring_1($decryptedString, $index);
        }
        return (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($this->tsUtil->getByteArray_1($decryptedString));
    }
}

\org\allbinary\init\crypt\jcehelper\BasicCryptUtil::jclinit();

