<?php
// Generated Code Do Not Modify
namespace org\allbinary\servlet\file;

class DownloadFileServlet extends \javax\servlet\http\HttpServlet {
    public $logUtil = null;
    public $commonStrings = null;
    public $DOWNLOAD = null;
    public $DEFAULT_BUFFER_SIZE = 0;
    public static $jci_DownloadFileServlet = false;

    public static function jclinit() {
        if (self::$jci_DownloadFileServlet) {
            return;
        }
        self::$jci_DownloadFileServlet = true;
    }

    public function initFields_DownloadFileServlet() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->DOWNLOAD = 'download';
        $this->DEFAULT_BUFFER_SIZE = 16384;
        return $this;
    }

    public function jinit_DownloadFileServlet_0() {
        $this->jinit_HttpServlet_0();
        $this->initFields_DownloadFileServlet();
        return $this;
    }
    public function processRequest_2($request, $response) {
        $inputStream = null;
        try {
            \org\allbinary\servlet\BlisketServletUtil::getInstance_0()->init_1($request);
            $requestPath = $request->getRequestURI_0();
            if (($requestPath === null)) {
                $response->sendError_1(\javax\servlet\http\HttpServletResponse::$SC_NOT_FOUND);
                return;
            }
            $beginIndex = \JS::indexOf_1($requestPath, $this->DOWNLOAD);
            $filePath = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            if (($beginIndex >= 0)) {
                $filePath = \JS::substring_1($requestPath, \JR::i32($beginIndex + \JS::length_0($this->DOWNLOAD)));
            } else {
                $response->sendError_1(\javax\servlet\http\HttpServletResponse::$SC_NOT_FOUND);
            }
            $file = \org\allbinary\logic\io\file\AbFile::createAbFile_1((\JR::s(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . \JR::s($filePath)));
            if ((!$file->exists_0())) {
                $response->sendError_1(\javax\servlet\http\HttpServletResponse::$SC_NOT_FOUND);
                return;
            }
            $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $authenticationHelper = (new \admin\taghelpers\AuthenticationHelperFactory())->jinit_AuthenticationHelperFactory_0()->getInstance_2($hashMap, $request);
            if ($authenticationHelper->isAuthenticated_0()) {
                if (\admin\taghelpers\AuthenticationHelperUtil::getInstance_0()->isAuthorized_2($authenticationHelper, $filePath)) {
                    $inputStream = \org\allbinary\logic\io\CloudStreamUtil::getInstance_0()->getFile_1($file);
                    $contentType = $this->getServletContext_0()->getMimeType_1($file->getName_0());
                    if (($contentType === null)) {
                        $contentType = 'application/octet-stream';
                    }
                    $response->reset_0();
                    $response->setBufferSize_1($this->DEFAULT_BUFFER_SIZE);
                    $response->setContentType_1($contentType);
                    $response->setHeader_2('Content-Length', \java\lang\String_::valueOf_1($file->length_0()));
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1("attachment; filename=\"");
                    $stringBuffer->append_1($file->getName_0());
                    $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->QUOTE);
                    $response->setHeader_2('Content-Disposition', $stringBuffer->toString_0());
                    \org\allbinary\logic\io\StreamUtil::getInstance_0()->get_3($inputStream, $response->getOutputStream_0(), \JR::newArray(16348, 0));
                } else {
                    $response->sendError_2(\javax\servlet\http\HttpServletResponse::$SC_UNAUTHORIZED, 'You are not Authorized');
                }
            } else {
                $response->sendError_2(\javax\servlet\http\HttpServletResponse::$SC_UNAUTHORIZED, 'Please Login');
            }
        } catch (\Throwable $jxN72802) {
            $jcN72802 = \JR::caught($jxN72802);
            if (($jcN72802 instanceof \java\lang\Exception)) {
                $e = $jcN72802;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'processRequest()', $e);
            }
            $response->sendError_1(\javax\servlet\http\HttpServletResponse::$SC_NOT_FOUND);
            } else {
                throw $jxN72802;
            }
        } finally {
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($response->getOutputStream_0());
            if ((!\org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($inputStream))) {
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
        return 'Serves Up Cloud Files';
    }
}

\org\allbinary\servlet\file\DownloadFileServlet::jclinit();

