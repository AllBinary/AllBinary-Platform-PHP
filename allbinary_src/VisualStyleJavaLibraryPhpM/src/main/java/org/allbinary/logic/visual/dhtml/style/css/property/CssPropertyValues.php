<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css\property;

class CssPropertyValues extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $propertyValueVector = null;
    public static $jci_CssPropertyValues = false;

    public static function jclinit() {
        if (self::$jci_CssPropertyValues) {
            return;
        }
        self::$jci_CssPropertyValues = true;
    }

    public function initFields_CssPropertyValues() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CssPropertyValues_0() {
        $this->jinit_Object_0();
        $this->initFields_CssPropertyValues();
        $this->propertyValueVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_CssPropertyValues_1($node) {
        $this->jinit_Object_0();
        $this->initFields_CssPropertyValues();
        $indexPropertyValueHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $this->propertyValueVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $cssPropertyNodeVector = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodes_2(\org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyValueData::getInstance_0()->NAME, $node->getChildNodes_0());
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->STYLE)) {
            $this->logUtil->putF_3(('Number Of Properties: ' . ($cssPropertyNodeVector->size_0())), $this, 'CssProperties()');
        }
        $size = $cssPropertyNodeVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $cssPropertyValueNode = $cssPropertyNodeVector->get_1($index);
            $valueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\data\tree\dom\DomData::$VALUE, $cssPropertyValueNode->getChildNodes_0());
            $propertyValue = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($valueNode);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->STYLE)) {
                $this->logUtil->putF_3(('Property Value: ' . \JR::s($propertyValue)), $this, 'CssProperties()');
            }
            $indexNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\data\tree\dom\DomData::$INDEX, $cssPropertyValueNode->getChildNodes_0());
            $indexValue = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($indexNode);
            $indexPropertyValueHashMap->put_2($indexValue, $propertyValue);
        }
        $size2 = $indexPropertyValueHashMap->keySet_0()->size_0();
        $index = 0;
        for (; ($index < $size2); $index = \JR::i32($index + 1)) {
            $indexInt = \JR::box('Integer', $index);
            $propertyValue = $indexPropertyValueHashMap->get_1(\JN::toString_0($indexInt));
            $this->propertyValueVector->add_1($propertyValue);
        }
        return $this;
    }
    public function toHashMap_0() {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $cssPropertyValueData = \org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyValueData::getInstance_0();
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $size = $this->propertyValueVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $value = $this->propertyValueVector->get_1($index);
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1($cssPropertyValueData->NAME);
            $stringBuffer->append_1($commonSeps->BRACKET_OPEN);
            $stringBuffer->appendint_1($index);
            $stringBuffer->append_1($commonSeps->BRACKET_CLOSE);
            $hashMap->put_2($stringBuffer->toString_0(), $value);
            $index = \JR::i32($index + 1);
        }
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $hashMap = $this->toHashMap_0();
            $this->logUtil->putF_3(('CssPropertyValues HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toXmlNode()');
        }
        return \org\allbinary\data\tree\dom\ModDomHelper::createNameValueIndexNodes_4($document, \org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyData::getInstance_0()->VALUES, \org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyValueData::getInstance_0()->NAME, $this->propertyValueVector);
    }
}

\org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyValues::jclinit();

