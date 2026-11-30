<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\search;

class AdvertisementSearchData extends \java\lang\Object_ {
    public $TITLE = null;
    public $PRICE = null;
    public $RELEVANCY = null;
    public $POPULARITY = null;
    public static $jci_AdvertisementSearchData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AdvertisementSearchData) {
            return;
        }
        self::$jci_AdvertisementSearchData = true;
        self::$instance = (new \org\allbinary\business\advertisement\search\AdvertisementSearchData())->jinit_AdvertisementSearchData_0();
    }

    public function initFields_AdvertisementSearchData() {
        $this->TITLE = 'AFFILIATE_TITLE';
        $this->PRICE = 'AFFILIATE_PRICE';
        $this->RELEVANCY = 'AFFILIATE_RELEVANCY';
        $this->POPULARITY = 'AFFILIATE_POPULARITY';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AdvertisementSearchData_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementSearchData();
        return $this;
    }
}

\org\allbinary\business\advertisement\search\AdvertisementSearchData::jclinit();

