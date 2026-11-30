<?php
// Generated Code Do Not Modify
namespace org\bouncycastle\jce\provider;

class BouncyCastleProvider extends \java\security\Provider {
    public static $jci_BouncyCastleProvider = false;
    public static $info = 'BouncyCastle Security Provider v1.41';
    public static $PROVIDER_NAME = 'BC';

    public static function jclinit() {
        if (self::$jci_BouncyCastleProvider) {
            return;
        }
        self::$jci_BouncyCastleProvider = true;
    }

    public function initFields_BouncyCastleProvider() {
        return $this;
    }
    public function jinit_BouncyCastleProvider_0() {
        $this->jinit_Provider_3(self::$PROVIDER_NAME, 1.41, self::$info);
        $this->initFields_BouncyCastleProvider();
        return $this;
    }
    public function setParameter_2($parameterName, $parameter) {
    }
}

\org\bouncycastle\jce\provider\BouncyCastleProvider::jclinit();

