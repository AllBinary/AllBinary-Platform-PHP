<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class XslHelper extends \java\lang\Object_ {
    public static $jci_XslHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_XslHelper) {
            return;
        }
        self::$jci_XslHelper = true;
        self::$instance = (new \org\allbinary\data\tree\dom\XslHelper())->jinit_XslHelper_0();
    }

    public function initFields_XslHelper() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_XslHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_XslHelper();
        return $this;
    }
    public function translate_3_StreamSource_StreamSource_StreamResult($xsltStreamSource, $xmlStreamSource, $streamResult) {
        try {
            $transformerFactory = \javax\xml\transform\TransformerFactory::newInstance_0();
            $transformer = $transformerFactory->newTransformer_1($xsltStreamSource);
            $transformer->transform_2($xmlStreamSource, $streamResult);
            return $streamResult->getOutputStream_0();
        } catch (\Throwable $jxN67903) {
            $jcN67903 = \JR::caught($jxN67903);
            if (($jcN67903 instanceof \java\lang\Exception)) {
                $e = $jcN67903;
            throw \JR::t($e);
            } else {
                throw $jxN67903;
            }
        }
    }
    public function translate_4($resolver, $xsltStreamSource, $xmlStreamSource, $streamResult) {
        try {
            $tFactory = \javax\xml\transform\TransformerFactory::newInstance_0();
            $tFactory->setURIResolver_1($resolver);
            $transformer = $tFactory->newTransformer_1($xsltStreamSource);
            $transformer->transform_2($xmlStreamSource, $streamResult);
            return $streamResult->getOutputStream_0();
        } catch (\Throwable $jxN68257) {
            $jcN68257 = \JR::caught($jxN68257);
            if (($jcN68257 instanceof \java\lang\Exception)) {
                $e = $jcN68257;
            throw \JR::t($e);
            } else {
                throw $jxN68257;
            }
        }
    }
    public function translateTemplate_2($templates, $xmlStreamSource) {
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            $streamResult = (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputStream);
            $templates->newTransformer_0()->transform_2($xmlStreamSource, $streamResult);
            return \JV::toString_0($streamResult->getOutputStream_0());
        } catch (\Throwable $jxN68670) {
            $jcN68670 = \JR::caught($jxN68670);
            if (($jcN68670 instanceof \java\lang\Exception)) {
                $e = $jcN68670;
            throw \JR::t($e);
            } else {
                throw $jxN68670;
            }
        }
    }
    public function translate_2_StreamSource_Document($xsltStreamSource, $xmlDocument) {
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            return $this->translate_3($xsltStreamSource, (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1((new \java\io\StringBufferInputStream())->jinit_StringBufferInputStream_1(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($xmlDocument))), (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputStream))->toString_0();
        } catch (\Throwable $jxN68995) {
            $jcN68995 = \JR::caught($jxN68995);
            if (($jcN68995 instanceof \java\lang\Exception)) {
                $e = $jcN68995;
            throw \JR::t($e);
            } else {
                throw $jxN68995;
            }
        }
    }
    public function translate_2_StreamSource_StreamSource($xsltStreamSource, $xmlStreamSource) {
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            return $this->translate_3($xsltStreamSource, $xmlStreamSource, (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputStream))->toString_0();
        } catch (\Throwable $jxN69302) {
            $jcN69302 = \JR::caught($jxN69302);
            if (($jcN69302 instanceof \java\lang\Exception)) {
                $e = $jcN69302;
            throw \JR::t($e);
            } else {
                throw $jxN69302;
            }
        }
    }
    public function translate_3_URIResolver_StreamSource_StreamSource($resolver, $xsltStreamSource, $xmlStreamSource) {
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            return $this->translate_4($resolver, $xsltStreamSource, $xmlStreamSource, (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputStream))->toString_0();
        } catch (\Throwable $jxN69560) {
            $jcN69560 = \JR::caught($jxN69560);
            if (($jcN69560 instanceof \java\lang\Exception)) {
                $e = $jcN69560;
            throw \JR::t($e);
            } else {
                throw $jxN69560;
            }
        }
    }
    public function export_3($outputFile, $xsltFilePath, $xmlDocument) {
        try {
            $outputFile->createNewFile_0();
            $this->translate_3((new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1($xsltFilePath), (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1((new \java\io\StringBufferInputStream())->jinit_StringBufferInputStream_1(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($xmlDocument))), (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputFile));
        } catch (\Throwable $jxN69850) {
            $jcN69850 = \JR::caught($jxN69850);
            if (($jcN69850 instanceof \java\lang\Exception)) {
                $e = $jcN69850;
            throw \JR::t($e);
            } else {
                throw $jxN69850;
            }
        }
    }
    public function translate_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'StreamSource') && \JR::isA($a2, 'StreamSource') && \JR::isA($a3, 'StreamResult')) {
            return $this->translate_3_StreamSource_StreamSource_StreamResult($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'URIResolver') && \JR::isA($a2, 'StreamSource') && \JR::isA($a3, 'StreamSource')) {
            return $this->translate_3_URIResolver_StreamSource_StreamSource($a1, $a2, $a3);
        }
        return $this->translate_3_StreamSource_StreamSource_StreamResult($a1, $a2, $a3);
    }
    public function translate_2($a1, $a2) {
        if (\JR::isA($a1, 'StreamSource') && \JR::isA($a2, 'Document')) {
            return $this->translate_2_StreamSource_Document($a1, $a2);
        }
        if (\JR::isA($a1, 'StreamSource') && \JR::isA($a2, 'StreamSource')) {
            return $this->translate_2_StreamSource_StreamSource($a1, $a2);
        }
        return $this->translate_2_StreamSource_Document($a1, $a2);
    }
}

\org\allbinary\data\tree\dom\XslHelper::jclinit();

