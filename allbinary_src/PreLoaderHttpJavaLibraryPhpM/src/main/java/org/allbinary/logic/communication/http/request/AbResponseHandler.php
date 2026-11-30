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
        } catch (\Throwable $jxN68173) {
            $jcN68173 = \JR::caught($jxN68173);
            if (($jcN68173 instanceof \java\lang\Exception)) {
                $e2 = $jcN68173;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                $logUtil->put_4('Exception in Redirect Handling', 'AbResponseHandler', 'sendJspRedirect', $e);
            }
            throw \JR::t((new \javax\servlet\jsp\JspTagException())->jinit_JspTagException_0());
            } else {
                throw $jxN68173;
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
        } catch (\Throwable $jxN68638) {
            $jcN68638 = \JR::caught($jxN68638);
            if (($jcN68638 instanceof \java\lang\Exception)) {
                $e2 = $jcN68638;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                $logUtil->put_4('Exception in Redirect Handling', 'AbResponseHandler', 'sendJspRedirect', $e);
            }
            throw \JR::t((new \javax\servlet\ServletException())->jinit_ServletException_0());
            } else {
                throw $jxN68638;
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
        } catch (\Throwable $jxN69103) {
            $jcN69103 = \JR::caught($jxN69103);
            if (($jcN69103 instanceof \java\lang\Exception)) {
                $e2 = $jcN69103;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                $logUtil->put_4('Exception in Redirect Handling', 'AbResponseHandler', 'sendJspTagLicensingRedirect', $e);
            }
            throw \JR::t((new \javax\servlet\jsp\JspTagException())->jinit_JspTagException_0());
            } else {
                throw $jxN69103;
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
        } catch (\Throwable $jxN69568) {
            $jcN69568 = \JR::caught($jxN69568);
            if (($jcN69568 instanceof \java\lang\Exception)) {
                $e2 = $jcN69568;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                $logUtil->put_4('Exception in Redirect Handling', 'AbResponseHandler', 'sendServletLicensingRedirect', $e);
            }
            throw \JR::t((new \javax\servlet\ServletException())->jinit_ServletException_0());
            } else {
                throw $jxN69568;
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
            } catch (\Throwable $jxN70192) {
                $jcN70192 = \JR::caught($jxN70192);
                if (($jcN70192 instanceof \java\lang\Exception)) {
                    $e = $jcN70192;
                $pageContext->getOut_0()->print_1(('Error: ' . \JR::s($page)));
                } else {
                    throw $jxN70192;
                }
            }
        }
    }
}

\org\allbinary\logic\communication\http\request\AbResponseHandler::jclinit();

