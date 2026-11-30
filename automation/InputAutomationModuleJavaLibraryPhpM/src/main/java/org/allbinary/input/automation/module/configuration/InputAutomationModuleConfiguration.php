<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\configuration;

class InputAutomationModuleConfiguration extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $className = null;
    public $name = null;
    public $inputAutomationModuleInterface = null;
    public static $jci_InputAutomationModuleConfiguration = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationModuleConfiguration) {
            return;
        }
        self::$jci_InputAutomationModuleConfiguration = true;
    }

    public function initFields_InputAutomationModuleConfiguration() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationModuleConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationModuleConfiguration();
        return $this;
    }
    public function jinit_InputAutomationModuleConfiguration_2($abeClientInformation, $node) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationModuleConfiguration();
        $this->init_2($abeClientInformation, $node);
        return $this;
    }
    public function jinit_InputAutomationModuleConfiguration_3($abeClientInformation, $name, $className) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationModuleConfiguration();
        $this->setName_1($name);
        $this->setClassName_1($className);
        $this->init_1($abeClientInformation);
        return $this;
    }
    public function jinit_InputAutomationModuleConfiguration_1($inputAutomationModuleInterface) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationModuleConfiguration();
        $this->setInputAutomationModuleInterface_1($inputAutomationModuleInterface);
        $this->setClassName_1(\JR::getClass($this->inputAutomationModuleInterface)->getName_0());
        return $this;
    }
    public function init_2($abeClientInformation, $node) {
        $nodeList = $node->getChildNodes_0();
        if (($nodeList !== null)) {
            $classNameNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\DynamicObjectData::$NAME, $nodeList);
            if (($classNameNode !== null)) {
                $this->setClassName_1(\org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($classNameNode));
                $this->init_1($abeClientInformation);
            } else {
                $this->logUtil->putF_3('Class Node Null', $this, $this->commonStrings->INIT);
            }
        } else {
            $this->logUtil->putF_3((\JR::s(\org\allbinary\input\automation\InputAutomationData::$NAME) . ' Node Has No Children'), $this, 'Contructor');
        }
    }
    public function init_1($abeClientInformation) {
        try {
            $this->logUtil->putF_3(('Name: ' . \JR::s($this->getName_0())), $this, $this->commonStrings->INIT);
            $this->logUtil->putF_3(('ClassName: ' . \JR::s($this->className)), $this, $this->commonStrings->INIT);
            $this->setInputAutomationModuleInterface_1(\org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_0()->getInstance_2($abeClientInformation, $this->getClassName_0()));
        } catch (\Throwable $jxN70735) {
            $jcN70735 = \JR::caught($jxN70735);
            if (($jcN70735 instanceof \java\lang\Exception)) {
                $e = $jcN70735;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->INIT, $e);
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
            } else {
                throw $jxN70735;
            }
        }
    }
    public function toDomNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\input\automation\module\InputAutomationModuleData::$NAME);
        $classNameNode = \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, \org\allbinary\business\DynamicObjectData::$NAME, $this->getClassName_0());
        $node->appendChild_1($classNameNode);
        return $node;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setName_1($name) {
        $this->logUtil->putF_3(('Name: ' . \JR::s($name)), $this, 'setName');
        $this->name = $name;
    }
    public function getClassName_0() {
        return $this->className;
    }
    public function setClassName_1($className) {
        $this->logUtil->putF_3(('ClassName : ' . \JR::s($className)), $this, 'setClassName');
        $this->className = $className;
    }
    public function getInputAutomationModuleInterface_0() {
        return $this->inputAutomationModuleInterface;
    }
    public function setInputAutomationModuleInterface_1($inputAutomationModuleInterface) {
        $this->logUtil->putF_3(('InputAutomationModuleFactoryInterface : ' . \JR::str($inputAutomationModuleInterface)), $this, 'setInputAutomationModuleInterface');
        $this->inputAutomationModuleInterface = $inputAutomationModuleInterface;
        $this->setName_1($this->inputAutomationModuleInterface->getName_0());
    }
}

\org\allbinary\input\automation\module\configuration\InputAutomationModuleConfiguration::jclinit();

