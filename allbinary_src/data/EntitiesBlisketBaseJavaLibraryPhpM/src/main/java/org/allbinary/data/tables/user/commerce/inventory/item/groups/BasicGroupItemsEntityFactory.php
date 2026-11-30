<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\inventory\item\groups;

class BasicGroupItemsEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_BasicGroupItemsEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicGroupItemsEntityFactory) {
            return;
        }
        self::$jci_BasicGroupItemsEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\user\commerce\inventory\item\groups\BasicGroupItemsEntityFactory())->jinit_BasicGroupItemsEntityFactory_0();
    }

    public function initFields_BasicGroupItemsEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BasicGroupItemsEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicGroupItemsEntityFactory();
        return $this;
    }
    public function getBasicGroupItemsEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\user\commerce\inventory\item\groups\BasicGroupItemsEntity())->jinit_BasicGroupItemsEntity_0();
        } catch (\Throwable $jxN71305) {
            $jcN71305 = \JR::caught($jxN71305);
            if (($jcN71305 instanceof \java\lang\Exception)) {
                $e = $jcN71305;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71305;
            }
        }
    }
}

\org\allbinary\data\tables\user\commerce\inventory\item\groups\BasicGroupItemsEntityFactory::jclinit();

