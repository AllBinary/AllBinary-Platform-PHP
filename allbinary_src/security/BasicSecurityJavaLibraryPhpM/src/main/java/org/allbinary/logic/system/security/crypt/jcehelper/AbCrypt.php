<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\crypt\jcehelper;

class AbCrypt extends \java\lang\Object_ implements \org\allbinary\init\crypt\jcehelper\CryptInterface {
    public $tsUtil = null;
    public $secretComposite = null;
    public $algorithm = null;
    public static $jci_AbCrypt = false;

    public static function jclinit() {
        if (self::$jci_AbCrypt) {
            return;
        }
        self::$jci_AbCrypt = true;
    }

    public function initFields_AbCrypt() {
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        $this->secretComposite = \org\allbinary\logic\system\security\crypt\jcehelper\BaseSecretComposite::$NULL_SECRET_COMPOSITE;
        return $this;
    }
    public function jinit_AbCrypt_1($algorithm) {
        $this->jinit_Object_0();
        $this->initFields_AbCrypt();
        $this->algorithm = $algorithm;
        return $this;
    }
    public function init_1($keyAsString) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            try {
                \java\security\Security::addProvider_1((new \org\bouncycastle\jce\provider\BouncyCastleProvider())->jinit_BouncyCastleProvider_0());
            } catch (\Throwable $jxN67522) {
                $jcN67522 = \JR::caught($jxN67522);
                if (($jcN67522 instanceof \java\lang\Exception)) {
                    $e = $jcN67522;
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($commonStrings->EXCEPTION, $this, $commonStrings->INIT, $e);
                } else {
                    throw $jxN67522;
                }
            }
            $key = $this->tsUtil->getByteArray_1($keyAsString);
            $keySpec = \org\allbinary\logic\system\security\crypt\jcehelper\KeySpecFactory::getInstance_0()->getInstance_2($this->algorithm, $key);
            $keyFactory = \javax\crypto\SecretKeyFactory::getInstance_1($this->algorithm);
            $secretKey = $keyFactory->generateSecret_1($keySpec);
            $cipher = \javax\crypto\Cipher::getInstance_1($this->algorithm);
            $this->secretComposite = (new \org\allbinary\logic\system\security\crypt\jcehelper\SecretComposite())->jinit_SecretComposite_3($secretKey, $cipher, $key);
        } catch (\Throwable $jxN67514) {
            $jcN67514 = \JR::caught($jxN67514);
            if (($jcN67514 instanceof \java\lang\Exception)) {
                $e = $jcN67514;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('init Failed', $this, $commonStrings->INIT, $e);
            } else {
                throw $jxN67514;
            }
        }
    }
    public function encrypt_1($array) {
        try {
            return $this->secretComposite->encrypt_1($array);
        } catch (\Throwable $jxN68207) {
            $jcN68207 = \JR::caught($jxN68207);
            if (($jcN68207 instanceof \java\lang\Exception)) {
                $e = $jcN68207;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('Encrypt Failed', $this, 'encrypt', $e);
            return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY;
            } else {
                throw $jxN68207;
            }
        }
    }
    public function decrypt_1($array) {
        try {
            return $this->secretComposite->decrypt_1($array);
        } catch (\Throwable $jxN68432) {
            $jcN68432 = \JR::caught($jxN68432);
            if (($jcN68432 instanceof \java\lang\Exception)) {
                $e = $jcN68432;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('decrypt Failed', $this, 'decrypt', $e);
            return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY;
            } else {
                throw $jxN68432;
            }
        }
    }
}

\org\allbinary\logic\system\security\crypt\jcehelper\AbCrypt::jclinit();

