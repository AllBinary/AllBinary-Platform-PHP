<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class StoreAppClientInformation extends \org\allbinary\logic\system\security\licensing\AbeClientInformation implements \org\allbinary\thirdparty\store\LongArrayIdentifierInterface {
    public $longArrayIdentifier = null;
    public static $jci_StoreAppClientInformation = false;

    public static function jclinit() {
        if (self::$jci_StoreAppClientInformation) {
            return;
        }
        self::$jci_StoreAppClientInformation = true;
    }

    public function initFields_StoreAppClientInformation() {
        return $this;
    }
    public function jinit_StoreAppClientInformation_5($name, $version, $specialName, $shortName, $longArrayIdentifier) {
        $this->jinit_AbeClientInformation_4($name, $version, $specialName, $shortName);
        $this->initFields_StoreAppClientInformation();
        $this->longArrayIdentifier = $longArrayIdentifier;
        return $this;
    }
    public function getLongArrayIdentifier_0() {
        return $this->longArrayIdentifier;
    }
}

\org\allbinary\logic\system\security\licensing\StoreAppClientInformation::jclinit();

