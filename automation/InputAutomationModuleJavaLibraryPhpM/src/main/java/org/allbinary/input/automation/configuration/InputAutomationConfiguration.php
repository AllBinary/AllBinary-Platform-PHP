<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\configuration;

class InputAutomationConfiguration extends \java\lang\Object_ {
    public $logUtil = null;
    public $installed = false;
    public $inputAutomationModuleConfigurationList = null;
    public static $jci_InputAutomationConfiguration = false;
    public static $FILENAME = 'InputAutomationConfig.xml';

    public static function jclinit() {
        if (self::$jci_InputAutomationConfiguration) {
            return;
        }
        self::$jci_InputAutomationConfiguration = true;
    }

    public function initFields_InputAutomationConfiguration() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationConfiguration();
        return $this;
    }
    public static function getFile_0() {
        return (new \java\io\File())->jinit_File_1(self::$FILENAME);
    }
    public function isInstalled_0() {
        return $this->installed;
    }
    public function setInstalled_1($installed) {
        $this->installed = $installed;
        $this->logUtil->putF_3(('Installed: ' . \JR::bstr($installed)), $this, 'setIntalled');
    }
    public function getInputAutomationModuleConfigurationList_0() {
        return $this->inputAutomationModuleConfigurationList;
    }
    public function save_0() {
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
        $file = (new \java\io\File())->jinit_File_1(self::$FILENAME);
        \org\allbinary\logic\io\file\FileUtil::getInstance_0()->copy_2((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($file->getAbsolutePath_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING), (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s($file->getAbsolutePath_0()) . '.bak.xml'), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING));
        $jaxbContext = \javax\xml\bind\JAXBContext::newInstance_1(\JR::classOf('\org\allbinary\input\automation\configuration\InputAutomationConfiguration'));
        $marshaller = $jaxbContext->createMarshaller_0();
        $marshaller->setProperty_2(\javax\xml\bind\Marshaller::$JAXB_FORMATTED_OUTPUT, true);
        $marshaller->marshal_2($this, $document);
        \org\allbinary\data\tree\dom\document\DomDocumentFileHelper::save_2(\org\allbinary\logic\io\file\FileWrapperUtil::wrapFile_1($file), $document);
    }
}

\org\allbinary\input\automation\configuration\InputAutomationConfiguration::jclinit();

