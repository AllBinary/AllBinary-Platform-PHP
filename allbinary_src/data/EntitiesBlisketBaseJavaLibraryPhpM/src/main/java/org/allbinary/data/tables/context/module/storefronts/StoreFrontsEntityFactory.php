<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\context\module\storefronts;

class StoreFrontsEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_StoreFrontsEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StoreFrontsEntityFactory) {
            return;
        }
        self::$jci_StoreFrontsEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntityFactory())->jinit_StoreFrontsEntityFactory_0();
    }

    public function initFields_StoreFrontsEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StoreFrontsEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontsEntityFactory();
        return $this;
    }
    public function getStoreFrontsEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntity())->jinit_StoreFrontsEntity_0();
        } catch (\Throwable $jxN72300) {
            $jcN72300 = \JR::caught($jxN72300);
            if (($jcN72300 instanceof \java\lang\Exception)) {
                $e = $jcN72300;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN72300;
            }
        }
    }
}

\org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntityFactory::jclinit();

