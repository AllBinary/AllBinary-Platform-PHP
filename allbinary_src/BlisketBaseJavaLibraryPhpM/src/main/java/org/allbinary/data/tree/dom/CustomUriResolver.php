<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class CustomUriResolver extends \java\lang\Object_ implements \javax\xml\transform\URIResolver {
    public $logUtil = null;
    public $uriResolverStrings = null;
    public $path = null;
    public $basicURIResolver = null;
    public static $jci_CustomUriResolver = false;

    public static function jclinit() {
        if (self::$jci_CustomUriResolver) {
            return;
        }
        self::$jci_CustomUriResolver = true;
    }

    public function initFields_CustomUriResolver() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->uriResolverStrings = \org\allbinary\data\tree\dom\URIResolverStrings::getInstance_0();
        return $this;
    }
    public function jinit_CustomUriResolver_2($path, $basicURIResolver) {
        $this->jinit_Object_0();
        $this->initFields_CustomUriResolver();
        $this->path = $path;
        $this->basicURIResolver = $basicURIResolver;
        return $this;
    }
    public function resolve_2($href, $base) {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->path);
            $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
            $stringBuffer->append_1($href);
            $fileAbPath = (new \org\allbinary\logic\io\path\AbFilePath())->jinit_AbFilePath_1($stringBuffer->toString_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XMLLOGGING)) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1($this->uriResolverStrings->ATTEMPT);
                $stringBuffer->append_1($href);
                $stringBuffer->append_1($this->uriResolverStrings->BASE);
                $stringBuffer->append_1($base);
                $stringBuffer->append_1($this->uriResolverStrings->NEW_PATH);
                $stringBuffer->append_1($fileAbPath->toString_0());
                $stringBuffer->append_1($this->uriResolverStrings->NOTE);
                $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
                $stringBuffer->append_1($this->uriResolverStrings->URL_GLOBAL);
                $stringBuffer->append_1($this->uriResolverStrings->REQUIRED_EXTENSION);
                $stringBuffer->append_1($this->basicURIResolver->getExtension_0());
            }
            return (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1((new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0()->ENCRYPTED_EXTENSION)->getInputStream_1($fileAbPath));
        } catch (\Throwable $jxN69779) {
            $jcN69779 = \JR::caught($jxN69779);
            if (($jcN69779 instanceof \javax\xml\transform\TransformerException)) {
                $e = $jcN69779;
            throw \JR::t($e);
            } else if (($jcN69779 instanceof \java\lang\Exception)) {
                $e = $jcN69779;
            throw \JR::t((new \javax\xml\transform\TransformerException())->jinit_TransformerException_1($e));
            } else {
                throw $jxN69779;
            }
        }
    }
    public function toString_0() {
        return $this->path;
    }
}

\org\allbinary\data\tree\dom\CustomUriResolver::jclinit();

