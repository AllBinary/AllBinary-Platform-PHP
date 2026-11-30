<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\crypt\jcehelper;

class BasicCrypt extends \java\lang\Object_ implements \org\allbinary\init\crypt\jcehelper\CryptInterface {
    public $byteUtil = null;
    public $key = null;
    public static $jci_BasicCrypt = false;

    public static function jclinit() {
        if (self::$jci_BasicCrypt) {
            return;
        }
        self::$jci_BasicCrypt = true;
    }

    public function initFields_BasicCrypt() {
        $this->byteUtil = \org\allbinary\logic\java\byteutil\ByteUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicCrypt_1($keyAsString) {
        $this->jinit_Object_0();
        $this->initFields_BasicCrypt();
        $key = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY;
        try {
            $key = \org\allbinary\TsUtil::getInstance_0()->getByteArray_1($keyAsString);
        } catch (\Throwable $jxN67034) {
            $jcN67034 = \JR::caught($jxN67034);
            if (($jcN67034 instanceof \java\lang\Exception)) {
                $e = $jcN67034;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($commonStrings->EXCEPTION, $this, 'AbCrypt(alg,key)', $e);
            } else {
                throw $jxN67034;
            }
        }
        $this->key = $key;
        return $this;
    }
    public function encrypt_1($array) {
        try {
            return $this->mutilate_1($array);
        } catch (\Throwable $jxN67307) {
            $jcN67307 = \JR::caught($jxN67307);
            if (($jcN67307 instanceof \java\lang\Exception)) {
                $e = $jcN67307;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('Encrypt Failed', $this, 'encrypt', $e);
            return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY;
            } else {
                throw $jxN67307;
            }
        }
    }
    public function decrypt_1($array) {
        try {
            return $this->mutilate_1($array);
        } catch (\Throwable $jxN67524) {
            $jcN67524 = \JR::caught($jxN67524);
            if (($jcN67524 instanceof \java\lang\Exception)) {
                $e = $jcN67524;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('decrypt Failed', $this, 'decrypt', $e);
            return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY;
            } else {
                throw $jxN67524;
            }
        }
    }
    public function mutilate_1($array) {
        $value = 0;
        $index = 0;
        for (; ($index < \count($this->key)); $index = \JR::i32($index + 1)) {
            $value = $this->key[$index];
            $array = $this->byteUtil->xor_2($array, $value);
        }
        return $array;
    }
}

\org\allbinary\logic\system\security\crypt\jcehelper\BasicCrypt::jclinit();

