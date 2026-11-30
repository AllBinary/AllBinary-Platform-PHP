<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\actions\script\condition\processors\output;

class ImageTypes extends \java\lang\Object_ {
    public $vector = null;
    public static $jci_ImageTypes = false;

    public static function jclinit() {
        if (self::$jci_ImageTypes) {
            return;
        }
        self::$jci_ImageTypes = true;
    }

    public function initFields_ImageTypes() {
        $this->vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_ImageTypes_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageTypes();
        return $this;
    }
    public function jinit_ImageTypes_1($node) {
        $this->jinit_Object_0();
        $this->initFields_ImageTypes();
        $nodeList = $node->getChildNodes_0();
        $index = 0;
        for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $childNode = $nodeList->item_1($index);
            if ((\JV::compareTo_1($childNode->getNodeName_0(), \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$TYPE) == 0)) {
                $nextImageTypeString = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($childNode);
                $this->getVector_0()->add_1(\org\allbinary\input\media\image\InputImageType::getInstance_1($nextImageTypeString));
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('ImageTypes Unknown Node'));
            }
        }
        return $this;
    }
    public static function valueOf_1($anyType) {
        $imageTypes = (new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageTypes())->jinit_ImageTypes_0();
        $index = 0;
        for (; ($index < \count($anyType)); $index = \JR::i32($index + 1)) {
            $imageType = \org\allbinary\input\media\image\InputImageType::getInstance_1($anyType[$index]);
            $imageTypes->getVector_0()->add_1($imageType);
        }
        return $imageTypes;
    }
    public function getVector_0() {
        return $this->vector;
    }
    public function toXmlNode_1($document) {
        $newNode = $document->createElement_1(\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$TYPES);
        $size = $this->vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $imageType = $this->vector->get_1($index);
            $newNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputData::$TYPE, $imageType->getName_0()));
        }
        return $newNode;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('ImageTypes: ');
        $size = $this->vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $imageType = $this->vector->get_1($index);
            $stringBuffer->append_1($imageType->getName_0());
            if (($index < \JR::i32($size - 1))) {
                $stringBuffer->append_1(', ');
            }
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageTypes::jclinit();

