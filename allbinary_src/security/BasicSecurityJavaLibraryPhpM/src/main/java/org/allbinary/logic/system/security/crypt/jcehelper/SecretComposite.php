<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\crypt\jcehelper;

class SecretComposite extends \org\allbinary\logic\system\security\crypt\jcehelper\BaseSecretComposite {
    public $byteUtil = null;
    public $cipher = null;
    public $secretKey = null;
    public $key = null;
    public static $jci_SecretComposite = false;

    public static function jclinit() {
        if (self::$jci_SecretComposite) {
            return;
        }
        self::$jci_SecretComposite = true;
    }

    public function initFields_SecretComposite() {
        $this->byteUtil = \org\allbinary\logic\java\byteutil\ByteUtil::getInstance_0();
        return $this;
    }
    public function jinit_SecretComposite_3($secretKey, $cipher, $key) {
        $this->jinit_BaseSecretComposite_0();
        $this->initFields_SecretComposite();
        $this->secretKey = $secretKey;
        $this->cipher = $cipher;
        $this->key = $key;
        return $this;
    }
    public function encrypt_1($array) {
        $array = $this->mutilate_1($array);
        $this->cipher->init_2(\javax\crypto\Cipher::$ENCRYPT_MODE, $this->secretKey);
        return $this->cipher->doFinal_1($array);
    }
    public function decrypt_1($array) {
        $this->cipher->init_2(\javax\crypto\Cipher::$DECRYPT_MODE, $this->secretKey);
        return $this->mutilate_1($this->cipher->doFinal_1($array));
    }
    public function mutilate_1($array) {
        $index = 0;
        for (; ($index < \count($this->key)); $index = \JR::i32($index + 1)) {
            $value = $this->key[$index];
            if ((($value < 8) && ($value > 0))) {
                $array = $this->byteUtil->xorByte_2($array, $value);
            }
        }
        return $array;
    }
}

\org\allbinary\logic\system\security\crypt\jcehelper\SecretComposite::jclinit();

