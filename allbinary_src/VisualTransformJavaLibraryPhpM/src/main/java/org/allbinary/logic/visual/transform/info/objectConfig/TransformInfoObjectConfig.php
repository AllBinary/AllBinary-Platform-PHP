<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig;

class TransformInfoObjectConfig extends \java\lang\Object_ implements \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $ownerTransformInfoInterface = null;
    public $document = null;
    public $outputTypeName = null;
    public static $jci_TransformInfoObjectConfig = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoObjectConfig) {
            return;
        }
        self::$jci_TransformInfoObjectConfig = true;
    }

    public function initFields_TransformInfoObjectConfig() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_TransformInfoObjectConfig_1($transformInfoInterface) {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoObjectConfig();
        $this->ownerTransformInfoInterface = $transformInfoInterface;
        $this->createDocument_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('TransformInfo: ');
            if (($this->ownerTransformInfoInterface !== null)) {
                $stringBuffer->append_1($this->ownerTransformInfoInterface->getName_0());
            } else {
                $stringBuffer->append_1('No Owner!?#@');
            }
            $stringBuffer->append_1("\nConstructed with document: ");
            $stringBuffer->append_1($this->toString_0());
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'Constructor(TransformInfoInterface)');
        }
        return $this;
    }
    public function jinit_TransformInfoObjectConfig_2($transformInfoInterface, $document) {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoObjectConfig();
        $this->ownerTransformInfoInterface = $transformInfoInterface;
        $this->document = $document;
        $node = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2(\org\allbinary\logic\io\OutputTypeData::getInstance_0()->NAME, $this->getRootNode_0()->getChildNodes_0());
        if (($node !== null)) {
            $this->setOutputTypeName_1(\org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($node));
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('TransformInfo: ');
            if (($this->ownerTransformInfoInterface !== null)) {
                $stringBuffer->append_1($this->ownerTransformInfoInterface->getName_0());
            } else {
                $stringBuffer->append_1('No Owner!?#@');
            }
            $stringBuffer->append_1("\nConstructed with document: ");
            $stringBuffer->append_1($this->toString_0());
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'Constructor(TransformInfoInterface, Document)');
        }
        return $this;
    }
    public function jinit_TransformInfoObjectConfig_3($transformInfoInterface, $name, $type) {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoObjectConfig();
        $this->ownerTransformInfoInterface = $transformInfoInterface;
        $this->createDocument_0();
        $configNameAttr = $this->document->createAttribute_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->NAME);
        $configNameAttr->setValue_1($name);
        $objectConfigNode = $this->document->getElementsByTagName_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->NAME)->item_1(0);
        $objectConfigNode->appendChild_1($configNameAttr);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('TransformInfo: ');
            if (($this->ownerTransformInfoInterface !== null)) {
                $stringBuffer->append_1($this->ownerTransformInfoInterface->getName_0());
            } else {
                $stringBuffer->append_1('No Owner!?#@');
            }
            $stringBuffer->append_1("\nConstructed with document: ");
            $stringBuffer->append_1($this->toString_0());
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'Constructor(TransformInfoInterface, name, type)');
        }
        return $this;
    }
    public function createDocument_0() {
        $this->document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
        $objectConfigNode = $this->document->createElement_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->NAME);
        $this->document->appendChild_1($objectConfigNode);
    }
    public function getTransformInfoInterface_0() {
        return $this->ownerTransformInfoInterface;
    }
    public function toXmlDoc_0() {
        return $this->document;
    }
    public function setDocument_1($document) {
        $this->document = $document;
    }
    public function containsView_1($transformInfoInterface) {
        $objectConfigNode = $this->document->getElementsByTagName_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->NAME)->item_1(0);
        $viewNodeList = $objectConfigNode->getChildNodes_0();
        $numberOfViews = $viewNodeList->getLength_0();
        $index = 0;
        for (; ($index < $numberOfViews); $index = \JR::i32($index + 1)) {
            $viewNode = $viewNodeList->item_1($index);
            $viewAttributes = $viewNode->getAttributes_0();
            $attrNode = $viewAttributes->getNamedItem_1(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME);
            if ((\JS::compareTo_1($transformInfoInterface->getName_0(), $attrNode->getValue_0()) == 0)) {
                return true;
            }
        }
        return false;
    }
    public function getTemplateAttributes_0() {
        $componentNode = $this->document->getElementsByTagName_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->NAME)->item_1(0);
        return $componentNode->getAttributes_0();
    }
    public function getName_0() {
        $attrNode = $this->getTemplateAttributes_0()->getNamedItem_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->NAME);
        return $attrNode->getValue_0();
    }
    public function setName_1($name) {
        $attrNode = $this->getTemplateAttributes_0()->getNamedItem_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->NAME);
        $attrNode->setValue_1($name);
    }
    public function getNodeVector_1($nodeName) {
        $componentsNodeList = $this->document->getElementsByTagName_1($nodeName);
        if ((($componentsNodeList !== null) && ($componentsNodeList->getLength_0() > 0))) {
            $viewNodeVector = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodes_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME, $componentsNodeList->item_1(0)->getChildNodes_0());
            $numberOfViews = $viewNodeVector->size_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Number Of ');
                $stringBuffer->append_1($nodeName);
                $stringBuffer->append_1(' Nodes: ');
                $stringBuffer->appendint_1($numberOfViews);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'getNodeVector(nodename)');
            }
            return $viewNodeVector;
        }
        return (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
    }
    public function getTransformDomNodes_1($nodeName) {
        $viewVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $viewNodeVector = $this->getNodeVector_1($nodeName);
        $size = $viewNodeVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $viewNode = $viewNodeVector->get_1($index);
            $viewVector->add_1((new \org\allbinary\logic\visual\transform\info\TransformInfoDomNode())->jinit_TransformInfoDomNode_1($viewNode));
        }
        return $viewVector;
    }
    public function getTransforms_1($nodeName) {
        $viewVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $viewNodeVector = $this->getNodeVector_1($nodeName);
        $size = $viewNodeVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $viewNode = $viewNodeVector->get_1($index);
            $viewVector->add_1((new \org\allbinary\logic\visual\transform\info\TransformInfoDomNode())->jinit_TransformInfoDomNode_1($viewNode)->getTransformInfoInterface_0());
        }
        return $viewVector;
    }
    public function getTransformsGroup_1($group) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Started: ' . \JR::s($group)), $this, 'getTransformsGroup()');
        }
        $viewVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $GROUP = \org\allbinary\logic\visual\transform\info\TransformInfosData::getInstance_0()->GROUP;
        $componentsNodeList = $this->document->getElementsByTagName_1($GROUP);
        if ((($componentsNodeList !== null) && ($componentsNodeList->getLength_0() > 0))) {
            $componentsNode = $componentsNodeList->item_1(0);
            $length = $componentsNodeList->getLength_0();
            $index = 0;
            for (; ($index < $length); $index = \JR::i32($index + 1)) {
                $node = $componentsNodeList->item_1($index);
                $attributes = $node->getAttributes_0();
                $attrNode = $attributes->getNamedItem_1($GROUP);
                $value = $attrNode->getValue_0();
                if ((\JS::compareTo_1($value, $group) == 0)) {
                    $componentsNode = $node;
                    break;
                }
            }
            $viewNodeVector = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodes_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME, $componentsNode->getChildNodes_0());
            $numberOfViews = $viewNodeVector->size_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Number Of Nodes: ' . ($numberOfViews)), $this, 'getTransformsGroup()');
            }
            $size = $viewNodeVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $viewNode = $viewNodeVector->get_1($index);
                $viewVector->add_1((new \org\allbinary\logic\visual\transform\info\TransformInfoDomNode())->jinit_TransformInfoDomNode_1($viewNode));
            }
        } else {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                if (($componentsNodeList === null)) {
                    $this->logUtil->putF_3('Number Of Nodes: NULL', $this, 'getTransformsGroup()');
                } else {
                    $this->logUtil->putF_3('Number Of Nodes: 0', $this, 'getTransformsGroup()');
                }
            }
        }
        return $viewVector;
    }
    public function getTransformDomNodes_0() {
        return $this->getTransformDomNodes_1(\org\allbinary\logic\visual\transform\info\TransformInfosData::getInstance_0()->GROUP);
    }
    public function getTransforms_0() {
        return $this->getTransforms_1(\org\allbinary\logic\visual\transform\info\TransformInfosData::getInstance_0()->NAME);
    }
    public function getGroupTransforms_0() {
        return $this->getTransforms_1(\org\allbinary\logic\visual\transform\info\TransformInfosData::getInstance_0()->GROUP);
    }
    public function getParentTransforms_0() {
        return $this->getTransforms_1(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->PARENT);
    }
    public function getRootNode_0() {
        return $this->document->getElementsByTagName_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->NAME)->item_1(0);
    }
    public function setOutputTypeName_1($outputTypeName) {
        $this->outputTypeName = $outputTypeName;
    }
    public function getOutputTypeName_0() {
        return $this->outputTypeName;
    }
    public function getInputOutputTypeName_0() {
        $node = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\io\InputOutputTypeData::getInstance_0()->NAME, $this->getRootNode_0()->getChildNodes_0());
        return \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($node);
    }
    public function getInputOutputTypeFile_0() {
        $node = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\io\InputOutputTypeData::getInstance_0()->FILE, $this->getRootNode_0()->getChildNodes_0());
        return \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($node);
    }
    public function getImportUriPath_0() {
        $node = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\visual\transform\template\XslData::getInstance_0()->ROOT_IMPORT_URI, $this->getRootNode_0()->getChildNodes_0());
        return \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($node);
    }
    public function toString_0() {
        try {
            if (($this->document !== null)) {
                return \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($this->document);
            } else {
                return null;
            }
        } catch (\Throwable $jxN77972) {
            $jcN77972 = \JR::caught($jxN77972);
            if (($jcN77972 instanceof \java\lang\Exception)) {
                $e = $jcN77972;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->putF_3('DOM Document error', $this, $this->commonStrings->TOSTRING);
            }
            return null;
            } else {
                throw $jxN77972;
            }
        }
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfig::jclinit();

