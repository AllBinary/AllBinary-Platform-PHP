<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\dom;

class TransformInfoPropertiesDocument extends \java\lang\Object_ {
    public $logUtil = null;
    public $document = null;
    public static $jci_TransformInfoPropertiesDocument = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoPropertiesDocument) {
            return;
        }
        self::$jci_TransformInfoPropertiesDocument = true;
    }

    public function initFields_TransformInfoPropertiesDocument() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TransformInfoPropertiesDocument_1($filePath) {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoPropertiesDocument();
        $xmlFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($filePath);
        $this->document = \org\allbinary\data\tree\dom\document\DomDocumentFileHelper::createDocument_1($xmlFile);
        return $this;
    }
    public function toTransformInfoPropertiesHashMap_0() {
        try {
            $transformInfoPropertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $transformInfosNode = $this->document->getElementsByTagName_1(\org\allbinary\logic\visual\transform\info\TransformInfosData::getInstance_0()->NAME)->item_1(0);
            $transformInfosChildNodeList = $transformInfosNode->getChildNodes_0();
            $transformInfoNodeVector = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodes_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME, $transformInfosChildNodeList);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Size: ' . ($transformInfoNodeVector->size_0())), $this, 'toTransformInfoPropertiesHashMap()');
            }
            $size = $transformInfoNodeVector->size_0();
            $node = null;
            $transformInfoProperties = null;
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $node = $transformInfoNodeVector->get_1($index);
                $transformInfoProperties = \org\allbinary\logic\visual\transform\info\TransformInfoPropertiesFactory::getInstance_0()->getInstance_1($node);
                $transformInfoPropertiesHashMap->put_2($transformInfoProperties->getName_0(), $transformInfoProperties);
            }
            return $transformInfoPropertiesHashMap;
        } catch (\Throwable $jxN71327) {
            $jcN71327 = \JR::caught($jxN71327);
            if (($jcN71327 instanceof \java\lang\Exception)) {
                $e = $jcN71327;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'toTransformInfoPropertiesHashMap()', $e);
            }
            return null;
            } else {
                throw $jxN71327;
            }
        }
    }
}

\org\allbinary\logic\visual\transform\info\dom\TransformInfoPropertiesDocument::jclinit();

