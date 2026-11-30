<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\workflow;

class RequestWorkFlowFactory extends \java\lang\Object_ {
    public static $jci_RequestWorkFlowFactory = false;

    public static function jclinit() {
        if (self::$jci_RequestWorkFlowFactory) {
            return;
        }
        self::$jci_RequestWorkFlowFactory = true;
    }

    public function initFields_RequestWorkFlowFactory() {
        return $this;
    }
    public function jinit_RequestWorkFlowFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RequestWorkFlowFactory();
        return $this;
    }
    public static function getInstance_4($request, $response, $servletConfig, $servletContext) {
        $httpRequest = $request;
        $requestCommand = $httpRequest->getPathInfo_0();
        $index = \JS::indexOf_1($requestCommand, \org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $storeName = \JS::substring_2($requestCommand, 0, $index);
        $requestName = \JS::substring_2($requestCommand, $index, \JS::length_0($requestCommand));
        return \org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0()->get_2($requestName, $storeName);
    }
    public static function getInstance_2($hashMap, $pageContext) {
        $workFlowName = $pageContext->getRequest_0()->getParameter_1(\org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0()->NAME);
        $weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($hashMap, $pageContext);
        $storeName = $weblisketSession->getStoreName_0();
        return \org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0()->get_2($workFlowName, $storeName);
    }
}

\org\allbinary\logic\control\workflow\RequestWorkFlowFactory::jclinit();

