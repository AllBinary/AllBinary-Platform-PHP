<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\advertisement;

class AdvertisementsEntityFactory extends \java\lang\Object_ {
    public static $jci_AdvertisementsEntityFactory = false;
    public static $CLASSNAME = 'org.allbinary.data.tables.AdvertisementEntity';

    public static function jclinit() {
        if (self::$jci_AdvertisementsEntityFactory) {
            return;
        }
        self::$jci_AdvertisementsEntityFactory = true;
    }

    public function initFields_AdvertisementsEntityFactory() {
        return $this;
    }
    public function jinit_AdvertisementsEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvertisementsEntityFactory();
        return $this;
    }
    public static function getInstance_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\data\tables\advertisement\AdvertisementsEntity())->jinit_AdvertisementsEntity_0();
        } catch (\Throwable $jxN71055) {
            $jcN71055 = \JR::caught($jxN71055);
            if (($jcN71055 instanceof \java\lang\Exception)) {
                $e = $jcN71055;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, 'AdvertisementEntityFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71055;
            }
        }
    }
}

\org\allbinary\data\tables\advertisement\AdvertisementsEntityFactory::jclinit();

