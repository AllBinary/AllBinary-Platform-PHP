<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform;

class AbTransformer extends \java\lang\Object_ implements \org\allbinary\logic\visual\transform\BasicTransformerInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $transformInfoInterface = null;
    public $inputStream = null;
    public $uriResolver = null;
    public static $jci_AbTransformer = false;

    public static function jclinit() {
        if (self::$jci_AbTransformer) {
            return;
        }
        self::$jci_AbTransformer = true;
    }

    public function initFields_AbTransformer() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_AbTransformer_1($transformInfoInterface) {
        $this->jinit_Object_0();
        $this->initFields_AbTransformer();
        $this->transformInfoInterface = $transformInfoInterface;
        return $this;
    }
    public function getTransformInfoInterface_0() {
        return $this->transformInfoInterface;
    }
    public function setInputStream_1($inputStream) {
        $this->inputStream = $inputStream;
    }
    public function setURIResolver_1($uriResolver) {
        $this->uriResolver = $uriResolver;
    }
    public function getInputStream_0() {
        return $this->inputStream;
    }
    public function getURIResolver_0() {
        return $this->uriResolver;
    }
    public function getStreamSource_0() {
        return (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1($this->getInputStream_0());
    }
    public function translate_1($xmlDocumentStr) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XMLLOGGING)) {
                $this->logUtil->putF_3(("xml: \n" . \JR::s($xmlDocumentStr)), $this, 'translate(String xmlDocumentStr)');
            }
            if (($this->getURIResolver_0() === null)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No URIResolver'));
            }
            $result = \org\allbinary\data\tree\dom\XslHelper::getInstance_0()->translate_3($this->getURIResolver_0(), (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1($this->getInputStream_0()), (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1((new \java\io\StringBufferInputStream())->jinit_StringBufferInputStream_1($xmlDocumentStr)));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGING)) {
                $this->logUtil->putF_3(('translated xml: ' . \JR::s($result)), $this, 'translate(String xmlDocumentStr)');
            }
            $transformInfoObjectConfigGeneratorInterface = \org\allbinary\logic\visual\transform\info\objectConfig\generator\TransformInfoObjectConfigGeneratorFactory::getInstance_0()->getInstance_1($this->getTransformInfoInterface_0());
            return $transformInfoObjectConfigGeneratorInterface->process_1($result);
        } catch (\Throwable $jxN71223) {
            $jcN71223 = \JR::caught($jxN71223);
            if (($jcN71223 instanceof \java\lang\Exception)) {
                $e = $jcN71223;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->transformInfoInterface->log_0(), $this, 'translate(document)', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71223;
            }
        }
    }
}

\org\allbinary\logic\visual\transform\AbTransformer::jclinit();

