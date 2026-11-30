<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\workflow;

class WorkFlowEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_WorkFlowEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_WorkFlowEntityFactory) {
            return;
        }
        self::$jci_WorkFlowEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\workflow\WorkFlowEntityFactory())->jinit_WorkFlowEntityFactory_0();
    }

    public function initFields_WorkFlowEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_WorkFlowEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_WorkFlowEntityFactory();
        return $this;
    }
    public function create2_0() {
        try {
            return (new \org\allbinary\data\tables\workflow\WorkFlowEntity())->jinit_WorkFlowEntity_0();
        } catch (\Throwable $jxN71167) {
            $jcN71167 = \JR::caught($jxN71167);
            if (($jcN71167 instanceof \java\lang\Exception)) {
                $e = $jcN71167;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71167;
            }
        }
    }
}

\org\allbinary\data\tables\workflow\WorkFlowEntityFactory::jclinit();

