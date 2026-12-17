<?php
// Generated Code Do Not Modify
namespace org\allbinary\dom;

class DomHelper extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_DomHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DomHelper) {
            return;
        }
        self::$jci_DomHelper = true;
        self::$instance = (new \org\allbinary\dom\DomHelper())->jinit_DomHelper_0();
    }

    public function initFields_DomHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_DomHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_DomHelper();
        return $this;
    }
    public function createDocument_0() {
        try {
            $factory = \javax\xml\parsers\DocumentBuilderFactory::newInstance_0();
            $builder = $factory->newDocumentBuilder_0();
            $document = $builder->newDocument_0();
            return $document;
        } catch (\Throwable $jxN70252) {
            $jcN70252 = \JR::caught($jxN70252);
            if (($jcN70252 instanceof \java\lang\Exception)) {
                $e = $jcN70252;
            return null;
            } else {
                throw $jxN70252;
            }
        }
    }
    public function createDocument_1($xmlFile) {
        try {
            $factory = \javax\xml\parsers\DocumentBuilderFactory::newInstance_0();
            $builder = $factory->newDocumentBuilder_0();
            $document = $builder->parse_1($xmlFile);
            return $document;
        } catch (\Throwable $jxN70473) {
            $jcN70473 = \JR::caught($jxN70473);
            if (($jcN70473 instanceof \java\lang\Exception)) {
                $e = $jcN70473;
            throw \JR::t($e);
            } else {
                throw $jxN70473;
            }
        }
    }
    public function toString_1($document) {
        try {
            $domSource = (new \javax\xml\transform\dom\DOMSource())->jinit_DOMSource_1($document);
            $byteArrayOutputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            $streamResult = (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($byteArrayOutputStream);
            $copyTransformerFactory = \javax\xml\transform\TransformerFactory::newInstance_0();
            $copyTransformer = $copyTransformerFactory->newTransformer_0();
            $copyTransformer->transform_2($domSource, $streamResult);
            return $byteArrayOutputStream->toString_0();
        } catch (\Throwable $jxN70741) {
            $jcN70741 = \JR::caught($jxN70741);
            if (($jcN70741 instanceof \java\lang\Exception)) {
                $e = $jcN70741;
            throw \JR::t($e);
            } else {
                throw $jxN70741;
            }
        }
    }
    public function save_2($file, $document) {
        try {
            $copyTransformerFactory = \javax\xml\transform\TransformerFactory::newInstance_0();
            $copyTransformer = $copyTransformerFactory->newTransformer_0();
            $domSource = (new \javax\xml\transform\dom\DOMSource())->jinit_DOMSource_1($document);
            $file->createNewFile_0();
            $streamResult = (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($file);
            $copyTransformer->transform_2($domSource, $streamResult);
        } catch (\Throwable $jxN71141) {
            $jcN71141 = \JR::caught($jxN71141);
            if (($jcN71141 instanceof \java\lang\Exception)) {
                $e = $jcN71141;
            throw \JR::t($e);
            } else {
                throw $jxN71141;
            }
        }
    }
    public function getChildNodeList_2($nodeName, $nodeList) {
        $numberOfNodes = $nodeList->getLength_0();
        $index = 0;
        for (; ($index < $numberOfNodes); $index = \JR::i32($index + 1)) {
            $node = $nodeList->item_1($index);
            if ((\JV::compareTo_1($node->getNodeName_0(), $nodeName) == 0)) {
                return $node->getChildNodes_0();
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((\JR::s($nodeName) . ' Node Not Found')));
    }
    public function getChildrenWithoutTextNodes_2($nodeName, $nodeList) {
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $childNodeList = $this->getChildNodeList_2($nodeName, $nodeList);
        $numberOfChildren = $childNodeList->getLength_0();
        $index = 0;
        for (; ($index < $numberOfChildren); $index = \JR::i32($index + 1)) {
            $node = $childNodeList->item_1($index);
            if ((!\JR::same($node->getNodeType_0(), \org\w3c\dom\Node::$TEXT_NODE))) {
                $list->add_1($node);
            }
        }
        return $list;
    }
    public function getWithoutTextNodes_1($nodeList) {
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $numberOfChildren = $nodeList->getLength_0();
        $index = 0;
        for (; ($index < $numberOfChildren); $index = \JR::i32($index + 1)) {
            $node = $nodeList->item_1($index);
            if ((!\JR::same($node->getNodeType_0(), \org\w3c\dom\Node::$TEXT_NODE))) {
                $list->add_1($node);
            }
        }
        return $list;
    }
    public function searchNodeList_2_String_NodeList($nodeName, $nodeList) {
        $numberOfNodes = $nodeList->getLength_0();
        $index = 0;
        for (; ($index < $numberOfNodes); $index = \JR::i32($index + 1)) {
            $node = $nodeList->item_1($index);
            $this->logUtil->putF_3(('NodeName: ' . \JR::str($node->getNodeName_0())), $this, 'searchNodeList');
            if ((\JV::compareTo_1($node->getNodeName_0(), $nodeName) == 0)) {
                return $node;
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((\JR::s($nodeName) . ' Node Not Found in search')));
    }
    public function searchNodeList_2_String_BasicArrayList($nodeName, $nodeList) {
        $numberOfNodes = $nodeList->size_0();
        $index = 0;
        for (; ($index < $numberOfNodes); $index = \JR::i32($index + 1)) {
            $node = $nodeList->get_1($index);
            $this->logUtil->putF_3(('NodeName: ' . \JR::str($node->getNodeName_0())), $this, 'searchNodeList');
            if ((\JV::compareTo_1($node->getNodeName_0(), $nodeName) == 0)) {
                return $node;
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((\JR::s($nodeName) . ' Node Not Found in search')));
    }
    public function searchNodeList_2($a1, $a2) {
        if (\JR::isStr($a1) && \JR::isA($a2, 'NodeList')) {
            return $this->searchNodeList_2_String_NodeList($a1, $a2);
        }
        if (\JR::isStr($a1) && \JR::isA($a2, 'BasicArrayList')) {
            return $this->searchNodeList_2_String_BasicArrayList($a1, $a2);
        }
        return $this->searchNodeList_2_String_NodeList($a1, $a2);
    }
}

\org\allbinary\dom\DomHelper::jclinit();

