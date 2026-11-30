<?php
// Generated Code Do Not Modify
namespace org\apache\xmlrpc;

class XmlRpcException extends \java\lang\Exception {
    public static $jci_XmlRpcException = false;

    public static function jclinit() {
        if (self::$jci_XmlRpcException) {
            return;
        }
        self::$jci_XmlRpcException = true;
    }

    public function initFields_XmlRpcException() {
        return $this;
    }
    public function jinit_XmlRpcException_2($code, $message) {
        $this->jinit_Exception_1($message);
        $this->initFields_XmlRpcException();
        return $this;
    }
}

\org\apache\xmlrpc\XmlRpcException::jclinit();

