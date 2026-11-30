<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\advertisement\areas;

class AdvertisementAreasEntityFactory extends \java\lang\Object_ {
    public static $jci_AdvertisementAreasEntityFactory = false;
    public static $CLASSNAME = 'org.allbinary.data.tables.AdvertisementEntity';

    public static function jclinit() {
        if (self::$jci_AdvertisementAreasEntityFactory) {
            return;
        }
        self::$jci_AdvertisementAreasEntityFactory = true;
    }

    public function initFields_AdvertisementAreasEntityFactory() {
        return $this;
    }
    public function jinit_AdvertisementAreasEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementAreasEntityFactory();
        return $this;
    }
    public static function getInstance_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\data\tables\advertisement\areas\AdvertisementAreasEntity())->jinit_AdvertisementAreasEntity_0();
        } catch (\Throwable $jxN71067) {
            $jcN71067 = \JR::caught($jxN71067);
            if (($jcN71067 instanceof \java\lang\Exception)) {
                $e = $jcN71067;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, 'AdvertisementAreasEntityFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71067;
            }
        }
    }
}

\org\allbinary\data\tables\advertisement\areas\AdvertisementAreasEntityFactory::jclinit();

