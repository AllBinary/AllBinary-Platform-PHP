<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping;

class ShippingMethodsFactory extends \java\lang\Object_ {
    public $defaultShippingMethodInterface = null;
    public $document = null;
    public $shippingVector = null;
    public static $jci_ShippingMethodsFactory = false;
    public static $SHIPPINGMETHODSFILEPATHSTRING = null;
    public static $SHIPPINGMETHODSFILENAME = 'shippingMethods.xml';

    public static function jclinit() {
        if (self::$jci_ShippingMethodsFactory) {
            return;
        }
        self::$jci_ShippingMethodsFactory = true;
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $sep = \org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR;
        $stringBuffer->append_1($sep);
        $stringBuffer->append_1('generic');
        $stringBuffer->append_1($sep);
        $stringBuffer->append_1('shipping');
        $stringBuffer->append_1($sep);
        self::$SHIPPINGMETHODSFILEPATHSTRING = $stringBuffer->toString_0();
    }

    public function initFields_ShippingMethodsFactory() {
        return $this;
    }
    
    public function jinit_ShippingMethodsFactory_2($abeClientInformation, $storeFrontInterface) {
        $this->jinit_Object_0();
        $this->initFields_ShippingMethodsFactory();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $sep = \org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR;
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
        $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
        $stringBuffer->append_1($storeFrontInterface->getName_0());
        $stringBuffer->append_1($sep);
        $stringBuffer->append_1(self::$SHIPPINGMETHODSFILEPATHSTRING);
        $abPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), self::$SHIPPINGMETHODSFILENAME);
        $data = (new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::getInstance_0()->ENCRYPTED_EXTENSION)->get_1($abPath);
        $this->document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($data);
        $this->shippingVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $nodeList = $this->document->getElementsByTagName_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodsData::$NAME);
        $index = 0;
        for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $node = $nodeList->item_1($index);
            $shippingMethodNodeChildren = $node->getChildNodes_0();
            $shippingMethodNameNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$NAME, $shippingMethodNodeChildren);
            $classNameNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\DynamicObjectData::$NAME, $shippingMethodNameNode->getChildNodes_0());
            $shippingMethodClassName = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($classNameNode);
            $shippingMethodInterface = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_2($abeClientInformation, $shippingMethodClassName);
            $this->shippingVector->add_1($shippingMethodInterface);
            $defaultShippingMethodNameNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$DEFAULT, $shippingMethodNameNode->getChildNodes_0());
            $defaultShippingMethodNameNodeValue = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($defaultShippingMethodNameNode);
            if ((($defaultShippingMethodNameNodeValue !== null) && (\JS::compareTo_1($defaultShippingMethodNameNodeValue, \org\allbinary\business\user\commerce\shipping\ShippingMethodData::$DEFAULT) == 0))) {
                $this->defaultShippingMethodInterface = $shippingMethodInterface;
            }
        }
        if (($this->shippingVector->size_0() < 1)) {
            $this->defaultShippingMethodInterface = (new \org\allbinary\business\user\commerce\shipping\modules\BasicWeightShippingModuleView())->jinit_BasicWeightShippingModuleView_0();
            $this->shippingVector->add_1($this->defaultShippingMethodInterface);
            $this->shippingVector->add_1((new \org\allbinary\business\user\commerce\shipping\modules\NoShippingModuleView())->jinit_NoShippingModuleView_0());
        }
        return $this;
    }
    public function getInstance_0() {
        return $this->shippingVector;
    }
    public function getDefaultInstance_0() {
        return $this->defaultShippingMethodInterface;
    }
}

\org\allbinary\business\user\commerce\shipping\ShippingMethodsFactory::jclinit();

