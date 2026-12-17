<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom\document;

class XmlDocumentHelper extends \java\lang\Object_ {
    public $logUtil = null;
    public $INDENT_NUMBER = null;
    public $indent = 0;
    public $ignoreDeclaration = false;
    public static $jci_XmlDocumentHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_XmlDocumentHelper) {
            return;
        }
        self::$jci_XmlDocumentHelper = true;
        self::$instance = (new \org\allbinary\data\tree\dom\document\XmlDocumentHelper())->jinit_XmlDocumentHelper_0();
    }

    public function initFields_XmlDocumentHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->INDENT_NUMBER = 'indent-number';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_XmlDocumentHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_XmlDocumentHelper();
        $this->init_2(4, true);
        return $this;
    }
    public function init_2($indent, $ignoreDeclaration) {
        $this->indent = $indent;
        $this->ignoreDeclaration = $ignoreDeclaration;
    }
    public function createTransformer_2($indent, $ignoreDeclaration) {
        $booleanFactory = \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0();
        $transformerFactory = \org\allbinary\data\tree\dom\XslHelper::getInstance_0()->newTransformerFactory_0();
        try {
            $transformerFactory->setAttribute_2($this->INDENT_NUMBER, $indent);
        } catch (\Throwable $jxN70648) {
            $jcN70648 = \JR::caught($jxN70648);
            if (($jcN70648 instanceof \java\lang\IllegalArgumentException)) {
                $e = $jcN70648;
            } else {
                throw $jxN70648;
            }
        }
        $transformer = $transformerFactory->newTransformer_0();
        $transformer->setOutputProperty_2(\javax\xml\transform\OutputKeys::$ENCODING, \org\allbinary\logic\java\characters\CharacterSetData::getInstance_0()->UTF_8);
        $transformer->setOutputProperty_2(\javax\xml\transform\OutputKeys::$OMIT_XML_DECLARATION, ($ignoreDeclaration ? $booleanFactory->YES : $booleanFactory->NO));
        $transformer->setOutputProperty_2(\javax\xml\transform\OutputKeys::$INDENT, $booleanFactory->YES);
        return $transformer;
    }
    public function createTransformer_0() {
        $currentIndent = 0;
        $currentIgnoreDeclaration = false;
        {
            $currentIndent = $this->indent;
            $currentIgnoreDeclaration = $this->ignoreDeclaration;
        }
        return $this->createTransformer_2($currentIndent, $currentIgnoreDeclaration);
    }
    public function format_1($xmlString) {
        return $this->formatWithTransformer_2($xmlString, $this->createTransformer_0());
    }
    public function formatWithTransformer_2($xmlString, $transformer) {
        $src = (new \org\xml\sax\InputSource())->jinit_InputSource_1((new \java\io\StringReader())->jinit_StringReader_1($xmlString));
        $document = \javax\xml\parsers\DocumentBuilderFactory::newInstance_0()->newDocumentBuilder_0()->parse_1($src);
        $out = (new \java\io\StringWriter())->jinit_StringWriter_0();
        $transformer->transform_2((new \javax\xml\transform\dom\DOMSource())->jinit_DOMSource_1($document), (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($out));
        return $out->toString_0();
    }
    public static function toString_1($document) {
        try {
            $domSource = (new \javax\xml\transform\dom\DOMSource())->jinit_DOMSource_1($document);
            $byteArrayOutputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            $streamResult = (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($byteArrayOutputStream);
            $copyTransformerFactory = \org\allbinary\data\tree\dom\XslHelper::getInstance_0()->newTransformerFactory_0();
            $copyTransformer = $copyTransformerFactory->newTransformer_0();
            $copyTransformer->transform_2($domSource, $streamResult);
            return $byteArrayOutputStream->toString_0();
        } catch (\Throwable $jxN71765) {
            $jcN71765 = \JR::caught($jxN71765);
            if (($jcN71765 instanceof \java\lang\Exception)) {
                $e = $jcN71765;
            throw \JR::t($e);
            } else {
                throw $jxN71765;
            }
        }
    }
}

\org\allbinary\data\tree\dom\document\XmlDocumentHelper::jclinit();

