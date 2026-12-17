<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\request;

class AbResponseHandler extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_AbResponseHandler = false;

    public static function jclinit() {
        if (self::$jci_AbResponseHandler) {
            return;
        }
        self::$jci_AbResponseHandler = true;
    }

    public function initFields_AbResponseHandler() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AbResponseHandler_0() {
        $this->jinit_Object_0();
        $this->initFields_AbResponseHandler();
        return $this;
    }
    public static function sendJspTagRedirect_2($pageContext, $e) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $logUtil->put_4('Jsp Tag Exception', 'AbResponseHandler', 'sendJspRedirect()', $e);
            }
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendRedirect_2($pageContext, \org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->ERRORPAGE);
        } catch (\Throwable $jxN68190) {
            $jcN68190 = \JR::caught($jxN68190);
            if (($jcN68190 instanceof \java\lang\Exception)) {
                $e2 = $jcN68190;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                $logUtil->put_4('Exception in Redirect Handling', 'AbResponseHandler', 'sendJspRedirect', $e);
            }
            throw \JR::t((new \javax\servlet\jsp\JspTagException())->jinit_JspTagException_0());
            } else {
                throw $jxN68190;
            }
        }
    }
    public static function sendServletRedirect_2($pageContext, $e) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $logUtil->put_4('Jsp Tag Exception', 'AbResponseHandler', 'sendJspRedirect()', $e);
            }
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendRedirect_2($pageContext, \org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->ERRORPAGE);
        } catch (\Throwable $jxN68655) {
            $jcN68655 = \JR::caught($jxN68655);
            if (($jcN68655 instanceof \java\lang\Exception)) {
                $e2 = $jcN68655;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                $logUtil->put_4('Exception in Redirect Handling', 'AbResponseHandler', 'sendJspRedirect', $e);
            }
            throw \JR::t((new \javax\servlet\ServletException())->jinit_ServletException_0());
            } else {
                throw $jxN68655;
            }
        }
    }
    public static function sendJspTagLicensingRedirect_2($pageContext, $e) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $logUtil->put_4('Licensing Exception', 'AbResponseHandler', 'sendJspTagLicensingRedirect()', $e);
            }
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendRedirect_2($pageContext, \org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->LICENSEERRORPAGE);
        } catch (\Throwable $jxN69120) {
            $jcN69120 = \JR::caught($jxN69120);
            if (($jcN69120 instanceof \java\lang\Exception)) {
                $e2 = $jcN69120;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                $logUtil->put_4('Exception in Redirect Handling', 'AbResponseHandler', 'sendJspTagLicensingRedirect', $e);
            }
            throw \JR::t((new \javax\servlet\jsp\JspTagException())->jinit_JspTagException_0());
            } else {
                throw $jxN69120;
            }
        }
    }
    public static function sendServletLicensingRedirect_2($pageContext, $e) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $logUtil->put_4('Licensing Exception', 'AbResponseHandler', 'sendServletLicensingRedirect()', $e);
            }
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendRedirect_2($pageContext, \org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->LICENSEERRORPAGE);
        } catch (\Throwable $jxN69585) {
            $jcN69585 = \JR::caught($jxN69585);
            if (($jcN69585 instanceof \java\lang\Exception)) {
                $e2 = $jcN69585;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                $logUtil->put_4('Exception in Redirect Handling', 'AbResponseHandler', 'sendServletLicensingRedirect', $e);
            }
            throw \JR::t((new \javax\servlet\ServletException())->jinit_ServletException_0());
            } else {
                throw $jxN69585;
            }
        }
    }
    public static function sendRedirect_2($pageContext, $page) {
        $request = $pageContext->getRequest_0();
        $response = $pageContext->getResponse_0();
        $requestDispatcher = $request->getRequestDispatcher_1($page);
        if ($response->isCommitted_0()) {
            $response->sendRedirect_1($page);
        } else {
            try {
                $requestDispatcher->forward_2($request, $response);
            } catch (\Throwable $jxN70209) {
                $jcN70209 = \JR::caught($jxN70209);
                if (($jcN70209 instanceof \java\lang\Exception)) {
                    $e = $jcN70209;
                $pageContext->getOut_0()->print_1(('Error: ' . \JR::s($page)));
                } else {
                    throw $jxN70209;
                }
            }
        }
    }
}

\org\allbinary\logic\communication\http\request\AbResponseHandler::jclinit();

