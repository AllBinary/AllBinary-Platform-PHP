<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\configuration;

class InputAutomationConfigurationFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $inputAutomationConfiguration = null;
    public static $jci_InputAutomationConfigurationFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InputAutomationConfigurationFactory) {
            return;
        }
        self::$jci_InputAutomationConfigurationFactory = true;
        self::$instance = (new \org\allbinary\input\automation\configuration\InputAutomationConfigurationFactory())->jinit_InputAutomationConfigurationFactory_0();
    }

    public function initFields_InputAutomationConfigurationFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->inputAutomationConfiguration = null;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_InputAutomationConfigurationFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationConfigurationFactory();
        return $this;
    }
    public function init_1($abeClientInformation) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $INPUT_AUTOMATION_CONFIGURATION = 'InputAutomationConfiguration';
        $file = \org\allbinary\input\automation\configuration\InputAutomationConfiguration::getFile_0();
        if ($file->isFile_0()) {
            $logUtil->putF_3('LoadingConfiguration', $INPUT_AUTOMATION_CONFIGURATION, $commonStrings->INIT);
            $jaxbContext = \javax\xml\bind\JAXBContext::newInstance_1(\JR::classOf('\org\allbinary\input\automation\configuration\InputAutomationConfiguration'));
            $unmarshaller = $jaxbContext->createUnmarshaller_0();
            $root = $unmarshaller->unmarshal_2((new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1((new \java\io\FileInputStream())->jinit_FileInputStream_1($file)), \JR::classOf('\org\allbinary\input\automation\configuration\InputAutomationConfiguration'));
            $this->inputAutomationConfiguration = $root->getValue_0();
            $inputAutomationModuleConfigurationList = $this->inputAutomationConfiguration->getInputAutomationModuleConfigurationList_0();
            $logUtil->putF_3(((('isInstalled: ' . \JR::bstr($this->inputAutomationConfiguration->isInstalled_0())) . ' inputAutomationModuleConfigurationList: ') . \JR::str($inputAutomationModuleConfigurationList)), $INPUT_AUTOMATION_CONFIGURATION, $commonStrings->INIT);
            if (($inputAutomationModuleConfigurationList !== null)) {
                $size = $inputAutomationModuleConfigurationList->size_0();
                $inputAutomationModuleConfiguration = null;
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $inputAutomationModuleConfiguration = $inputAutomationModuleConfigurationList->get_1($index);
                    $inputAutomationModuleConfiguration->init_1($abeClientInformation);
                }
            }
            $logUtil->putF_3('LoadedConfiguration', $INPUT_AUTOMATION_CONFIGURATION, $commonStrings->INIT);
        } else {
            $logUtil->putF_3('New Configuration', $INPUT_AUTOMATION_CONFIGURATION, $commonStrings->INIT);
            $this->inputAutomationConfiguration = (new \org\allbinary\input\automation\configuration\InputAutomationConfiguration())->jinit_InputAutomationConfiguration_0();
        }
    }
}

\org\allbinary\input\automation\configuration\InputAutomationConfigurationFactory::jclinit();

