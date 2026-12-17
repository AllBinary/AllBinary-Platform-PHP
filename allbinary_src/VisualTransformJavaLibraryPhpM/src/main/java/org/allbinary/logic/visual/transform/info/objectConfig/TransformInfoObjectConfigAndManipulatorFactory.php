<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig;

class TransformInfoObjectConfigAndManipulatorFactory extends \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigAndManipulatorFactoryBase {
    public $logUtil = null;
    public static $jci_TransformInfoObjectConfigAndManipulatorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoObjectConfigAndManipulatorFactory) {
            return;
        }
        self::$jci_TransformInfoObjectConfigAndManipulatorFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigAndManipulatorFactory())->jinit_TransformInfoObjectConfigAndManipulatorFactory_0();
    }

    public function initFields_TransformInfoObjectConfigAndManipulatorFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoObjectConfigAndManipulatorFactory_0() {
        $this->jinit_TransformInfoObjectConfigAndManipulatorFactoryBase_0();
        $this->initFields_TransformInfoObjectConfigAndManipulatorFactory();
        return $this;
    }
    public function getInstance_3_AbeClientInformationInterface_TransformInfoInterface_AbPath($abeClientInformation, $transformInfoInterface, $objectConfigFileAbPath) {
        try {
            $data = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->ENCRYPTED_EXTENSION)->get_1($objectConfigFileAbPath);
            return $this->getInstance_3($abeClientInformation, $transformInfoInterface, \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($data));
        } catch (\Throwable $jxN72512) {
            $jcN72512 = \JR::caught($jxN72512);
            if (($jcN72512 instanceof \java\lang\Exception)) {
                $e = $jcN72512;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Could Not Load Object Config', $this->getInstance_0(), $this->commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN72512;
            }
        }
    }
    public function getInstance_2($abeClientInformation, $transformInfoInterface) {
        try {
            $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
            if ((($transformInfoInterface !== null) && (!$stringValidationUtil->isEmpty_1($transformInfoInterface->getStoreName_0())))) {
                return (new \org\allbinary\logic\visual\transform\info\objectConfig\GenericStoreTransformInfoObjectConfig())->jinit_GenericStoreTransformInfoObjectConfig_2($abeClientInformation, $transformInfoInterface);
            } else {
                return (new \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfig())->jinit_TransformInfoObjectConfig_1($transformInfoInterface);
            }
        } catch (\Throwable $jxN72980) {
            $jcN72980 = \JR::caught($jxN72980);
            if (($jcN72980 instanceof \java\lang\Exception)) {
                $e = $jcN72980;
            $error = 'Failed To Get Instance: ';
            if (($transformInfoInterface !== null)) {
                $error = (\JR::s($error) . \JR::s($transformInfoInterface->getName_0()));
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this->getInstance_0(), $this->commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN72980;
            }
        }
    }
    public function getInstance_3_AbeClientInformationInterface_TransformInfoInterface_Document($abeClientInformation, $transformInfoInterface, $document) {
        try {
            $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
            if ((($transformInfoInterface !== null) && (!$stringValidationUtil->isEmpty_1($transformInfoInterface->getStoreName_0())))) {
                return (new \org\allbinary\logic\visual\transform\info\objectConfig\GenericStoreTransformInfoObjectConfig())->jinit_GenericStoreTransformInfoObjectConfig_3($abeClientInformation, $transformInfoInterface, $document);
            } else {
                return (new \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfig())->jinit_TransformInfoObjectConfig_2($transformInfoInterface, $document);
            }
        } catch (\Throwable $jxN73576) {
            $jcN73576 = \JR::caught($jxN73576);
            if (($jcN73576 instanceof \java\lang\Exception)) {
                $e = $jcN73576;
            $error = 'Failed To Get Instance: ';
            if (($transformInfoInterface !== null)) {
                $error = (\JR::s($error) . \JR::s($transformInfoInterface->getName_0()));
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this->getInstance_0(), 'getInstance(document)', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN73576;
            }
        }
    }
    public function getInstance_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'AbeClientInformationInterface') && \JR::isA($a2, 'TransformInfoInterface') && \JR::isA($a3, 'AbPath')) {
            return $this->getInstance_3_AbeClientInformationInterface_TransformInfoInterface_AbPath($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'AbeClientInformationInterface') && \JR::isA($a2, 'TransformInfoInterface') && \JR::isA($a3, 'Document')) {
            return $this->getInstance_3_AbeClientInformationInterface_TransformInfoInterface_Document($a1, $a2, $a3);
        }
        return $this->getInstance_3_AbeClientInformationInterface_TransformInfoInterface_AbPath($a1, $a2, $a3);
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigAndManipulatorFactory::jclinit();

