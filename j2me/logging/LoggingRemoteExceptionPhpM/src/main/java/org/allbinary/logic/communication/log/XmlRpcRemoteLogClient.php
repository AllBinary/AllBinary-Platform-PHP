<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class XmlRpcRemoteLogClient extends \org\allbinary\logic\communication\xmlrpc\XmlRpcAbeClient {
    public $noCrypt = null;
    public static $jci_XmlRpcRemoteLogClient = false;

    public static function jclinit() {
        if (self::$jci_XmlRpcRemoteLogClient) {
            return;
        }
        self::$jci_XmlRpcRemoteLogClient = true;
    }

    public function initFields_XmlRpcRemoteLogClient() {
        $this->noCrypt = (new \org\allbinary\logic\system\security\crypt\jcehelper\NoCrypt())->jinit_NoCrypt_0();
        return $this;
    }
    public function jinit_XmlRpcRemoteLogClient_1($clientInfo) {
        $this->jinit_XmlRpcAbeClient_2($clientInfo, 'SSLLogServ.logUtil');
        $this->initFields_XmlRpcRemoteLogClient();
        return $this;
    }
    public function get_1($anyType) {
        try {
            $param = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $serverUrl = $this->getClientInfo_0()->getLicenseServer_1($this->getServer_0());
            $index = \JS::lastIndexOf_1($serverUrl, '/');
            $serverUrl = (\JR::s(\JS::substring_2($serverUrl, 0, \JR::i32($index + 1))) . 'logservssl.php');
            $xmlRpcClient = (new \org\apache\xmlrpc\XmlRpcClient())->jinit_XmlRpcClient_1($serverUrl);
            $this->setClient_1($xmlRpcClient);
            $xmlRpcClient->setBasicAuthentication_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $hashtable = $anyType;
            $param->add_1($hashtable);
            $result = $xmlRpcClient->executeWithCrypt_3($this->getRemoteMethod_0(), $param, $this->noCrypt);
            \java\lang\System::$out->println_1(((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->RESULT_) . \JR::s(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE)) . \JR::s(\JV::toString_0($result))));
            return $result;
        } catch (\Throwable $jxN70151) {
            $jcN70151 = \JR::caught($jxN70151);
            if (($jcN70151 instanceof \java\io\IOException)) {
                $e = $jcN70151;
            \java\lang\System::$out->println_1('IOException Trying Other Servers');
            if ((!\JS::startsWith_1($e->getMessage_0(), $this->HOST_NOT_RESOLVED))) {
                return $this->tryAnother_1($anyType);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->HOST_NOT_RESOLVED_MSG));
            }
            } else if (($jcN70151 instanceof \org\apache\xmlrpc\XmlRpcException)) {
                $e = $jcN70151;
            return $this->tryAnother_1($anyType);
            } else if (($jcN70151 instanceof \java\lang\Exception)) {
                $e = $jcN70151;
            return $this->tryAnother_1($anyType);
            } else {
                throw $jxN70151;
            }
        }
    }
}

\org\allbinary\logic\communication\log\XmlRpcRemoteLogClient::jclinit();

