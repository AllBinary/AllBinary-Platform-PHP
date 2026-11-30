<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\generator;

class TransformGeneratorUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_TransformGeneratorUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformGeneratorUtil) {
            return;
        }
        self::$jci_TransformGeneratorUtil = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\generator\TransformGeneratorUtil())->jinit_TransformGeneratorUtil_0();
    }

    public function initFields_TransformGeneratorUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformGeneratorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformGeneratorUtil();
        return $this;
    }
    public function generate_3_AbeClientInformationInterface_TransformInfoInterface_TransformInfoInterface($abeClientInformation, $transformInfoInterface, $ownerTransformInfoInterface) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Generating View: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'generate()');
            }
            $componentInterface = \org\allbinary\logic\visual\transform\TransformFactory::getInstance_0()->getInstance_3($abeClientInformation, $transformInfoInterface->getName_0(), $ownerTransformInfoInterface);
            $result = $componentInterface->view_0();
            $httpTransformInfoInterface = $componentInterface->getTransformInfoInterface_0();
            $inputOutputTypeData = \org\allbinary\logic\io\InputOutputTypeData::getInstance_0();
            if ((\JS::indexOf_1($result, '<HTML>') >= 0)) {
                $httpTransformInfoInterface->getPropertiesHashMap_0()->put_2($inputOutputTypeData->NAME, $inputOutputTypeData->DEFAULT);
            } else {
                $httpTransformInfoInterface->getPropertiesHashMap_0()->put_2($inputOutputTypeData->NAME, $inputOutputTypeData->DEFAULT_FRAGMENT);
            }
            (new \org\allbinary\logic\visual\transform\info\objectConfig\generator\StoreFileGenerator())->jinit_StoreFileGenerator_1($componentInterface->getTransformInfoInterface_0())->process_1($result);
        } catch (\Throwable $jxN70871) {
            $jcN70871 = \JR::caught($jxN70871);
            if (($jcN70871 instanceof \java\lang\Exception)) {
                $e = $jcN70871;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate a view', $this, 'generate()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70871;
            }
        }
    }
    public function generate_3_AbeClientInformationInterface_TransformInfoDomNode_TransformInfoInterface($abeClientInformation, $transformInfoDomNode, $ownerTransformInfoInterface) {
        $this->generate_3($abeClientInformation, $transformInfoDomNode->getTransformInfoInterface_0(), $ownerTransformInfoInterface);
    }
    public function generate_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'AbeClientInformationInterface') && \JR::isA($a2, 'TransformInfoInterface') && \JR::isA($a3, 'TransformInfoInterface')) {
            return $this->generate_3_AbeClientInformationInterface_TransformInfoInterface_TransformInfoInterface($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'AbeClientInformationInterface') && \JR::isA($a2, 'TransformInfoDomNode') && \JR::isA($a3, 'TransformInfoInterface')) {
            return $this->generate_3_AbeClientInformationInterface_TransformInfoDomNode_TransformInfoInterface($a1, $a2, $a3);
        }
        return $this->generate_3_AbeClientInformationInterface_TransformInfoInterface_TransformInfoInterface($a1, $a2, $a3);
    }
}

\org\allbinary\logic\visual\transform\generator\TransformGeneratorUtil::jclinit();

