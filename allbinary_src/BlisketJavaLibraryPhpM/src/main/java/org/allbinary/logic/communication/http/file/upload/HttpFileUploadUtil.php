<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\file\upload;

class HttpFileUploadUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_HttpFileUploadUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HttpFileUploadUtil) {
            return;
        }
        self::$jci_HttpFileUploadUtil = true;
        self::$instance = (new \org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil())->jinit_HttpFileUploadUtil_0();
    }

    public function initFields_HttpFileUploadUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_HttpFileUploadUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_HttpFileUploadUtil();
        return $this;
    }
    public function isValid_1($anyType) {
        if ((($anyType !== null) && (!(\JR::instanceOf($anyType, 'String'))))) {
            if (($anyType instanceof \org\apache\commons\fileupload\FileItem)) {
                return true;
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Object Not Instance Of FileItem but is: ' . \JR::s(\org\allbinary\logic\java\anyType\clazz\ClassUtil::viewAll_2($anyType, \org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE)))));
            }
        }
        return false;
    }
    public static function log_1_FileItemStream($fileItem) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $stringBuffer->append_1('FileItem Log:');
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1('Content Type:');
        $stringBuffer->append_1($fileItem->getContentType_0());
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1('Field Name:');
        $stringBuffer->append_1($fileItem->getFieldName_0());
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1('Name:');
        $stringBuffer->append_1($fileItem->getName_0());
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1('Size:');
        $stringBuffer->append_1(' Not Calculated Yet');
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTP)) {
            $logUtil->putF_3($stringBuffer->toString_0(), self::getInstance_0(), 'log()');
        }
    }
    public static function log_1_FileItem($fileItem) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $stringBuffer->append_1('FileItem Log:');
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1('Content Type:');
        $stringBuffer->append_1($fileItem->getContentType_0());
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1('Field Name:');
        $stringBuffer->append_1($fileItem->getFieldName_0());
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1('Name:');
        $stringBuffer->append_1($fileItem->getName_0());
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1('Size:');
        $stringBuffer->appendlong_1(\JR::d2l($fileItem->getSize_0()));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $logUtil->putF_3($stringBuffer->toString_0(), self::getInstance_0(), 'log()');
        }
    }
    public static function log_1($a1) {
        if (\JR::isA($a1, 'FileItemStream')) {
            return self::log_1_FileItemStream($a1);
        }
        if (\JR::isA($a1, 'FileItem')) {
            return self::log_1_FileItem($a1);
        }
        return self::log_1_FileItemStream($a1);
    }
}

\org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::jclinit();

