<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\inventory\order;

class OrderHistoryEntityFactory extends \java\lang\Object_ {
    public static $jci_OrderHistoryEntityFactory = false;

    public static function jclinit() {
        if (self::$jci_OrderHistoryEntityFactory) {
            return;
        }
        self::$jci_OrderHistoryEntityFactory = true;
    }

    public function initFields_OrderHistoryEntityFactory() {
        return $this;
    }
    public function jinit_OrderHistoryEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderHistoryEntityFactory();
        return $this;
    }
    public static function getInstance_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntity())->jinit_OrderHistoryEntity_0();
        } catch (\Throwable $jxN71854) {
            $jcN71854 = \JR::caught($jxN71854);
            if (($jcN71854 instanceof \java\lang\Exception)) {
                $e = $jcN71854;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $logUtil->put_4($commonStrings->EXCEPTION, 'OrderHistoryEntityFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71854;
            }
        }
    }
}

\org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::jclinit();

