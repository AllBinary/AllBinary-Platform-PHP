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
        } catch (\Throwable $jxN68922) {
            $jcN68922 = \JR::caught($jxN68922);
            if (($jcN68922 instanceof \java\lang\Exception)) {
                $e = $jcN68922;
            return null;
            } else {
                throw $jxN68922;
            }
        }
    }
    public function createDocument_1($xmlFile) {
        try {
            $factory = \javax\xml\parsers\DocumentBuilderFactory::newInstance_0();
            $builder = $factory->newDocumentBuilder_0();
            $document = $builder->parse_1($xmlFile);
            return $document;
        } catch (\Throwable $jxN69143) {
            $jcN69143 = \JR::caught($jxN69143);
            if (($jcN69143 instanceof \java\lang\Exception)) {
                $e = $jcN69143;
            throw \JR::t($e);
            } else {
                throw $jxN69143;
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
        } catch (\Throwable $jxN69411) {
            $jcN69411 = \JR::caught($jxN69411);
            if (($jcN69411 instanceof \java\lang\Exception)) {
                $e = $jcN69411;
            throw \JR::t($e);
            } else {
                throw $jxN69411;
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
        } catch (\Throwable $jxN69811) {
            $jcN69811 = \JR::caught($jxN69811);
            if (($jcN69811 instanceof \java\lang\Exception)) {
                $e = $jcN69811;
            throw \JR::t($e);
            } else {
                throw $jxN69811;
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

