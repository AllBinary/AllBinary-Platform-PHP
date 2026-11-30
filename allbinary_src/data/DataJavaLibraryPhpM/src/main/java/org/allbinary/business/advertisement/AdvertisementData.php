<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement;

class AdvertisementData extends \java\lang\Object_ {
    public $NAME = null;
    public $DESCRIPTION = null;
    public static $jci_AdvertisementData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AdvertisementData) {
            return;
        }
        self::$jci_AdvertisementData = true;
        self::$instance = (new \org\allbinary\business\advertisement\AdvertisementData())->jinit_AdvertisementData_0();
    }

    public function initFields_AdvertisementData() {
        $this->NAME = 'ADVERTISEMENT_NAME';
        $this->DESCRIPTION = 'ADVERTISEMENT_DESCRIPTION';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AdvertisementData_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementData();
        return $this;
    }
}

\org\allbinary\business\advertisement\AdvertisementData::jclinit();

