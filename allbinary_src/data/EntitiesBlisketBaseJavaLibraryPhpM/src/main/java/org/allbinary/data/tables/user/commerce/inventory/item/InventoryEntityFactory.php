<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\inventory\item;

class InventoryEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_InventoryEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InventoryEntityFactory) {
            return;
        }
        self::$jci_InventoryEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory())->jinit_InventoryEntityFactory_0();
    }

    public function initFields_InventoryEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_InventoryEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InventoryEntityFactory();
        return $this;
    }
    public function getInventoryEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntity())->jinit_InventoryEntity_0();
        } catch (\Throwable $jxN71730) {
            $jcN71730 = \JR::caught($jxN71730);
            if (($jcN71730 instanceof \java\lang\Exception)) {
                $e = $jcN71730;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getInventoryEntityInstance()', $e);
            }
            return null;
            } else {
                throw $jxN71730;
            }
        }
    }
}

\org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::jclinit();

