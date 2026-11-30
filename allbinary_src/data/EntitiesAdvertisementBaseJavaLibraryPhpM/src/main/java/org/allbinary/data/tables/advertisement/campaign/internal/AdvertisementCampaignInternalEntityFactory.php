<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\advertisement\campaign\internal;

class AdvertisementCampaignInternalEntityFactory extends \java\lang\Object_ {
    public static $jci_AdvertisementCampaignInternalEntityFactory = false;
    public static $CLASSNAME = 'org.allbinary.data.tables.AdvertisementCampaignEntity';

    public static function jclinit() {
        if (self::$jci_AdvertisementCampaignInternalEntityFactory) {
            return;
        }
        self::$jci_AdvertisementCampaignInternalEntityFactory = true;
    }

    public function initFields_AdvertisementCampaignInternalEntityFactory() {
        return $this;
    }
    public function jinit_AdvertisementCampaignInternalEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementCampaignInternalEntityFactory();
        return $this;
    }
    public static function getInstance_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\data\tables\advertisement\campaign\internal\AdvertisementCampaignInternalEntity())->jinit_AdvertisementCampaignInternalEntity_0();
        } catch (\Throwable $jxN71130) {
            $jcN71130 = \JR::caught($jxN71130);
            if (($jcN71130 instanceof \java\lang\Exception)) {
                $e = $jcN71130;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, 'AdvertisementCampaignEntityFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71130;
            }
        }
    }
}

\org\allbinary\data\tables\advertisement\campaign\internal\AdvertisementCampaignInternalEntityFactory::jclinit();

