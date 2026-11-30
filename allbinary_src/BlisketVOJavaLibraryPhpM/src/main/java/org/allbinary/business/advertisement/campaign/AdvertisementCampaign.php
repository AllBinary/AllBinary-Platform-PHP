<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\campaign;

class AdvertisementCampaign extends \java\lang\Object_ implements \org\allbinary\business\advertisement\campaign\AdvertisementCampaignInterface {
    public $hashMap = null;
    public static $jci_AdvertisementCampaign = false;

    public static function jclinit() {
        if (self::$jci_AdvertisementCampaign) {
            return;
        }
        self::$jci_AdvertisementCampaign = true;
    }

    public function initFields_AdvertisementCampaign() {
        return $this;
    }
    public function jinit_AdvertisementCampaign_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementCampaign();
        $this->hashMap = $hashMap;
        return $this;
    }
    public function getComponent_0() {
        return null;
    }
    public function getName_0() {
        return $this->hashMap->get_1(\org\allbinary\business\advertisement\campaign\AdvertisementCampaignData::getInstance_0()->NAME);
    }
    public function setComponentName_1($name) {
        $this->hashMap->put_2(\org\allbinary\business\DynamicObjectData::$NAME, $name);
    }
    public function setName_1($name) {
        $this->hashMap->put_2(\org\allbinary\business\advertisement\campaign\AdvertisementCampaignData::getInstance_0()->NAME, $name);
    }
    public function search_1($advertisementSearchInterface) {
        return null;
    }
}

\org\allbinary\business\advertisement\campaign\AdvertisementCampaign::jclinit();

