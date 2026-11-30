<?php
// Generated Code Do Not Modify
namespace org\allbinary\servlet\file;

class UploadFileServlet extends \javax\servlet\http\HttpServlet {
    public $logUtil = null;
    public $commonStrings = null;
    public $requestHashMap = null;
    public $fileName = null;
    public static $jci_UploadFileServlet = false;

    public static function jclinit() {
        if (self::$jci_UploadFileServlet) {
            return;
        }
        self::$jci_UploadFileServlet = true;
    }

    public function initFields_UploadFileServlet() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_UploadFileServlet_0() {
        $this->jinit_HttpServlet_0();
        $this->initFields_UploadFileServlet();
        return $this;
    }
    public function processRequest_2($request, $response) {
        $isError = false;
        $inputStream = null;
        try {
            \org\allbinary\servlet\BlisketServletUtil::getInstance_0()->init_1($request);
            $this->requestHashMap = (new \org\allbinary\logic\communication\http\request\MultipartRequestParams())->jinit_MultipartRequestParams_1($request)->toHashMap_0();
            $filePath = $this->requestHashMap->get_1(\org\allbinary\logic\communication\http\file\upload\FileUploadData::getInstance_0()->UPLOAD_TO_FILE_PATH);
            if (($filePath === null)) {
                $isError = true;
                $response->sendError_1(\javax\servlet\http\HttpServletResponse::$SC_NOT_FOUND);
                return;
            }
            $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $authenticationHelper = (new \admin\taghelpers\AuthenticationHelperFactory())->jinit_AuthenticationHelperFactory_0()->getInstance_2($hashMap, $request);
            if ($authenticationHelper->isAuthenticated_0()) {
                if (\admin\taghelpers\AuthenticationHelperUtil::getInstance_0()->isAuthorized_2($authenticationHelper, $filePath)) {
                    $this->saveFile_1($filePath);
                    $response->setContentType_1('text/plain');
                    $response->getOutputStream_0()->write_1(\JS::getBytes_0('OK!'));
                } else {
                    $isError = true;
                    $response->sendError_2(\javax\servlet\http\HttpServletResponse::$SC_UNAUTHORIZED, 'You are not Authorized');
                }
            } else {
                $isError = true;
                $response->sendError_2(\javax\servlet\http\HttpServletResponse::$SC_UNAUTHORIZED, 'Please Login');
            }
        } catch (\Throwable $jxN73398) {
            $jcN73398 = \JR::caught($jxN73398);
            if (($jcN73398 instanceof \java\lang\Exception)) {
                $e = $jcN73398;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'processRequest()', $e);
            }
            $isError = true;
            $response->sendError_1(\javax\servlet\http\HttpServletResponse::$SC_NOT_FOUND);
            } else {
                throw $jxN73398;
            }
        } finally {
            if ((!$isError)) {
                \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($response->getOutputStream_0());
            }
            if ((!\org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($inputStream))) {
            }
        }
    }
    public function saveFile_1($filePath) {
        $fileOutputStream = null;
        try {
            $fileItem = $this->requestHashMap->get_1(\org\allbinary\logic\communication\http\file\upload\FileUploadData::getInstance_0()->FILE_DATA);
            if ((($fileItem !== null) && ($fileItem->getSize_0() > 1))) {
                $this->fileName = \org\allbinary\logic\communication\http\request\HttpRequestUtil::getInstance_0()->generateFileName_1($fileItem->getName_0());
                if ((\JS::endsWith_1($filePath, '/') || \JS::endsWith_1($filePath, "\\"))) {
                    $filePath = (\JR::s($filePath) . \JR::s($this->fileName));
                }
                $file = \org\allbinary\logic\io\file\AbFile::createAbFile_1((\JR::s(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . \JR::s($filePath)));
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1('Uploaded File: ');
                    $stringBuffer->append_1($this->fileName);
                    $stringBuffer->append_1(' New File: ');
                    $stringBuffer->append_1($file->getPath_0());
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'saveFile()');
                }
                \org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::log_1($fileItem);
                $byteArray = $fileItem->get_0();
                if ($file->isFile_0()) {
                    $file->delete_0();
                    $file->createNewFile_0();
                }
                $fileOutputStream = \org\allbinary\logic\io\AbFileOutputStream::createFromAbFile_1($file);
                $fileOutputStream->write_1($byteArray);
            }
        } finally {
            if (($fileOutputStream !== null)) {
                $fileOutputStream->close_0();
            }
        }
    }
    public function doGet_2($request, $response) {
        $this->processRequest_2($request, $response);
    }
    public function doPost_2($request, $response) {
        $this->processRequest_2($request, $response);
    }
    public function getServletInfo_0() {
        return 'Upload Cloud Files';
    }
}

\org\allbinary\servlet\file\UploadFileServlet::jclinit();

