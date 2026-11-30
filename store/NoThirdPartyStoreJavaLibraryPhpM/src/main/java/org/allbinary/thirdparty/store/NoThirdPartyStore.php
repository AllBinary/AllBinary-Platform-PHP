<?php
// Generated Code Do Not Modify
namespace org\allbinary\thirdparty\store;

class NoThirdPartyStore extends \org\allbinary\thirdparty\store\ThirdPartyStore {
    public static $jci_NoThirdPartyStore = false;

    public static function jclinit() {
        if (self::$jci_NoThirdPartyStore) {
            return;
        }
        self::$jci_NoThirdPartyStore = true;
    }

    public function initFields_NoThirdPartyStore() {
        return $this;
    }
    public function jinit_NoThirdPartyStore_0() {
        $this->jinit_ThirdPartyStore_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->initFields_NoThirdPartyStore();
        return $this;
    }
    public function authorize_1($clientInformationInterface) {
        $this->setAuthorized_1(true);
    }
}

\org\allbinary\thirdparty\store\NoThirdPartyStore::jclinit();

