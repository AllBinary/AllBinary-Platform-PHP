<?php
// Generated Code Do Not Modify
namespace servlet\request;

class RequestHandler extends \servlet\request\HttpServlet {
    public $logUtil = null;
    public static $jci_RequestHandler = false;

    public static function jclinit() {
        if (self::$jci_RequestHandler) {
            return;
        }
        self::$jci_RequestHandler = true;
    }

    public function initFields_RequestHandler() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_RequestHandler_0() {
        $this->jinit_HttpServlet_0();
        $this->initFields_RequestHandler();
        return $this;
    }
    public function init_1($config) {
        parent::init_1($config);
    }
    public function destroy_0() {
    }
    public function processRequest_2($request, $response) {
        try {
            $response->setContentType_1('text/html');
            $out = $response->getWriter_0();
            $workflowInterface = \org\allbinary\logic\control\workflow\RequestWorkFlowFactory::getInstance_4($request, $response, $this->getServletConfig_0(), $this->getServletContext_0());
            if (($workflowInterface !== null)) {
                $out->print_1($workflowInterface->process_0());
            }
            $out->flush_0();
            $out->close_0();
        } catch (\Throwable $jxN68422) {
            $jcN68422 = \JR::caught($jxN68422);
            if (($jcN68422 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN68422;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SERVLETERROR)) {
                $this->logUtil->put_4('Servlet LicensingException', $this, 'processRequest()', $e);
            }
            $response->sendRedirect_1($this->abcs->globals->URLGLOBALS->LICENSEERRORPAGE);
            } else if (($jcN68422 instanceof \java\lang\Exception)) {
                $e = $jcN68422;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SERVLETERROR)) {
                $this->logUtil->put_4('Servlet Exception', $this, 'processRequest()', $e);
            }
            $response->sendRedirect_1($this->abcs->globals->URLGLOBALS->ERRORPAGE);
            } else {
                throw $jxN68422;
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
        return 'WorkFlow Request Handler';
    }
}

\servlet\request\RequestHandler::jclinit();

