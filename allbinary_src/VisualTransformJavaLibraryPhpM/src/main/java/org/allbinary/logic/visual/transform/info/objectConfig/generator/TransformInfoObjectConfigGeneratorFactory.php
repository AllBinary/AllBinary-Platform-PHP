<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig\generator;

class TransformInfoObjectConfigGeneratorFactory extends \java\lang\Object_ implements \org\allbinary\logic\visual\transform\info\objectConfig\generator\TransformInfoObjectConfigGeneratorFactoryInterface {
    public $logUtil = null;
    public static $jci_TransformInfoObjectConfigGeneratorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoObjectConfigGeneratorFactory) {
            return;
        }
        self::$jci_TransformInfoObjectConfigGeneratorFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\objectConfig\generator\TransformInfoObjectConfigGeneratorFactory())->jinit_TransformInfoObjectConfigGeneratorFactory_0();
    }

    public function initFields_TransformInfoObjectConfigGeneratorFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoObjectConfigGeneratorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoObjectConfigGeneratorFactory();
        return $this;
    }
    public function getInstance_1($transformInfoInterface) {
        $type = $transformInfoInterface->getObjectConfigInterface_0()->getOutputTypeName_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3(('Generating Instance for type: ' . \JR::s($type)), $this, $commonStrings->GET_INSTANCE);
        }
        if (((($type === null) || (\JS::compareTo_1($type, \org\allbinary\logic\io\InputOutputTypeData::getInstance_0()->RESPONSE) == 0)) || $transformInfoInterface->isChild_0())) {
            return (new \org\allbinary\logic\visual\transform\info\objectConfig\generator\BasicGenerator())->jinit_BasicGenerator_0();
        } else if ((\JS::compareTo_1($type, \org\allbinary\logic\io\InputOutputTypeData::getInstance_0()->FILE) == 0)) {
            return (new \org\allbinary\logic\visual\transform\info\objectConfig\generator\StoreFileGenerator())->jinit_StoreFileGenerator_1($transformInfoInterface);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Such TransformInfoObjectConfigGenerator Type'));
        }
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\generator\TransformInfoObjectConfigGeneratorFactory::jclinit();

