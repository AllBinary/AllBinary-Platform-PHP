<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class XslHelper extends \java\lang\Object_ {
    public $processor = null;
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
        $this->processor = \org\allbinary\data\tree\dom\XslHelper_Processor::$JAXP;
        return $this;
    }
    public function getProcessor_0() {
        return $this->processor;
    }
    public function setProcessor_1($processor) {
        $this->processor = \java\util\Objects::requireNonNull_1($processor);
    }
    public function newTransformerFactory_0() {
        return $this->processor->newTransformerFactory_0();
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
            $transformerFactory = $this->newTransformerFactory_0();
            $transformer = $transformerFactory->newTransformer_1($xsltStreamSource);
            $transformer->transform_2($xmlStreamSource, $streamResult);
            return $streamResult->getOutputStream_0();
        } catch (\Throwable $jxN72329) {
            $jcN72329 = \JR::caught($jxN72329);
            if (($jcN72329 instanceof \java\lang\Exception)) {
                $e = $jcN72329;
            throw \JR::t($e);
            } else {
                throw $jxN72329;
            }
        }
    }
    public function translate_4($resolver, $xsltStreamSource, $xmlStreamSource, $streamResult) {
        try {
            $tFactory = $this->newTransformerFactory_0();
            $tFactory->setURIResolver_1($resolver);
            $transformer = $tFactory->newTransformer_1($xsltStreamSource);
            $transformer->transform_2($xmlStreamSource, $streamResult);
            return $streamResult->getOutputStream_0();
        } catch (\Throwable $jxN72669) {
            $jcN72669 = \JR::caught($jxN72669);
            if (($jcN72669 instanceof \java\lang\Exception)) {
                $e = $jcN72669;
            throw \JR::t($e);
            } else {
                throw $jxN72669;
            }
        }
    }
    public function translateTemplate_2($templates, $xmlStreamSource) {
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            $streamResult = (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputStream);
            $templates->newTransformer_0()->transform_2($xmlStreamSource, $streamResult);
            return \JV::toString_0($streamResult->getOutputStream_0());
        } catch (\Throwable $jxN73068) {
            $jcN73068 = \JR::caught($jxN73068);
            if (($jcN73068 instanceof \java\lang\Exception)) {
                $e = $jcN73068;
            throw \JR::t($e);
            } else {
                throw $jxN73068;
            }
        }
    }
    public function translate_2_StreamSource_Document($xsltStreamSource, $xmlDocument) {
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            return $this->translate_3($xsltStreamSource, (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1((new \java\io\StringBufferInputStream())->jinit_StringBufferInputStream_1(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($xmlDocument))), (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputStream))->toString_0();
        } catch (\Throwable $jxN73393) {
            $jcN73393 = \JR::caught($jxN73393);
            if (($jcN73393 instanceof \java\lang\Exception)) {
                $e = $jcN73393;
            throw \JR::t($e);
            } else {
                throw $jxN73393;
            }
        }
    }
    public function translate_2_StreamSource_StreamSource($xsltStreamSource, $xmlStreamSource) {
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            return $this->translate_3($xsltStreamSource, $xmlStreamSource, (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputStream))->toString_0();
        } catch (\Throwable $jxN73700) {
            $jcN73700 = \JR::caught($jxN73700);
            if (($jcN73700 instanceof \java\lang\Exception)) {
                $e = $jcN73700;
            throw \JR::t($e);
            } else {
                throw $jxN73700;
            }
        }
    }
    public function translate_3_URIResolver_StreamSource_StreamSource($resolver, $xsltStreamSource, $xmlStreamSource) {
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            return $this->translate_4($resolver, $xsltStreamSource, $xmlStreamSource, (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputStream))->toString_0();
        } catch (\Throwable $jxN73958) {
            $jcN73958 = \JR::caught($jxN73958);
            if (($jcN73958 instanceof \java\lang\Exception)) {
                $e = $jcN73958;
            throw \JR::t($e);
            } else {
                throw $jxN73958;
            }
        }
    }
    public function export_3($outputFile, $xsltFilePath, $xmlDocument) {
        try {
            $outputFile->createNewFile_0();
            $this->translate_3((new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1($xsltFilePath), (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1((new \java\io\StringBufferInputStream())->jinit_StringBufferInputStream_1(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($xmlDocument))), (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputFile));
        } catch (\Throwable $jxN74248) {
            $jcN74248 = \JR::caught($jxN74248);
            if (($jcN74248 instanceof \java\lang\Exception)) {
                $e = $jcN74248;
            throw \JR::t($e);
            } else {
                throw $jxN74248;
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

class XslHelper_Processor extends \java\lang\Object_ {
    public $name = null;
    public $factory = null;
    public static $jci_XslHelper_Processor = false;
    public static $QUIXSLT_FACTORY_PROPERTY = 'allbinary.xslt.quixslt.factory';
    public static $GAE = null;
    public static $JAXP = null;
    public static $JDK_XSLTC = null;
    public static $SAXON = null;
    public static $XALAN = null;
    public static $QUIXSLT = null;

    public static function jclinit() {
        if (self::$jci_XslHelper_Processor) {
            return;
        }
        self::$jci_XslHelper_Processor = true;
            self::$GAE = self::named_2('GAE', 'org.apache.xalan.processor.TransformerFactoryImpl');
            self::$JAXP = (new \org\allbinary\data\tree\dom\XslHelper_Processor())->jinit_XslHelper_Processor_2('JAXP', /* Otherwise - expression - MethodReferenceExpr */);
            self::$JDK_XSLTC = self::named_2('JDK_XSLTC', 'com.sun.org.apache.xalan.internal.xsltc.trax.TransformerFactoryImpl');
            self::$SAXON = self::named_2('SAXON', 'net.sf.saxon.TransformerFactoryImpl');
            self::$XALAN = self::named_2('XALAN', 'org.apache.xalan.xsltc.trax.TransformerFactoryImpl');
            self::$QUIXSLT = (new \org\allbinary\data\tree\dom\XslHelper_Processor())->jinit_XslHelper_Processor_2('QUIXSLT', /* Otherwise - expression - MethodReferenceExpr */);
    }

    public function initFields_XslHelper_Processor() {
        return $this;
    }
        public function jinit_XslHelper_Processor_2($name, $factory) {
            $this->jinit_Object_0();
            $this->initFields_XslHelper_Processor();
            $this->name = $name;
            $this->factory = $factory;
            return $this;
        }
        public static function named_2($name, $factoryClass) {
            return (new \org\allbinary\data\tree\dom\XslHelper_Processor())->jinit_XslHelper_Processor_2($name, /* Otherwise - expression - LambdaExpr */);
        }
        public static function loadFactory_1($factoryClass) {
            return \javax\xml\transform\TransformerFactory::newInstance_2($factoryClass, \java\lang\Thread::currentThread_0()->getContextClassLoader_0());
        }
        public static function newQuiXsltFactory_0() {
            $factoryClass = \JS::trim_0(\java\lang\System::getProperty_2(self::$QUIXSLT_FACTORY_PROPERTY, ''));
            if (\JS::isEmpty_0($factoryClass)) {
                throw \JR::t((new \javax\xml\transform\TransformerFactoryConfigurationError())->jinit_TransformerFactoryConfigurationError_1((('QuiXSLT requires a JAXP adapter on the classpath. Set ' . \JR::s(self::$QUIXSLT_FACTORY_PROPERTY)) . ' to its TransformerFactory class name.')));
            }
            return self::loadFactory_1($factoryClass);
        }
        public function newTransformerFactory_0() {
            return $this->factory->get_0();
        }
        public function toString_0() {
            return $this->name;
        }
}

class XslHelper_TemplatesCache extends \java\lang\Object_ {
    public $resolver = null;
    public $processor = null;
    public $templates = null;
    public static $jci_XslHelper_TemplatesCache = false;

    public static function jclinit() {
        if (self::$jci_XslHelper_TemplatesCache) {
            return;
        }
        self::$jci_XslHelper_TemplatesCache = true;
    }

    public function initFields_XslHelper_TemplatesCache() {
        return $this;
    }
        public function jinit_XslHelper_TemplatesCache_1($resolver) {
            $this->jinit_Object_0();
            $this->initFields_XslHelper_TemplatesCache();
            $this->resolver = $resolver;
            return $this;
        }
        public function get_1($stylesheet) {
            $selected = \org\allbinary\data\tree\dom\XslHelper::getInstance_0()->getProcessor_0();
            if ((($this->templates === null) || ($this->processor !== $selected))) {
                $factory = $selected->newTransformerFactory_0();
                $factory->setURIResolver_1($this->resolver);
                $this->templates = $factory->newTemplates_1($stylesheet->call_0());
                $this->processor = $selected;
            }
            return $this->templates;
        }
}

\org\allbinary\data\tree\dom\XslHelper::jclinit();
\org\allbinary\data\tree\dom\XslHelper_Processor::jclinit();
\org\allbinary\data\tree\dom\XslHelper_TemplatesCache::jclinit();

