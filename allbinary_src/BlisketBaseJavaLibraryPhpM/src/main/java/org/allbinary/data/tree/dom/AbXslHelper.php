<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class AbXslHelper extends \java\lang\Object_ {
    public static $jci_AbXslHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbXslHelper) {
            return;
        }
        self::$jci_AbXslHelper = true;
        self::$instance = (new \org\allbinary\data\tree\dom\AbXslHelper())->jinit_AbXslHelper_0();
    }

    public function initFields_AbXslHelper() {
        return $this;
    }

    public function jinit_AbXslHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_AbXslHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function translate_2_AbFile_AbFile($xslFile, $xmlFile) {
        return $this->translate_2($xslFile->getAbsolutePath_0(), $xmlFile->getAbsolutePath_0());
    }
    public function translate_2_AbPath_AbPath($xslPath, $xmlPath) {
        return $this->translate_2($xslPath->getPath_0(), $xmlPath->getPath_0());
    }
    public function translate_2_String_String($xsltFilePath, $xmlFilePath) {
        try {
            $outputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            return \JV::toString_0(\org\allbinary\data\tree\dom\XslHelper::getInstance_0()->translate_3((new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1($xsltFilePath), (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1($xmlFilePath), (new \javax\xml\transform\stream\StreamResult())->jinit_StreamResult_1($outputStream)));
        } catch (\Throwable $jxN68365) {
            $jcN68365 = \JR::caught($jxN68365);
            if (($jcN68365 instanceof \java\lang\Exception)) {
                $e = $jcN68365;
            throw \JR::t($e);
            } else {
                throw $jxN68365;
            }
        }
    }
    public function translate_2($a1, $a2) {
        if (\JR::isStr($a1) && \JR::isStr($a2)) {
            return $this->translate_2_String_String($a1, $a2);
        }
        if (\JR::isA($a1, 'AbFile') && \JR::isA($a2, 'AbFile')) {
            return $this->translate_2_AbFile_AbFile($a1, $a2);
        }
        if (\JR::isA($a1, 'AbPath') && \JR::isA($a2, 'AbPath')) {
            return $this->translate_2_AbPath_AbPath($a1, $a2);
        }
        return $this->translate_2_String_String($a1, $a2);
    }
}

\org\allbinary\data\tree\dom\AbXslHelper::jclinit();

