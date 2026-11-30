<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\request;

class MultipartRequestParams extends \org\allbinary\logic\communication\http\request\RequestParams {
    public $logUtil = null;
    public $special = false;
    public static $jci_MultipartRequestParams = false;

    public static function jclinit() {
        if (self::$jci_MultipartRequestParams) {
            return;
        }
        self::$jci_MultipartRequestParams = true;
    }

    public function initFields_MultipartRequestParams() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->special = false;
        return $this;
    }
    public function jinit_MultipartRequestParams_1_HttpServletRequest($request) {
        $this->jinit_RequestParams_0();
        $this->initFields_MultipartRequestParams();
        $this->processMultipartRequest_1($request);
        return $this;
    }
    public function jinit_MultipartRequestParams_1_PageContext($pageContext) {
        $this->jinit_RequestParams_0();
        $this->initFields_MultipartRequestParams();
        $this->processMultipartRequest_1($pageContext->getRequest_0());
        return $this;
    }
    public function setSpecial_0() {
        $this->special = true;
    }
    public function processMultipartRequest_1($request) {
        try {
            $specialRequest = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $multipartRequestList = \org\allbinary\logic\communication\http\file\upload\AbFileUploadFactory::getInstance_0()->getFileItemStreamList_1($request);
            if (($multipartRequestList !== null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $this->logUtil->putF_3(('FileItem List Size: ' . ($multipartRequestList->size_0())), $this, 'processMultipartRequest()');
                }
                $fileItemArray = $multipartRequestList->toArray_0();
                $size = \count($fileItemArray);
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $fileItem = $fileItemArray[$index];
                    $name = $fileItem->getName_0();
                    if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($name)) {
                        $specialRequest->put_2($fileItem->getFieldName_0(), $fileItem->getString_0());
                    } else {
                        $specialRequest->put_2($fileItem->getFieldName_0(), $fileItem);
                    }
                }
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $this->logUtil->putF_3(('Special Request Data: ' . \JR::s($specialRequest->toString_0())), $this, 'processMultipartRequest()');
                }
                $this->setSpecial_0();
                $this->setMap_1($specialRequest);
            }
        } catch (\Throwable $jxN78773) {
            $jcN78773 = \JR::caught($jxN78773);
            if (($jcN78773 instanceof \org\apache\commons\fileupload\FileUploadBase_InvalidContentTypeException)) {
                $e = $jcN78773;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                $this->logUtil->putF_3('Using Normal RequestParams', $this, 'processMultipartRequest()');
            }
            parent::setMap_1($request->getParameterMap_0());
            } else if (($jcN78773 instanceof \java\lang\Exception)) {
                $e = $jcN78773;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUESTERROR)) {
                $this->logUtil->putF_3('Should Not Occur', $this, 'processMultipartRequest()');
            }
            parent::setMap_1($request->getParameterMap_0());
            } else {
                throw $jxN78773;
            }
        }
    }
    public function toHashMap_0() {
        if ($this->special) {
            return $this->getMap_0();
        } else {
            return parent::toHashMap_0();
        }
    }
    public function jinit_MultipartRequestParams_1($a1) {
        if (\JR::isA($a1, 'HttpServletRequest')) {
            return $this->jinit_MultipartRequestParams_1_HttpServletRequest($a1);
        }
        if (\JR::isA($a1, 'PageContext')) {
            return $this->jinit_MultipartRequestParams_1_PageContext($a1);
        }
        return $this->jinit_MultipartRequestParams_1_HttpServletRequest($a1);
    }
}

\org\allbinary\logic\communication\http\request\MultipartRequestParams::jclinit();

