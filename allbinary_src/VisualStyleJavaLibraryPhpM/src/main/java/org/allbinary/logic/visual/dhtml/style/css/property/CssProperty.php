<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css\property;

class CssProperty extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $propertyName = null;
    public $cssPropertyValues = null;
    public static $jci_CssProperty = false;

    public static function jclinit() {
        if (self::$jci_CssProperty) {
            return;
        }
        self::$jci_CssProperty = true;
    }

    public function initFields_CssProperty() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CssProperty_1_String($name) {
        $this->jinit_Object_0();
        $this->initFields_CssProperty();
        $this->propertyName = $name;
        $this->cssPropertyValues = (new \org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyValues())->jinit_CssPropertyValues_0();
        return $this;
    }
    public function jinit_CssProperty_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_CssProperty();
        $propertyNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\data\tree\dom\DomData::$VALUE, $node->getChildNodes_0());
        $this->propertyName = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($propertyNode);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->STYLE)) {
            $this->logUtil->putF_3(('Name: ' . \JR::s($this->getName_0())), $this, 'CssProperty()');
        }
        $propertyValuesNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyData::getInstance_0()->VALUES, $node->getChildNodes_0());
        $this->cssPropertyValues = (new \org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyValues())->jinit_CssPropertyValues_1($propertyValuesNode);
        return $this;
    }
    public function getName_0() {
        return $this->propertyName;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyData::getInstance_0()->NAME, $this->propertyName);
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->toHashMap_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('CssView HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toXmlNode()');
        }
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyData::getInstance_0()->NAME, $this->propertyName);
        $node->appendChild_1($this->cssPropertyValues->toXmlNode_1($document));
        return $node;
    }
    public function jinit_CssProperty_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->jinit_CssProperty_1_String($a1);
        }
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_CssProperty_1_Node($a1);
        }
        return $this->jinit_CssProperty_1_String($a1);
    }
}

\org\allbinary\logic\visual\dhtml\style\css\property\CssProperty::jclinit();

