<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css;

class CssElementView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $TITLE = null;
    public $DESCRIPTION = null;
    public $value = null;
    public $title = null;
    public $description = null;
    public $cssElementVector = null;
    public $cssPropertyVector = null;
    public static $jci_CssElementView = false;

    public static function jclinit() {
        if (self::$jci_CssElementView) {
            return;
        }
        self::$jci_CssElementView = true;
    }

    public function initFields_CssElementView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->TITLE = 'title';
        $this->DESCRIPTION = 'description';
        return $this;
    }
    public function jinit_CssElementView_0() {
        $this->jinit_Object_0();
        $this->initFields_CssElementView();
        $this->cssPropertyVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->title = $stringUtil->EMPTY_STRING;
        $this->description = $stringUtil->EMPTY_STRING;
        $this->value = $stringUtil->EMPTY_STRING;
        return $this;
    }
    public function jinit_CssElementView_1($node) {
        $this->jinit_Object_0();
        $this->initFields_CssElementView();
        try {
            $valueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\data\tree\dom\DomData::$VALUE, $node->getChildNodes_0());
            $this->value = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($valueNode);
            $titleValueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2($this->TITLE, $node->getChildNodes_0());
            if (($titleValueNode !== null)) {
                $this->title = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($titleValueNode);
            } else {
                $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
                $this->title = $stringUtil->EMPTY_STRING;
            }
            $descriptionValueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2($this->DESCRIPTION, $node->getChildNodes_0());
            if (($descriptionValueNode !== null)) {
                $this->description = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($descriptionValueNode);
            } else {
                $this->description = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Value: ')->append_1($this->value)->append_1("\nTitle: ")->append_1($this->title)->append_1("\nDescription: ")->append_1($this->description)->toString_0(), $this, $this->commonStrings->CONSTRUCTOR);
            }
            $cssElementStyleNodeVector = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodes_2(\org\allbinary\logic\visual\dhtml\style\css\CssElementData::getInstance_0()->NAME, $node->getChildNodes_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Child Css Elements: ' . ($cssElementStyleNodeVector->size_0())), $this, 'CssElementView()');
            }
            $this->cssElementVector = \org\allbinary\logic\visual\dhtml\style\css\CssElementsValidationFactory::getInstance_1($cssElementStyleNodeVector);
            $nodeList = $node->getChildNodes_0();
            $this->cssPropertyVector = \org\allbinary\logic\visual\dhtml\style\css\property\CssPropertiesValidationFactory::getInstance_1($nodeList);
        } catch (\Throwable $jxN71077) {
            $jcN71077 = \JR::caught($jxN71077);
            if (($jcN71077 instanceof \java\lang\Exception)) {
                $e = $jcN71077;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Value: ')->append_1($this->value)->append_1("\nTitle: ")->append_1($this->title)->append_1("\nDescription: ")->append_1($this->description)->toString_0(), $this, $this->commonStrings->CONSTRUCTOR, $e);
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('CssElementView'));
            } else {
                throw $jxN71077;
            }
        }
        return $this;
    }
    public function getValue_0() {
        return $this->value;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\data\tree\dom\DomData::$VALUE, $this->value);
        $hashMap->put_2($this->TITLE, $this->title);
        $hashMap->put_2($this->DESCRIPTION, $this->description);
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->toHashMap_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('CssView HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toXmlNode');
        }
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, \org\allbinary\logic\visual\dhtml\style\css\CssElementData::getInstance_0()->NAME, $hashMap);
        $size = $this->cssPropertyVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $cssPropertyDomNodeInterface = $this->cssPropertyVector->get_1($index);
            $node->appendChild_1($cssPropertyDomNodeInterface->toXmlNode_1($document));
        }
        $size2 = $this->cssElementVector->size_0();
        $index = 0;
        for (; ($index < $size2); $index = \JR::i32($index + 1)) {
            $cssElementDomNodeInterface = $this->cssElementVector->get_1($index);
            $node->appendChild_1($cssElementDomNodeInterface->toXmlNode_1($document));
        }
        return $node;
    }
}

\org\allbinary\logic\visual\dhtml\style\css\CssElementView::jclinit();

