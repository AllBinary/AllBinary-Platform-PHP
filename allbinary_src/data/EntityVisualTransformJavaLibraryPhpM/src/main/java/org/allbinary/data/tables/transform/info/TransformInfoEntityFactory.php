<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\transform\info;

class TransformInfoEntityFactory extends \java\lang\Object_ {
    public static $jci_TransformInfoEntityFactory = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoEntityFactory) {
            return;
        }
        self::$jci_TransformInfoEntityFactory = true;
    }

    public function initFields_TransformInfoEntityFactory() {
        return $this;
    }
    public function jinit_TransformInfoEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoEntityFactory();
        return $this;
    }
    public static function getInstance_3($transformInfoObjectConfigGeneratorFactoryInterface, $transformInfoObjectConfigAndManipulatorFactoryInterface, $transformInfoFactoryInterface) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\data\tables\transform\info\TransformInfoEntity())->jinit_TransformInfoEntity_3($transformInfoObjectConfigGeneratorFactoryInterface, $transformInfoObjectConfigAndManipulatorFactoryInterface, $transformInfoFactoryInterface);
        } catch (\Throwable $jxN71581) {
            $jcN71581 = \JR::caught($jxN71581);
            if (($jcN71581 instanceof \java\lang\Exception)) {
                $e = $jcN71581;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $logUtil->put_4($commonStrings->EXCEPTION, 'TransformInfoEntityFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71581;
            }
        }
    }
}

\org\allbinary\data\tables\transform\info\TransformInfoEntityFactory::jclinit();

