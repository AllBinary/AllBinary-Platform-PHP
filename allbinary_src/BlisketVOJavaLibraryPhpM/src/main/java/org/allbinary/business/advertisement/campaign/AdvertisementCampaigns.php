<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\campaign;

class AdvertisementCampaigns extends \java\lang\Object_ implements \org\allbinary\business\advertisement\campaign\AdvertisementCampaignsInterface {
    public $advertisementsVector = null;
    public static $jci_AdvertisementCampaigns = false;

    public static function jclinit() {
        if (self::$jci_AdvertisementCampaigns) {
            return;
        }
        self::$jci_AdvertisementCampaigns = true;
    }

    public function initFields_AdvertisementCampaigns() {
        return $this;
    }
    public function jinit_AdvertisementCampaigns_1($vector) {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementCampaigns();
        $this->advertisementsVector = $this->advertisementsVector;
        return $this;
    }
    public function add_1($advertisementInterface) {
        $this->advertisementsVector->add_1($advertisementInterface);
    }
    public function get_1($index) {
        return $this->advertisementsVector->get_1($index);
    }
    public function size_0() {
        return $this->advertisementsVector->size_0();
    }
    public function isEnabled_0() {
        return true;
    }
    public function search_1($advertisementSearchInterface) {
        return null;
    }
}

\org\allbinary\business\advertisement\campaign\AdvertisementCampaigns::jclinit();

