<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\template\objectConfig;

class InsertTemplateCustomizerTransformInfoObjectConfig extends \views\business\context\modules\storefront\customizer\template\objectConfig\NoTemplateTransformInfoObjectConfig {
    public $logUtil = null;
    public static $jci_InsertTemplateCustomizerTransformInfoObjectConfig = false;

    public static function jclinit() {
        if (self::$jci_InsertTemplateCustomizerTransformInfoObjectConfig) {
            return;
        }
        self::$jci_InsertTemplateCustomizerTransformInfoObjectConfig = true;
    }

    public function initFields_InsertTemplateCustomizerTransformInfoObjectConfig() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InsertTemplateCustomizerTransformInfoObjectConfig_1($transformInfoInterface) {
        $this->jinit_NoTemplateTransformInfoObjectConfig_1($transformInfoInterface);
        $this->initFields_InsertTemplateCustomizerTransformInfoObjectConfig();
        return $this;
    }
    public function jinit_InsertTemplateCustomizerTransformInfoObjectConfig_2($transformInfoInterface, $document) {
        $this->jinit_NoTemplateTransformInfoObjectConfig_2($transformInfoInterface, $document);
        $this->initFields_InsertTemplateCustomizerTransformInfoObjectConfig();
        $this->setDocument_1($this->generate_1($this->toXmlDoc_0()));
        return $this;
    }
    public function jinit_InsertTemplateCustomizerTransformInfoObjectConfig_3($transformInfoInterface, $name, $type) {
        $this->jinit_NoTemplateTransformInfoObjectConfig_3($transformInfoInterface, $name, $type);
        $this->initFields_InsertTemplateCustomizerTransformInfoObjectConfig();
        $this->setDocument_1($this->generate_1($this->toXmlDoc_0()));
        return $this;
    }
    public function set_1($aParentViewName) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Setting: ' . \JR::s($aParentViewName)), $this, 'set()');
        }
        $document = $this->toXmlDoc_0();
        $parentComponentsNodeList = $document->getElementsByTagName_1(\org\allbinary\logic\visual\transform\info\TransformInfosData::getInstance_0()->NAME);
        if ((($parentComponentsNodeList !== null) && ($parentComponentsNodeList->getLength_0() > 0))) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('Replacing', $this, 'set()');
            }
            $componentNode = $parentComponentsNodeList->item_1(0)->getChildNodes_0()->item_1(0);
            if (($componentNode !== null)) {
                $document->removeChild_1($componentNode);
            }
            $parentComponentsNodeList->item_1(0)->appendChild_1((new \org\allbinary\logic\visual\transform\info\TransformInfoDomNodeView())->jinit_TransformInfoDomNodeView_1($aParentViewName)->toXmlNode_1($document));
        } else {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('Setting', $this, 'set()');
            }
            $objectConfigNode = $document->getElementsByTagName_1(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->NAME)->item_1(0);
            $parentComponentsNode = $document->createElement_1(\org\allbinary\logic\visual\transform\info\TransformInfosData::getInstance_0()->NAME);
            $objectConfigNode->appendChild_1($parentComponentsNode);
            $transformInfoDomNodeView = (new \org\allbinary\logic\visual\transform\info\TransformInfoDomNodeView())->jinit_TransformInfoDomNodeView_1($aParentViewName);
            $parentComponentsNode->appendChild_1($transformInfoDomNodeView->toXmlNode_1($document));
        }
    }
}

\views\business\context\modules\storefront\customizer\template\objectConfig\InsertTemplateCustomizerTransformInfoObjectConfig::jclinit();

