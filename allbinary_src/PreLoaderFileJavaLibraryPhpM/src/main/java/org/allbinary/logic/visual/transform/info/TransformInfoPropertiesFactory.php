<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoPropertiesFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_TransformInfoPropertiesFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoPropertiesFactory) {
            return;
        }
        self::$jci_TransformInfoPropertiesFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\TransformInfoPropertiesFactory())->jinit_TransformInfoPropertiesFactory_0();
    }

    public function initFields_TransformInfoPropertiesFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoPropertiesFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoPropertiesFactory();
        return $this;
    }
    public function getInstance_1($node) {
        $transformInfoChildNodeList = $node->getChildNodes_0();
        $transformInfoData = \org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0();
        $attributes = $node->getAttributes_0();
        $attrNode = $attributes->getNamedItem_1($transformInfoData->NAME);
        $name = $attrNode->getValue_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->NEXT) . ' View Name: ') . \JR::s($name)), $this, 'toTransformInfoPropertiesHashMap()');
        }
        $labelNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2($transformInfoData->LABEL, $transformInfoChildNodeList);
        $label = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodesValue_1($labelNode);
        if (($label === null)) {
            $label = $name;
        }
        $descriptionNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($transformInfoData->DESCRIPTION, $transformInfoChildNodeList);
        $description = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodesValue_1($descriptionNode);
        $objectFileNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($transformInfoData->OBJECTFILENAME, $transformInfoChildNodeList);
        $objectFileName = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($objectFileNode);
        $objectConfigFileNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($transformInfoData->OBJECTCONFIGFILENAME, $transformInfoChildNodeList);
        $objectConfigFileName = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($objectConfigFileNode);
        $templateFileNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($transformInfoData->TEMPLATEFILENAME, $transformInfoChildNodeList);
        $templateFileName = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($templateFileNode);
        $transformInfoProperties = (new \org\allbinary\logic\visual\transform\info\TransformInfoProperties())->jinit_TransformInfoProperties_6($name, $label, $description, $objectFileName, $objectConfigFileName, $templateFileName);
        return $transformInfoProperties;
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoPropertiesFactory::jclinit();

