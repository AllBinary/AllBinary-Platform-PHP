<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class ModDomHelper extends \java\lang\Object_ {
    public static $jci_ModDomHelper = false;

    public static function jclinit() {
        if (self::$jci_ModDomHelper) {
            return;
        }
        self::$jci_ModDomHelper = true;
    }

    public function initFields_ModDomHelper() {
        return $this;
    }
    public function jinit_ModDomHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_ModDomHelper();
        return $this;
    }
    public static function createTextNode_3($document, $name, $text) {
        $newValueNode = $document->createElement_1($name);
        $newValueTextNode = $document->createTextNode_1($text);
        $newValueNode->appendChild_1($newValueTextNode);
        return $newValueNode;
    }
    public static function createValueNode_2($document, $text) {
        return \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, \org\allbinary\data\tree\dom\DomData::$VALUE, $text);
    }
    public static function createNameNode_2($document, $text) {
        return \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, \org\allbinary\data\tree\dom\DomData::$NAME, $text);
    }
    public static function createIndexNode_2($document, $index) {
        return \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, \org\allbinary\data\tree\dom\DomData::$INDEX, \JN::toString_0(\JR::box('Integer', $index)));
    }
    public static function createNameValueNodes_4_Document_String_String_String($document, $elementName, $nameText, $valueText) {
        $newNode = $document->createElement_1($elementName);
        $newNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameNode_2($document, $nameText));
        $newNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createValueNode_2($document, $valueText));
        return $newNode;
    }
    public static function createNameValueNodes_3_Document_String_String($document, $elementNameAndNameText, $valueText) {
        $newNode = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_4($document, $elementNameAndNameText, $elementNameAndNameText, $valueText);
        return $newNode;
    }
    public static function createNameValueIndexNodes_4_Document_String_int_String($document, $elementNameAndNameText, $index, $valueText) {
        $newNode = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $elementNameAndNameText, $valueText);
        $newNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createIndexNode_2($document, $index));
        return $newNode;
    }
    public static function createNameValueNodes_3_Document_String_HashMap($document, $rootNode, $hashMap) {
        $node = $document->createElement_1($rootNode);
        return \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $node, $hashMap);
    }
    public static function createNameValueNodes_3_Document_Node_HashMap($document, $node, $hashMap) {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $keySet = $hashMap->keySet_0();
        $keyArray = $keySet->toArray_0();
        $size = \count($keyArray);
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $objectKey = $keyArray[$i];
            $name = $objectKey;
            $anyType = $hashMap->get_1($objectKey);
            if (($anyType === null)) {
                $value = $stringUtil->EMPTY_STRING;
                $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $name, $value));
            } else if (\JR::instanceOf($anyType, 'String')) {
                $value = $stringUtil->getNonNull_1($anyType);
                $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $name, $value));
            } else if (($anyType instanceof \java\util\HashMap)) {
                $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $name, $hashMap));
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('HashMap value is the wrong instance and is: ' . \JR::s(\org\allbinary\logic\java\anyType\clazz\ClassUtil::viewAll_2($anyType, \org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE)))));
            }
        }
        return $node;
    }
    public static function createNameValueNodes_4_Document_String_String_BasicArrayList($document, $rootNodeName, $duplicateNodeName, $valueVector) {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $node = $document->createElement_1($rootNodeName);
        $size = $valueVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $value = $stringUtil->getNonNull_1($valueVector->get_1($i));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $duplicateNodeName, $value));
        }
        return $node;
    }
    public static function createNameValueIndexNodes_4_Document_String_String_BasicArrayList($document, $rootNodeName, $duplicateNodeName, $valueVector) {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $node = $document->createElement_1($rootNodeName);
        $size = $valueVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $value = $stringUtil->getNonNull_1($valueVector->get_1($index));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueIndexNodes_4($document, $duplicateNodeName, $index, $value));
        }
        return $node;
    }
    public static function createNodeWithValueNodes_3_Document_String_HashMap($document, $rootNode, $hashMap) {
        $node = $document->createElement_1($rootNode);
        return \org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, $node, $hashMap);
    }
    public static function createNodeWithValueNodes_3_Document_Node_HashMap($document, $node, $hashMap) {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $keySet = $hashMap->keySet_0();
        $keyArray = $keySet->toArray_0();
        $size = \count($keyArray);
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $name = $keyArray[$i];
            $anyType = $hashMap->get_1($name);
            $value = $stringUtil->getNonNull_1($anyType);
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, $name, $value));
        }
        return $node;
    }
    public static function createNameValueNodes_4($a1, $a2, $a3, $a4) {
        if (\JR::isA($a1, 'Document') && \JR::isStr($a2) && \JR::isStr($a3) && \JR::isStr($a4)) {
            return self::createNameValueNodes_4_Document_String_String_String($a1, $a2, $a3, $a4);
        }
        if (\JR::isA($a1, 'Document') && \JR::isStr($a2) && \JR::isStr($a3) && \JR::isA($a4, 'BasicArrayList')) {
            return self::createNameValueNodes_4_Document_String_String_BasicArrayList($a1, $a2, $a3, $a4);
        }
        return self::createNameValueNodes_4_Document_String_String_String($a1, $a2, $a3, $a4);
    }
    public static function createNameValueNodes_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'Document') && \JR::isStr($a2) && \JR::isStr($a3)) {
            return self::createNameValueNodes_3_Document_String_String($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'Document') && \JR::isStr($a2) && \JR::isA($a3, 'HashMap')) {
            return self::createNameValueNodes_3_Document_String_HashMap($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'Document') && \JR::isA($a2, 'Node') && \JR::isA($a3, 'HashMap')) {
            return self::createNameValueNodes_3_Document_Node_HashMap($a1, $a2, $a3);
        }
        return self::createNameValueNodes_3_Document_String_String($a1, $a2, $a3);
    }
    public static function createNameValueIndexNodes_4($a1, $a2, $a3, $a4) {
        if (\JR::isA($a1, 'Document') && \JR::isStr($a2) && \JR::isInt($a3) && \JR::isStr($a4)) {
            return self::createNameValueIndexNodes_4_Document_String_int_String($a1, $a2, $a3, $a4);
        }
        if (\JR::isA($a1, 'Document') && \JR::isStr($a2) && \JR::isStr($a3) && \JR::isA($a4, 'BasicArrayList')) {
            return self::createNameValueIndexNodes_4_Document_String_String_BasicArrayList($a1, $a2, $a3, $a4);
        }
        return self::createNameValueIndexNodes_4_Document_String_int_String($a1, $a2, $a3, $a4);
    }
    public static function createNodeWithValueNodes_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'Document') && \JR::isStr($a2) && \JR::isA($a3, 'HashMap')) {
            return self::createNodeWithValueNodes_3_Document_String_HashMap($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'Document') && \JR::isA($a2, 'Node') && \JR::isA($a3, 'HashMap')) {
            return self::createNodeWithValueNodes_3_Document_Node_HashMap($a1, $a2, $a3);
        }
        return self::createNodeWithValueNodes_3_Document_String_HashMap($a1, $a2, $a3);
    }
}

\org\allbinary\data\tree\dom\ModDomHelper::jclinit();

