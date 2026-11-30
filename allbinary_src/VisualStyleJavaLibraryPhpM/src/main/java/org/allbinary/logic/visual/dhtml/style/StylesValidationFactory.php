<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style;

class StylesValidationFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_StylesValidationFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StylesValidationFactory) {
            return;
        }
        self::$jci_StylesValidationFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\style\StylesValidationFactory())->jinit_StylesValidationFactory_0();
    }

    public function initFields_StylesValidationFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StylesValidationFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StylesValidationFactory();
        return $this;
    }
    public function getInstance_1($document) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $nodeList = $document->getElementsByTagName_1(\org\allbinary\logic\visual\dhtml\style\StylesData::getInstance_0()->NAME);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Style Present: ' . \JR::s(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document))), $this, $commonStrings->GET_INSTANCE);
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Styles Present: ' . \JR::str($nodeList->getLength_0())), $this, $commonStrings->GET_INSTANCE);
        }
        $index = 0;
        for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $stylesNode = $nodeList->item_1($index);
            $styleNodeList = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodes_2(\org\allbinary\logic\visual\dhtml\style\StyleData::getInstance_0()->NAME, $stylesNode->getChildNodes_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Number Of Style Nodes Present: ' . ($styleNodeList->size_0())), $this, $commonStrings->GET_INSTANCE);
            }
            $styleNodesIndex = 0;
            for (; ($styleNodesIndex < $styleNodeList->size_0()); $styleNodesIndex = \JR::i32($styleNodesIndex + 1)) {
                $styleNode = $styleNodeList->get_1($styleNodesIndex);
                $cssElementStyleNodeList = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodes_2(\org\allbinary\logic\visual\dhtml\style\css\CssElementData::getInstance_0()->NAME, $styleNode->getChildNodes_0());
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3(('Number Of Element Nodes Present: ' . ($cssElementStyleNodeList->size_0())), $this, $commonStrings->GET_INSTANCE);
                }
                return \org\allbinary\logic\visual\dhtml\style\css\CssElementsValidationFactory::getInstance_1($cssElementStyleNodeList);
            }
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3('No Style Present', $this, $commonStrings->GET_INSTANCE);
        }
        return (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
    }
    public static function getInstance_1($hashMap) {
        $stylesDocument = $hashMap->get_1(\org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$DOCUMENT);
        return \org\allbinary\logic\visual\dhtml\style\StylesValidationFactory::getInstance_0()->getInstance_1($stylesDocument);
    }
}

\org\allbinary\logic\visual\dhtml\style\StylesValidationFactory::jclinit();

