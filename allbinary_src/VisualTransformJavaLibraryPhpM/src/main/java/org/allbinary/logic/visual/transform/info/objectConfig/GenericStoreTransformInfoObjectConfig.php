<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig;

class GenericStoreTransformInfoObjectConfig extends \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfig {
    public $logUtil = null;
    public $abeClientInformation = null;
    public static $jci_GenericStoreTransformInfoObjectConfig = false;

    public static function jclinit() {
        if (self::$jci_GenericStoreTransformInfoObjectConfig) {
            return;
        }
        self::$jci_GenericStoreTransformInfoObjectConfig = true;
    }

    public function initFields_GenericStoreTransformInfoObjectConfig() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GenericStoreTransformInfoObjectConfig_2($abeClientInformation, $transformInfoInterface) {
        $this->jinit_TransformInfoObjectConfig_1($transformInfoInterface);
        $this->initFields_GenericStoreTransformInfoObjectConfig();
        $this->abeClientInformation = $abeClientInformation;
        return $this;
    }
    public function jinit_GenericStoreTransformInfoObjectConfig_3($abeClientInformation, $transformInfoInterface, $document) {
        $this->jinit_TransformInfoObjectConfig_2($transformInfoInterface, $document);
        $this->initFields_GenericStoreTransformInfoObjectConfig();
        $this->abeClientInformation = $abeClientInformation;
        $this->setDocument_1($this->generate_1($this->toXmlDoc_0()));
        return $this;
    }
    public function jinit_GenericStoreTransformInfoObjectConfig_4($abeClientInformation, $transformInfoInterface, $name, $type) {
        $this->jinit_TransformInfoObjectConfig_3($transformInfoInterface, $name, $type);
        $this->initFields_GenericStoreTransformInfoObjectConfig();
        $this->abeClientInformation = $abeClientInformation;
        $this->setDocument_1($this->generate_1($this->toXmlDoc_0()));
        return $this;
    }
    public function generate_1($objectConfigDocument) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('TransformInfo: ');
            if (($this->getTransformInfoInterface_0() !== null)) {
                $stringBuffer->append_1($this->getTransformInfoInterface_0()->getName_0());
            } else {
                $stringBuffer->append_1('No Owner!?#@');
            }
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'generate()');
        }
        $transformInfoHttpStoreInterface = $this->getTransformInfoInterface_0();
        $objectConfigDocumentString = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($objectConfigDocument);
        $replaceHashMap = $this->createReplaceHashMap_2($transformInfoHttpStoreInterface, $objectConfigDocumentString);
        return $this->generate_2($objectConfigDocumentString, $replaceHashMap);
    }
    public function createReplaceHashMap_2($transformInfoHttpStoreInterface, $objectConfigDocumentString) {
        $storeName = $transformInfoHttpStoreInterface->getStoreName_0();
        $hashMap = $this->createHashMap_2($transformInfoHttpStoreInterface, $objectConfigDocumentString);
        $transformInfoObjectConfigData = \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0();
        $hashMap->put_2((\JR::s($transformInfoObjectConfigData->VARKEY) . \JR::s(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME)), $storeName);
        $pageName = \org\allbinary\logic\visual\transform\template\util\TransformTemplateCustomizerUtil::getInstance_0()->getPageNameHack_2($this->getTransformInfoInterface_0()->getName_0(), $storeName);
        $hashMap->put_2((\JR::s($transformInfoObjectConfigData->VARKEY) . \JR::s(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->PARTIAL)), $pageName);
        return $hashMap;
    }
    public function createHashMap_2($transformInfoHttpStoreInterface, $objectConfigDocumentString) {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $storeName = $transformInfoHttpStoreInterface->getStoreName_0();
        $propertiesHashMap = $transformInfoHttpStoreInterface->getPropertiesHashMap_0();
        $templateNameOverride = \org\allbinary\logic\string\StringUtil::getInstance_0()->getNonNull_1($propertiesHashMap->get_1(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->PARTIAL));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('TemplateNameOverride: ' . \JR::s($templateNameOverride)), $this, 'generate()');
        }
        $templateNameStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $templateNameStringBuffer->append_1($storeName);
        $templateNameStringBuffer->append_1($templateNameOverride);
        $templateNameStringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $templateNameStringBuffer->append_1(\org\allbinary\logic\visual\transform\info\RootTransformInfoData::$NAME);
        $templateNameKey = (\JR::s(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->VARKEY) . \JR::s(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->OWNER));
        if ((\JS::indexOf_1($objectConfigDocumentString, $templateNameKey) != -1)) {
            $templateInterface = \org\allbinary\logic\visual\transform\template\TransformTemplateFactory::getInstance_0()->getInstance_4($this->abeClientInformation, $templateNameStringBuffer->toString_0(), $transformInfoHttpStoreInterface->getPropertiesHashMap_0(), $transformInfoHttpStoreInterface->getPageContext_0());
            $selectedTemplate = $templateInterface->getName_0();
            $hashMap->put_2($templateNameKey, $selectedTemplate);
        }
        return $hashMap;
    }
    public function generate_2($objectConfigDocumentString, $hashMap) {
        $replace = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_1($hashMap);
        $newObjectConfigDocument = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($replace->all_1($objectConfigDocumentString));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Final ObjectConfig: ' . \JR::s(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($newObjectConfigDocument))), $this, 'generate()');
        }
        return $newObjectConfigDocument;
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\GenericStoreTransformInfoObjectConfig::jclinit();

