<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom\document;

class DomDocumentHelper extends \java\lang\Object_ {
    public static $jci_DomDocumentHelper = false;

    public static function jclinit() {
        if (self::$jci_DomDocumentHelper) {
            return;
        }
        self::$jci_DomDocumentHelper = true;
    }

    public function initFields_DomDocumentHelper() {
        return $this;
    }
    public function jinit_DomDocumentHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_DomDocumentHelper();
        return $this;
    }
    public static function init_0() {
        $commonPhoneStrings = \org\allbinary\string\CommonPhoneStrings::getInstance_0();
        \java\lang\System::setProperty_2('jdk.xml.maxElementDepth', $commonPhoneStrings->ZERO);
        \java\lang\System::setProperty_2('jdk.xml.xpathExprOpLimit', $commonPhoneStrings->ZERO);
        \java\lang\System::setProperty_2('jdk.xml.xpathTotalOpLimit', $commonPhoneStrings->ZERO);
        $LIMIT = '500000';
        \java\lang\System::setProperty_2('jdk.xml.maxGeneralEntitySizeLimit', $LIMIT);
        \java\lang\System::setProperty_2('jdk.xml.totalEntitySizeLimit', $LIMIT);
    }
    public static function create_0() {
        try {
            $factory = \javax\xml\parsers\DocumentBuilderFactory::newInstance_0();
            $builder = $factory->newDocumentBuilder_0();
            $document = $builder->newDocument_0();
            return $document;
        } catch (\Throwable $jxN68837) {
            $jcN68837 = \JR::caught($jxN68837);
            if (($jcN68837 instanceof \java\lang\Exception)) {
                $e = $jcN68837;
            return null;
            } else {
                throw $jxN68837;
            }
        }
    }
    public static function create_1_InputStream($inputStream) {
        try {
            $factory = \javax\xml\parsers\DocumentBuilderFactory::newInstance_0();
            $builder = $factory->newDocumentBuilder_0();
            $document = $builder->parse_1($inputStream);
            return $document;
        } catch (\Throwable $jxN69062) {
            $jcN69062 = \JR::caught($jxN69062);
            if (($jcN69062 instanceof \java\lang\Exception)) {
                $e = $jcN69062;
            throw \JR::t($e);
            } else {
                throw $jxN69062;
            }
        }
    }
    public static function create_1_String($xmlString) {
        try {
            $factory = \javax\xml\parsers\DocumentBuilderFactory::newInstance_0();
            $builder = $factory->newDocumentBuilder_0();
            $document = $builder->parse_1((new \java\io\StringBufferInputStream())->jinit_StringBufferInputStream_1($xmlString));
            return $document;
        } catch (\Throwable $jxN69338) {
            $jcN69338 = \JR::caught($jxN69338);
            if (($jcN69338 instanceof \java\lang\Exception)) {
                $e = $jcN69338;
            throw \JR::t($e);
            } else {
                throw $jxN69338;
            }
        }
    }
    public static function create_1($a1) {
        if (\JR::isStr($a1)) {
            return self::create_1_String($a1);
        }
        if (\JR::isA($a1, 'InputStream')) {
            return self::create_1_InputStream($a1);
        }
        return self::create_1_String($a1);
    }
}

\org\allbinary\data\tree\dom\document\DomDocumentHelper::jclinit();

