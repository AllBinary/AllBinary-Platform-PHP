<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\crypt\jcehelper;

class AbBasicCrypt extends \java\lang\Object_ implements \org\allbinary\init\crypt\jcehelper\CryptInterface {
    public $cipher = null;
    public $secretKey = null;
    public $algorithm = null;
    public $key = null;
    public static $jci_AbBasicCrypt = false;

    public static function jclinit() {
        if (self::$jci_AbBasicCrypt) {
            return;
        }
        self::$jci_AbBasicCrypt = true;
    }

    public function initFields_AbBasicCrypt() {
        return $this;
    }
    public function jinit_AbBasicCrypt_2($algorithm, $key) {
        $this->jinit_Object_0();
        $this->initFields_AbBasicCrypt();
        try {
            $this->algorithm = $algorithm;
            $this->key = \JS::getBytes_0($key);
            $this->init_0();
        } catch (\Throwable $jxN66769) {
            $jcN66769 = \JR::caught($jxN66769);
            if (($jcN66769 instanceof \java\lang\Exception)) {
                $e = $jcN66769;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($commonStrings->EXCEPTION, $this, 'AbCrypt(alg,key)', $e);
            } else {
                throw $jxN66769;
            }
        }
        return $this;
    }
    public function init_0() {
        try {
            $sunJce = (new \com\sun\crypto\provider\SunJCE())->jinit_SunJCE_0();
            \java\security\Security::addProvider_1($sunJce);
            $keySpec = \org\allbinary\logic\system\security\crypt\jcehelper\KeySpecFactory::getInstance_0()->getInstance_2($this->algorithm, $this->key);
            $keyFactory = \javax\crypto\SecretKeyFactory::getInstance_1($this->algorithm);
            $this->secretKey = $keyFactory->generateSecret_1($keySpec);
            $this->cipher = \javax\crypto\Cipher::getInstance_1($this->algorithm);
        } catch (\Throwable $jxN67058) {
            $jcN67058 = \JR::caught($jxN67058);
            if (($jcN67058 instanceof \java\lang\Exception)) {
                $e = $jcN67058;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('init Failed', $this, $commonStrings->INIT, $e);
            } else {
                throw $jxN67058;
            }
        }
    }
    public function encrypt_1($array) {
        try {
            $this->cipher->init_2(\javax\crypto\Cipher::$ENCRYPT_MODE, $this->secretKey);
            $ivArray = $this->secretKey->getEncoded_0();
            $encrypted = $this->cipher->doFinal_1($array);
            $result = \JR::newArray(\JR::i32(\count($ivArray) + \count($encrypted)), 0);
            \org\allbinary\logic\communication\log\PreLogUtil::put_3(('ivArray Length: ' . (\count($ivArray))), $this, 'encrypt');
            $index = 0;
            for (; ($index < \count($ivArray)); $index = \JR::i32($index + 1)) {
                $result[$index] = $ivArray[$index];
            }
            $index = 0;
            for (; ($index < \count($encrypted)); $index = \JR::i32($index + 1)) {
                $result[\JR::i32($index + \count($ivArray))] = $encrypted[$index];
            }
            return $result;
        } catch (\Throwable $jxN67534) {
            $jcN67534 = \JR::caught($jxN67534);
            if (($jcN67534 instanceof \java\lang\Exception)) {
                $e = $jcN67534;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('Encrypt Failed', $this, 'encrypt', $e);
            return null;
            } else {
                throw $jxN67534;
            }
        }
    }
    public function decrypt_1($array) {
        try {
            $this->cipher->init_2(\javax\crypto\Cipher::$DECRYPT_MODE, $this->secretKey);
            $ivArray = \JR::newArray(8, 0);
            $index = 0;
            for (; ($index < 8); $index = \JR::i32($index + 1)) {
                $ivArray[$index] = $array[$index];
            }
            \org\allbinary\logic\communication\log\PreLogUtil::put_3(('ivArray Length: ' . (\count($ivArray))), $this, 'encrypt');
            $result = \JR::newArray(\JR::i32(\count($array) - \count($ivArray)), 0);
            $index = \count($ivArray);
            for (; ($index < \count($array)); $index = \JR::i32($index + 1)) {
                $result[\JR::i32($index - \count($ivArray))] = $array[$index];
            }
            $decrypted = $this->cipher->doFinal_1($result);
            return $result;
        } catch (\Throwable $jxN68279) {
            $jcN68279 = \JR::caught($jxN68279);
            if (($jcN68279 instanceof \java\lang\Exception)) {
                $e = $jcN68279;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('decrypt Failed', $this, 'decrypt', $e);
            return null;
            } else {
                throw $jxN68279;
            }
        }
    }
}

\org\allbinary\logic\system\security\crypt\jcehelper\AbBasicCrypt::jclinit();

