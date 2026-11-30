<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\area;

class AdvertisementAreaData extends \java\lang\Object_ {
    public $NAME = null;
    public $DESCRIPTION = null;
    public $CONSTRAINTS = null;
    public static $jci_AdvertisementAreaData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AdvertisementAreaData) {
            return;
        }
        self::$jci_AdvertisementAreaData = true;
        self::$instance = (new \org\allbinary\business\advertisement\area\AdvertisementAreaData())->jinit_AdvertisementAreaData_0();
    }

    public function initFields_AdvertisementAreaData() {
        $this->NAME = 'ADVERTISEMENT_NAME';
        $this->DESCRIPTION = 'ADVERTISEMENT_DESCRIPTION';
        $this->CONSTRAINTS = 'ADVERTISEMENT_CONSTRAINTS';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AdvertisementAreaData_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementAreaData();
        return $this;
    }
}

\org\allbinary\business\advertisement\area\AdvertisementAreaData::jclinit();

