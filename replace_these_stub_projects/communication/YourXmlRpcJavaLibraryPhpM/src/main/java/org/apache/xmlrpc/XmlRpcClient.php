<?php
// Generated Code Do Not Modify
namespace org\apache\xmlrpc;

class XmlRpcClient extends \java\lang\Object_ implements \org\apache\xmlrpc\XmlRpcHandler {
    public $url = null;
    public static $jci_XmlRpcClient = false;

    public static function jclinit() {
        if (self::$jci_XmlRpcClient) {
            return;
        }
        self::$jci_XmlRpcClient = true;
    }

    public function initFields_XmlRpcClient() {
        return $this;
    }
    public function jinit_XmlRpcClient_1($url) {
        $this->jinit_Object_0();
        $this->initFields_XmlRpcClient();
        $this->url = (new \java\net\URL())->jinit_URL_1($url);
        return $this;
    }
    public function getURL_0() {
        return $this->url;
    }
    public function setBasicAuthentication_2($user, $password) {
    }
    public function execute_2($method, $params) {
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }
    public function executeWithCrypt_3($method, $params, $cryptInterface) {
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }
}

\org\apache\xmlrpc\XmlRpcClient::jclinit();

