<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\advertisement\campaign;

class AdvertisementCampaignData extends \java\lang\Object_ {
    public $NAME = null;
    public $DESCRIPTION = null;
    public $CONFIG = null;
    public static $jci_AdvertisementCampaignData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AdvertisementCampaignData) {
            return;
        }
        self::$jci_AdvertisementCampaignData = true;
        self::$instance = (new \org\allbinary\business\advertisement\campaign\AdvertisementCampaignData())->jinit_AdvertisementCampaignData_0();
    }

    public function initFields_AdvertisementCampaignData() {
        $this->NAME = 'ADVERTISEMENTCAMPAIGN_NAME';
        $this->DESCRIPTION = 'ADVERTISEMENTCAMPAIGN_DESCRIPTION';
        $this->CONFIG = 'ADVERTISEMENTCAMPAIGN_CONFIG';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AdvertisementCampaignData_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementCampaignData();
        return $this;
    }
}

\org\allbinary\business\advertisement\campaign\AdvertisementCampaignData::jclinit();

