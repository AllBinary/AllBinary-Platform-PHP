<?php
// Generated Code Do Not Modify
namespace org\allbinary\thirdparty\store;

class ThirdPartyMessageFactory extends \java\lang\Object_ {
    public $AUTHORIZED = null;
    public $NOT_AUTHORIZED = null;
    public $LINKAGE_ERROR = null;
    public static $jci_ThirdPartyMessageFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ThirdPartyMessageFactory) {
            return;
        }
        self::$jci_ThirdPartyMessageFactory = true;
        self::$instance = (new \org\allbinary\thirdparty\store\ThirdPartyMessageFactory())->jinit_ThirdPartyMessageFactory_0();
    }

    public function initFields_ThirdPartyMessageFactory() {
        $this->AUTHORIZED = 'Authorized';
        $this->NOT_AUTHORIZED = 'Not Authorized';
        $this->LINKAGE_ERROR = 'Linkage Error';
        return $this;
    }

    public function jinit_ThirdPartyMessageFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ThirdPartyMessageFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\thirdparty\store\ThirdPartyMessageFactory::jclinit();

