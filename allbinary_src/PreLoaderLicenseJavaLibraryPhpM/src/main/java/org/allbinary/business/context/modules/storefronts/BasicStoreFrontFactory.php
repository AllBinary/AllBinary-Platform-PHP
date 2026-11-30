<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefronts;

class BasicStoreFrontFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_BasicStoreFrontFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicStoreFrontFactory) {
            return;
        }
        self::$jci_BasicStoreFrontFactory = true;
        self::$instance = (new \org\allbinary\business\context\modules\storefronts\BasicStoreFrontFactory())->jinit_BasicStoreFrontFactory_0();
    }

    public function initFields_BasicStoreFrontFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BasicStoreFrontFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicStoreFrontFactory();
        return $this;
    }
    public function getInstance_1($storeName) {
        try {
            $storeFronts = (new \org\allbinary\business\context\modules\storefronts\BasicStoreFrontsEntity())->jinit_BasicStoreFrontsEntity_0();
            return $storeFronts->getStoreFrontInterface_1($storeName);
        } catch (\Throwable $jxN70842) {
            $jcN70842 = \JR::caught($jxN70842);
            if (($jcN70842 instanceof \java\lang\Exception)) {
                $e = $jcN70842;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->FACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN70842;
            }
        }
    }
}

\org\allbinary\business\context\modules\storefronts\BasicStoreFrontFactory::jclinit();

