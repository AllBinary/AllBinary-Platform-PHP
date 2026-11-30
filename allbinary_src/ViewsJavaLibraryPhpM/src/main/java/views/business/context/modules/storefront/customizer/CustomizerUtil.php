<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer;

class CustomizerUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_CustomizerUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CustomizerUtil) {
            return;
        }
        self::$jci_CustomizerUtil = true;
        self::$instance = (new \views\business\context\modules\storefront\customizer\CustomizerUtil())->jinit_CustomizerUtil_0();
    }

    public function initFields_CustomizerUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_CustomizerUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_CustomizerUtil();
        return $this;
    }
    public function getTransformInfoInterfaceToCustomize_2($customizerTransformInfoInterface, $transformInfoInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($customizerTransformInfoInterface->getName_0())), $this, 'getTransformInfoInterfaceToCustomize()');
        }
        $transformInfoEntityInterface = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0();
        $viewName = $transformInfoInterface->getName_0();
        $httpTransformInfoInterface = $customizerTransformInfoInterface;
        $customizedTransformInfoInterface = $transformInfoEntityInterface->get_3($viewName, $httpTransformInfoInterface->getPropertiesHashMap_0(), $httpTransformInfoInterface->getPageContext_0());
        return $customizedTransformInfoInterface;
    }
    public function getTransformInfoObjectConfigComponentNodesToCustomize_2($customizerTransformInfoInterface, $transformInfoInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($customizerTransformInfoInterface->getName_0())), $this, 'getTransformInfoObjectConfigComponentNodesToCustomize()');
        }
        $transformInfoEntityInterface = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0();
        $viewName = $transformInfoInterface->getName_0();
        $httpTransformInfoInterface = $customizerTransformInfoInterface;
        $customizedTransformInfoInterface = $transformInfoEntityInterface->get_3($viewName, $httpTransformInfoInterface->getPropertiesHashMap_0(), $httpTransformInfoInterface->getPageContext_0());
        return $this->getTransformInfoObjectConfigComponentNodes_1($customizedTransformInfoInterface);
    }
    public function getTransformInfoObjectConfigComponentNodes_1($transformInfoInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'getTransformInfoObjectConfigComponentNodes()');
        }
        $transformInfoObjectConfigInterface = $transformInfoInterface->getObjectConfigInterface_0();
        return $transformInfoObjectConfigInterface->getTransforms_0();
    }
    public function getTransformInfoObjectConfigGroupComponentNodes_1($transformInfoInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'getTransformInfoObjectConfigComponentNodes()');
        }
        $transformInfoObjectConfigInterface = $transformInfoInterface->getObjectConfigInterface_0();
        return $transformInfoObjectConfigInterface->getGroupTransforms_0();
    }
    public function insert_2($transformInfoInterface, $domNodeInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'insert()');
        }
        $transformInfoEntityInterface = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0();
        $allViewsToBeModified = $this->getTransformInfoObjectConfigGroupComponentNodes_1($transformInfoInterface);
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
        $document->appendChild_1($domNodeInterface->toXmlNode_1($document));
        $documentString = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document);
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer->append_1('Total Views For Modification: ');
            $stringBuffer->appendint_1($allViewsToBeModified->size_0());
            $stringBuffer->append_1(' New Xml/Data: ');
            $stringBuffer->append_1($documentString);
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'insert()');
        }
        $transformInfoInterface->setData_1($documentString);
        $size = $allViewsToBeModified->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $transformInfo = $allViewsToBeModified->get_1($index);
            $viewNameOfViewToBeModified = $transformInfo->getName_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1($transformInfoInterface->getName_0());
                $stringBuffer->append_1(' is modifying view: ');
                $stringBuffer->append_1($viewNameOfViewToBeModified);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'insert()');
            }
            $httpTransformInfoInterface = $transformInfoInterface;
            $specifiedTransformInfoInterface = $transformInfoEntityInterface->get_3($viewNameOfViewToBeModified, $httpTransformInfoInterface->getPropertiesHashMap_0(), $httpTransformInfoInterface->getPageContext_0());
            if (($specifiedTransformInfoInterface === null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $stringBuffer->delete_2(0, $stringBuffer->length_0());
                    $stringBuffer->append_1($transformInfoInterface->getName_0());
                    $stringBuffer->append_1(' is unable to add data to view: ');
                    $stringBuffer->append_1($viewNameOfViewToBeModified);
                    $stringBuffer->append_1(' since it does not exist');
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'insert()');
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3(((\JR::s($transformInfoInterface->getName_0()) . ' is adding data to view: ') . \JR::s($viewNameOfViewToBeModified)), $this, 'insert()');
                }
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $stringBuffer->delete_2(0, $stringBuffer->length_0());
                    $stringBuffer->append_1($viewNameOfViewToBeModified);
                    $stringBuffer->append_1(' is changing data in ');
                    $stringBuffer->append_1(\JV::toString_0($specifiedTransformInfoInterface->getDataFilePath_0()));
                    $stringBuffer->append_1(" to the following data:\n");
                    $stringBuffer->append_1($documentString);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'insert()');
                }
                $this->write_2($specifiedTransformInfoInterface, $documentString);
            }
        }
    }
    public function write_2($specifiedTransformInfoInterface, $documentString) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($specifiedTransformInfoInterface->getName_0())), $this, 'write()');
        }
        $transformInfoEntityInterface = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0();
        $specifiedTransformInfoInterface->setData_1($documentString);
        $transformInfoEntityInterface->update_1($specifiedTransformInfoInterface->toHashMap_0());
    }
    public function getViewDataForComponentsInObjectConfig_1($transformInfoInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'getViewDataForComponentsInObjectConfig()');
        }
        $transformInfoObjectConfigInterface = $transformInfoInterface->getObjectConfigInterface_0();
        $allViewsToBeModified = $transformInfoObjectConfigInterface->getGroupTransforms_0();
        $transformInfoEntityInterface = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0();
        $size = $allViewsToBeModified->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextTransformInfoInterface = $allViewsToBeModified->get_1($index);
            $viewNameOfViewToBeModified = $nextTransformInfoInterface->getName_0();
            $httpTransformInfoInterface = $transformInfoInterface;
            $specifiedTransformInfoInterface = $transformInfoEntityInterface->get_3($viewNameOfViewToBeModified, $httpTransformInfoInterface->getPropertiesHashMap_0(), $httpTransformInfoInterface->getPageContext_0());
            return $specifiedTransformInfoInterface->getDataDocument_0();
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Components Specified in ObjectConfig'));
    }
}

\views\business\context\modules\storefront\customizer\CustomizerUtil::jclinit();

