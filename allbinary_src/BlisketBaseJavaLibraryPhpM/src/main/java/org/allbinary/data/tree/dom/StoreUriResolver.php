<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class StoreUriResolver extends \java\lang\Object_ implements \javax\xml\transform\URIResolver {
    public $logUtil = null;
    public $uriResolverStrings = null;
    public $basicURIResolver = null;
    public $parentTransformInfoInterface = null;
    public static $jci_StoreUriResolver = false;

    public static function jclinit() {
        if (self::$jci_StoreUriResolver) {
            return;
        }
        self::$jci_StoreUriResolver = true;
    }

    public function initFields_StoreUriResolver() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->uriResolverStrings = \org\allbinary\data\tree\dom\URIResolverStrings::getInstance_0();
        return $this;
    }
    public function jinit_StoreUriResolver_2($parentTransformInfoInterface, $basicURIResolver) {
        $this->jinit_Object_0();
        $this->initFields_StoreUriResolver();
        $this->parentTransformInfoInterface = $parentTransformInfoInterface;
        $this->basicURIResolver = $basicURIResolver;
        return $this;
    }
    public function resolve_2($href, $base) {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $transformInfoHttpStoreInterface = $this->parentTransformInfoInterface;
            $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0())->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH)->append_1($transformInfoHttpStoreInterface->getStoreName_0())->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR)->append_1($href);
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
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->uriResolverStrings->RESOLVE);
            }
            return (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1((new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0()->ENCRYPTED_EXTENSION)->getInputStream_1($fileAbPath));
        } catch (\Throwable $jxN70592) {
            $jcN70592 = \JR::caught($jxN70592);
            if (($jcN70592 instanceof \javax\xml\transform\TransformerException)) {
                $e = $jcN70592;
            throw \JR::t($e);
            } else if (($jcN70592 instanceof \java\lang\Exception)) {
                $e = $jcN70592;
            throw \JR::t((new \javax\xml\transform\TransformerException())->jinit_TransformerException_1($e));
            } else {
                throw $jxN70592;
            }
        }
    }
    public function toString_0() {
        try {
            return ((\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH)) . '{Store Name if Any}/{import url}');
        } catch (\Throwable $jxN71827) {
            $jcN71827 = \JR::caught($jxN71827);
            if (($jcN71827 instanceof \java\lang\Exception)) {
                $e = $jcN71827;
            return 'StoreUriResolver - Does not work without webapp path should be changed';
            } else {
                throw $jxN71827;
            }
        }
    }
}

\org\allbinary\data\tree\dom\StoreUriResolver::jclinit();

