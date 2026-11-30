<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\inventory\item\customs;

class CustomItemsEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_CustomItemsEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CustomItemsEntityFactory) {
            return;
        }
        self::$jci_CustomItemsEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\user\commerce\inventory\item\customs\CustomItemsEntityFactory())->jinit_CustomItemsEntityFactory_0();
    }

    public function initFields_CustomItemsEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_CustomItemsEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CustomItemsEntityFactory();
        return $this;
    }
    public function getCustomItemsEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\user\commerce\inventory\item\customs\CustomItemsEntity())->jinit_CustomItemsEntity_0();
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

\org\allbinary\data\tables\user\commerce\inventory\item\customs\CustomItemsEntityFactory::jclinit();

