<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\advertisement\sales;

class AffiliateSalesEntityFactory extends \java\lang\Object_ {
    public static $jci_AffiliateSalesEntityFactory = false;
    public static $CLASSNAME = 'org.allbinary.data.tables.AffiliatesSalesEntity';

    public static function jclinit() {
        if (self::$jci_AffiliateSalesEntityFactory) {
            return;
        }
        self::$jci_AffiliateSalesEntityFactory = true;
    }

    public function initFields_AffiliateSalesEntityFactory() {
        return $this;
    }
    public function jinit_AffiliateSalesEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AffiliateSalesEntityFactory();
        return $this;
    }
    public static function getInstance_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\data\tables\advertisement\sales\AffiliateSalesEntity())->jinit_AffiliateSalesEntity_0();
        } catch (\Throwable $jxN71043) {
            $jcN71043 = \JR::caught($jxN71043);
            if (($jcN71043 instanceof \java\lang\Exception)) {
                $e = $jcN71043;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, 'AffiliateEntityFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71043;
            }
        }
    }
}

\org\allbinary\data\tables\advertisement\sales\AffiliateSalesEntityFactory::jclinit();

