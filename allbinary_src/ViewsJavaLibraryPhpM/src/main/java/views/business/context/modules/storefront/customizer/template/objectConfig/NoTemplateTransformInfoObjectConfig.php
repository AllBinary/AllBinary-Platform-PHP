<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\template\objectConfig;

class NoTemplateTransformInfoObjectConfig extends \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfig {
    public $logUtil = null;
    public static $jci_NoTemplateTransformInfoObjectConfig = false;

    public static function jclinit() {
        if (self::$jci_NoTemplateTransformInfoObjectConfig) {
            return;
        }
        self::$jci_NoTemplateTransformInfoObjectConfig = true;
    }

    public function initFields_NoTemplateTransformInfoObjectConfig() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_NoTemplateTransformInfoObjectConfig_1($transformInfoInterface) {
        $this->jinit_TransformInfoObjectConfig_1($transformInfoInterface);
        $this->initFields_NoTemplateTransformInfoObjectConfig();
        return $this;
    }
    public function jinit_NoTemplateTransformInfoObjectConfig_2($transformInfoInterface, $document) {
        $this->jinit_TransformInfoObjectConfig_2($transformInfoInterface, $document);
        $this->initFields_NoTemplateTransformInfoObjectConfig();
        $this->setDocument_1($this->generate_1($this->toXmlDoc_0()));
        return $this;
    }
    public function jinit_NoTemplateTransformInfoObjectConfig_3($transformInfoInterface, $name, $type) {
        $this->jinit_TransformInfoObjectConfig_3($transformInfoInterface, $name, $type);
        $this->initFields_NoTemplateTransformInfoObjectConfig();
        $this->setDocument_1($this->generate_1($this->toXmlDoc_0()));
        return $this;
    }
    public function generate_1($objectConfigDocument) {
        $docString = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($objectConfigDocument);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Initial ObjectConfig: ' . \JR::s($docString)), $this, 'generate()');
        }
        $storeName = $this->getTransformInfoInterface_0()->getStoreName_0();
        $viewName = $this->getTransformInfoInterface_0()->getName_0();
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $VARKEY = \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->VARKEY;
        $hashMap->put_2((\JR::s($VARKEY) . \JR::s(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME)), $storeName);
        $hashMap->put_2((\JR::s($VARKEY) . \JR::s(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->OWNER)), $viewName);
        $pageName = \org\allbinary\logic\visual\transform\template\util\TransformTemplateCustomizerUtil::getInstance_0()->getPageNameHack_2($this->getTransformInfoInterface_0()->getName_0(), $this->getTransformInfoInterface_0()->getStoreName_0());
        $hashMap->put_2((\JR::s($VARKEY) . \JR::s(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->PARTIAL)), $pageName);
        $replace = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_1($hashMap);
        $newObjectConfigDocument = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($replace->all_1($docString));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Final ObjectConfig: ' . \JR::s(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($newObjectConfigDocument))), $this, 'generate()');
        }
        return $newObjectConfigDocument;
    }
}

\views\business\context\modules\storefront\customizer\template\objectConfig\NoTemplateTransformInfoObjectConfig::jclinit();

