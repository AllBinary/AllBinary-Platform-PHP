<?php
// Generated Code Do Not Modify
namespace org\apache\xmlrpc;

class NullXmlRpcHandler extends \java\lang\Object_ implements \org\apache\xmlrpc\XmlRpcHandler {
    public static $jci_NullXmlRpcHandler = false;
    public static $NULL_XML_RPC_HANDLER = null;

    public static function jclinit() {
        if (self::$jci_NullXmlRpcHandler) {
            return;
        }
        self::$jci_NullXmlRpcHandler = true;
        self::$NULL_XML_RPC_HANDLER = (new \org\apache\xmlrpc\NullXmlRpcHandler())->jinit_NullXmlRpcHandler_0();
    }

    public function initFields_NullXmlRpcHandler() {
        return $this;
    }

    public function jinit_NullXmlRpcHandler_0() {
        $this->jinit_Object_0();
        $this->initFields_NullXmlRpcHandler();
        return $this;
    }
    public function execute_2($method, $params) {
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }
}

\org\apache\xmlrpc\NullXmlRpcHandler::jclinit();

