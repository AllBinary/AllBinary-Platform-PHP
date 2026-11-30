<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\tax;

class TaxFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $TAXATIONFILENAME = null;
    public static $jci_TaxFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TaxFactory) {
            return;
        }
        self::$jci_TaxFactory = true;
        self::$instance = (new \org\allbinary\business\user\commerce\money\tax\TaxFactory())->jinit_TaxFactory_0();
    }

    public function initFields_TaxFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->TAXATIONFILENAME = 'taxationMethod.xml';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TaxFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TaxFactory();
        return $this;
    }
    public function getInstance_2($abeClientInformation, $storeFrontInterface) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
        $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
        $stringBuffer->append_1($storeFrontInterface->getName_0());
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $stringBuffer->append_1('generic');
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $stringBuffer->append_1('taxes');
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $abPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), $this->TAXATIONFILENAME);
        $transformInfoObjectConfigData = \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0();
        $data = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2($transformInfoObjectConfigData->UNCRYPTED_EXTENSION, $transformInfoObjectConfigData->ENCRYPTED_EXTENSION)->get_1($abPath);
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($data);
        $taxNameNodeList = $document->getElementsByTagName_1(\org\allbinary\business\user\commerce\money\tax\components\TaxData::$NAME);
        $index = 0;
        for (; ($index < $taxNameNodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $node = $taxNameNodeList->item_1($index);
            $nodeList = $node->getChildNodes_0();
            if (($nodeList !== null)) {
                $classNameNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\DynamicObjectData::$NAME, $nodeList);
                if (($classNameNode !== null)) {
                    $className = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($classNameNode);
                    return \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_2($abeClientInformation, $className);
                } else {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAX)) {
                        $this->logUtil->putF_3('Class Node Null', $this, $this->commonStrings->GET_INSTANCE);
                    }
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAX)) {
                    $this->logUtil->putF_3('Tax Name Node Node Children', $this, $this->commonStrings->GET_INSTANCE);
                }
            }
        }
        return (new \org\allbinary\business\user\commerce\money\tax\modules\SimpleStateTaxModule())->jinit_SimpleStateTaxModule_0();
    }
}

\org\allbinary\business\user\commerce\money\tax\TaxFactory::jclinit();

