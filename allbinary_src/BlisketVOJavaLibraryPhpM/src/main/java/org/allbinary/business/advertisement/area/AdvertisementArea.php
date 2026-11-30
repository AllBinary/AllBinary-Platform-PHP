<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\area;

class AdvertisementArea extends \java\lang\Object_ implements \org\allbinary\business\advertisement\area\AdvertisementAreaInterface {
    public $name = null;
    public $storeName = null;
    public $description = null;
    public $advertisementAreaConstraintsInterface = null;
    public $campaign = null;
    public static $jci_AdvertisementArea = false;

    public static function jclinit() {
        if (self::$jci_AdvertisementArea) {
            return;
        }
        self::$jci_AdvertisementArea = true;
    }

    public function initFields_AdvertisementArea() {
        return $this;
    }
    public function jinit_AdvertisementArea_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementArea();
        $this->name = $hashMap->get_1(\org\allbinary\business\advertisement\area\AdvertisementAreaData::getInstance_0()->NAME);
        $this->storeName = $hashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        $this->description = $hashMap->get_1(\org\allbinary\business\advertisement\area\AdvertisementAreaData::getInstance_0()->DESCRIPTION);
        $constraintsDomString = $hashMap->get_1(\org\allbinary\business\advertisement\area\AdvertisementAreaData::getInstance_0()->CONSTRAINTS);
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($constraintsDomString);
        $this->advertisementAreaConstraintsInterface = (new \org\allbinary\business\advertisement\area\AdvertisementAreaConstraints())->jinit_AdvertisementAreaConstraints_1($document);
        $this->campaign = $hashMap->get_1(\org\allbinary\business\advertisement\campaign\AdvertisementCampaignData::getInstance_0()->NAME);
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getStoreName_0() {
        return $this->storeName;
    }
    public function getDescription_0() {
        return $this->description;
    }
    public function getConstraints_0() {
        return $this->advertisementAreaConstraintsInterface;
    }
    public function getCampaign_0() {
        return $this->campaign;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function setStoreName_1($storeName) {
        $this->storeName = $storeName;
    }
    public function setDescription_1($description) {
        $this->description = $description;
    }
    public function setConstraints_1($advertisementConstraintsInterface) {
        $this->advertisementAreaConstraintsInterface = $this->advertisementAreaConstraintsInterface;
    }
    public function setCampaign_1($campaign) {
        $this->campaign = $campaign;
    }
}

\org\allbinary\business\advertisement\area\AdvertisementArea::jclinit();

