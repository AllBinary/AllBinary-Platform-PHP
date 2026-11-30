<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\order;

class OrderHistoryFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_OrderHistoryFactory = false;

    public static function jclinit() {
        if (self::$jci_OrderHistoryFactory) {
            return;
        }
        self::$jci_OrderHistoryFactory = true;
    }

    public function initFields_OrderHistoryFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderHistoryFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderHistoryFactory();
        return $this;
    }
    public static function getInstance_1($id) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            $orderHistoryEntityInterface = (new \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntity())->jinit_OrderHistoryEntity_0();
            return $orderHistoryEntityInterface->getOrder_1($id);
        } catch (\Throwable $jxN73001) {
            $jcN73001 = \JR::caught($jxN73001);
            if (($jcN73001 instanceof \java\lang\Exception)) {
                $e = $jcN73001;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->FACTORYERROR)) {
                $logUtil->put_4($commonStrings->EXCEPTION, 'OrderHistoryFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN73001;
            }
        }
    }
}

\org\allbinary\business\user\commerce\inventory\order\OrderHistoryFactory::jclinit();

