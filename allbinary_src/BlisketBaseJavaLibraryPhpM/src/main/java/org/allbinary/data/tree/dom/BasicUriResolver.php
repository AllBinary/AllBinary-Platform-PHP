<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class BasicUriResolver extends \java\lang\Object_ implements \javax\xml\transform\URIResolver {
    public $logUtil = null;
    public $uriResolverStrings = null;
    public $extension = null;
    public static $jci_BasicUriResolver = false;

    public static function jclinit() {
        if (self::$jci_BasicUriResolver) {
            return;
        }
        self::$jci_BasicUriResolver = true;
    }

    public function initFields_BasicUriResolver() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->uriResolverStrings = \org\allbinary\data\tree\dom\URIResolverStrings::getInstance_0();
        return $this;
    }
    public function jinit_BasicUriResolver_1($extension) {
        $this->jinit_Object_0();
        $this->initFields_BasicUriResolver();
        $this->extension = $extension;
        return $this;
    }
    public function getExtension_0() {
        return $this->extension;
    }
    public function resolve_2($href, $base) {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
            $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
            $stringBuffer->append_1($href);
            $abPath = (new \org\allbinary\logic\io\path\AbFilePath())->jinit_AbFilePath_1($stringBuffer->toString_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XMLLOGGING)) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1($this->uriResolverStrings->ATTEMPT);
                $stringBuffer->append_1($href);
                $stringBuffer->append_1($this->uriResolverStrings->BASE);
                $stringBuffer->append_1($base);
                $stringBuffer->append_1($this->uriResolverStrings->NEW_PATH);
                $stringBuffer->append_1($abPath->toString_0());
                $stringBuffer->append_1($this->uriResolverStrings->NOTE);
                $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
                $stringBuffer->append_1($this->uriResolverStrings->URL_GLOBAL);
                $stringBuffer->append_1($this->uriResolverStrings->REQUIRED_EXTENSION);
                $stringBuffer->append_1($this->extension);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->uriResolverStrings->RESOLVE);
            }
            return (new \javax\xml\transform\stream\StreamSource())->jinit_StreamSource_1((new \org\allbinary\logic\control\crypt\file\CryptFileReader())->jinit_CryptFileReader_2(\org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::getInstance_0()->ENCRYPTED_EXTENSION)->getInputStream_1($abPath));
        } catch (\Throwable $jxN69680) {
            $jcN69680 = \JR::caught($jxN69680);
            if (($jcN69680 instanceof \javax\xml\transform\TransformerException)) {
                $e = $jcN69680;
            throw \JR::t($e);
            } else if (($jcN69680 instanceof \java\lang\Exception)) {
                $e = $jcN69680;
            throw \JR::t((new \javax\xml\transform\TransformerException())->jinit_TransformerException_1($e));
            } else {
                throw $jxN69680;
            }
        }
    }
    public function toString_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
            $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
            $stringBuffer->append_1($this->uriResolverStrings->IMPORT_URL);
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70812) {
            $jcN70812 = \JR::caught($jxN70812);
            if (($jcN70812 instanceof \java\lang\Exception)) {
                $e = $jcN70812;
            return 'BasicUriResolver - Does not work without webapp path should be changed';
            } else {
                throw $jxN70812;
            }
        }
    }
}

\org\allbinary\data\tree\dom\BasicUriResolver::jclinit();

