<?php
// Generated Code Do Not Modify
namespace views\compound\objectConfig;

class CompoundContextTransformInfoObjectConfig extends \org\allbinary\logic\visual\transform\info\objectConfig\GenericStoreTransformInfoObjectConfig {
    public $logUtil = null;
    public static $jci_CompoundContextTransformInfoObjectConfig = false;

    public static function jclinit() {
        if (self::$jci_CompoundContextTransformInfoObjectConfig) {
            return;
        }
        self::$jci_CompoundContextTransformInfoObjectConfig = true;
    }

    public function initFields_CompoundContextTransformInfoObjectConfig() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CompoundContextTransformInfoObjectConfig_2($abeClientInformation, $transformInfoInterface) {
        $this->jinit_GenericStoreTransformInfoObjectConfig_2($abeClientInformation, $transformInfoInterface);
        $this->initFields_CompoundContextTransformInfoObjectConfig();
        return $this;
    }
    public function jinit_CompoundContextTransformInfoObjectConfig_3($abeClientInformation, $transformInfoInterface, $document) {
        $this->jinit_GenericStoreTransformInfoObjectConfig_3($abeClientInformation, $transformInfoInterface, $document);
        $this->initFields_CompoundContextTransformInfoObjectConfig();
        $this->setDocument_1($this->generate_1($this->toXmlDoc_0()));
        return $this;
    }
    public function jinit_CompoundContextTransformInfoObjectConfig_4($abeClientInformation, $transformInfoInterface, $name, $type) {
        $this->jinit_GenericStoreTransformInfoObjectConfig_4($abeClientInformation, $transformInfoInterface, $name, $type);
        $this->initFields_CompoundContextTransformInfoObjectConfig();
        $this->setDocument_1($this->generate_1($this->toXmlDoc_0()));
        return $this;
    }
    public function get_0() {
        $storeName = $this->getTransformInfoInterface_0()->getStoreName_0();
        $httpTransformInfoInterface = $this->getTransformInfoInterface_0();
        $templateNameOverride = \org\allbinary\logic\string\StringUtil::getInstance_0()->getNonNull_1($httpTransformInfoInterface->getPropertiesHashMap_0()->get_1(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->PARTIAL));
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($storeName);
        $stringBuffer->append_1($templateNameOverride);
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1(\org\allbinary\logic\visual\transform\info\RootTransformInfoData::$NAME);
        $rootComponentInterface = \org\allbinary\logic\visual\transform\TransformFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $stringBuffer->toString_0(), $this->getTransformInfoInterface_0());
        $viewVector = $this->getTransformDomNodes_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Root View Called with: ' . ($viewVector->size_0())), $this, 'get(transformInfoInterface)');
        }
        $rootView = $rootComponentInterface->view_0();
        $startXMLHeader = "<xsl:text disable-output-escaping=\"yes\" ><![CDATA[";
        $endXMLHeader = ']]></xsl:text>';
        $size = $viewVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $objectConfigTransformInfoDomNode = $viewVector->get_1($index);
            $templateKey = $objectConfigTransformInfoDomNode->getReplaceKey_0();
            $componentInterface = \org\allbinary\logic\visual\transform\TransformFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $objectConfigTransformInfoDomNode->getTransformInfoInterface_0()->getName_0(), $this->getTransformInfoInterface_0());
            $replacementViewString = $componentInterface->view_0();
            $replacementViewString = \org\allbinary\data\tree\dom\document\DocumentToNode::convertDocumentToNodeString_1($replacementViewString);
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1($startXMLHeader);
            $stringBuffer->append_1($replacementViewString);
            $stringBuffer->append_1($endXMLHeader);
            $templateValue = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1('Replacing: ');
                $stringBuffer->append_1($templateKey);
                $stringBuffer->append_1(' with ');
                $stringBuffer->append_1($templateValue);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'get()');
            }
            $replace = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_2($templateKey, $templateValue);
            $rootView = $replace->all_1($rootView);
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('End: Result of a compound view: ' . \JR::s($rootView)), $this, 'get()');
        }
        return $rootView;
    }
    public function createInputStream_0() {
        $completeTemplateViewBytes = \JS::getBytes_0($this->get_0());
        $bais = (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($completeTemplateViewBytes);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Template: ' . \JR::s(\JS::toString_0(\JR::newString($completeTemplateViewBytes)))), $this, 'createInputStream()');
        }
        return $bais;
    }
}

\views\compound\objectConfig\CompoundContextTransformInfoObjectConfig::jclinit();

