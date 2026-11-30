<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\inventory\order;

class OrderItemsEntityFactory extends \java\lang\Object_ {
    public static $jci_OrderItemsEntityFactory = false;

    public static function jclinit() {
        if (self::$jci_OrderItemsEntityFactory) {
            return;
        }
        self::$jci_OrderItemsEntityFactory = true;
    }

    public function initFields_OrderItemsEntityFactory() {
        return $this;
    }
    public function jinit_OrderItemsEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderItemsEntityFactory();
        return $this;
    }
    public static function getInstance_0() {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\data\tables\user\commerce\inventory\order\OrderItemsEntity())->jinit_OrderItemsEntity_0();
        } catch (\Throwable $jxN71275) {
            $jcN71275 = \JR::caught($jxN71275);
            if (($jcN71275 instanceof \java\lang\Exception)) {
                $e = $jcN71275;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $logUtil->put_4($commonStrings->EXCEPTION, 'OrderItemsEntityFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71275;
            }
        }
    }
}

\org\allbinary\data\tables\user\commerce\inventory\order\OrderItemsEntityFactory::jclinit();

