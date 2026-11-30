<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig;

class TransformInfoObjectConfigNoManipulationFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_TransformInfoObjectConfigNoManipulationFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoObjectConfigNoManipulationFactory) {
            return;
        }
        self::$jci_TransformInfoObjectConfigNoManipulationFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigNoManipulationFactory())->jinit_TransformInfoObjectConfigNoManipulationFactory_0();
    }

    public function initFields_TransformInfoObjectConfigNoManipulationFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoObjectConfigNoManipulationFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoObjectConfigNoManipulationFactory();
        return $this;
    }
    public function getInstance_2($transformInfoInterface, $objectConfigFileAbPath) {
        try {
            $transformInfoObjectConfigData = \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0();
            $data = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2($transformInfoObjectConfigData->UNCRYPTED_EXTENSION, $transformInfoObjectConfigData->getInstance_0()->ENCRYPTED_EXTENSION)->get_1($objectConfigFileAbPath);
            return (new \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfig())->jinit_TransformInfoObjectConfig_2($transformInfoInterface, \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($data));
        } catch (\Throwable $jxN69957) {
            $jcN69957 = \JR::caught($jxN69957);
            if (($jcN69957 instanceof \java\lang\Exception)) {
                $e = $jcN69957;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Could Not Load Object Config', $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69957;
            }
        }
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigNoManipulationFactory::jclinit();

