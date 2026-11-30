<?php
// Generated Code Do Not Modify
namespace org\allbinary\thirdparty\store;

class ThirdPartyStore extends \java\lang\Object_ {
    public $authorized = false;
    public $name = null;
    public static $jci_ThirdPartyStore = false;

    public static function jclinit() {
        if (self::$jci_ThirdPartyStore) {
            return;
        }
        self::$jci_ThirdPartyStore = true;
    }

    public function initFields_ThirdPartyStore() {
        return $this;
    }
    public function jinit_ThirdPartyStore_1($name) {
        $this->jinit_Object_0();
        $this->initFields_ThirdPartyStore();
        $this->name = $name;
        return $this;
    }
    public function authorize_1($clientInformationInterface) {
    }
    public function isAuthorized_0() {
        return $this->authorized;
    }
    public function setAuthorized_1($authorized) {
        $this->authorized = $authorized;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\thirdparty\store\ThirdPartyStore::jclinit();

