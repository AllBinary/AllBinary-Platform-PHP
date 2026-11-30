<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing\registration;

class XmlRpcRemoteLicenseRegistrationClient extends \org\allbinary\logic\communication\xmlrpc\XmlRpcAbeClient {
    public $logUtil = null;
    public $PAGE = null;
    public static $jci_XmlRpcRemoteLicenseRegistrationClient = false;

    public static function jclinit() {
        if (self::$jci_XmlRpcRemoteLicenseRegistrationClient) {
            return;
        }
        self::$jci_XmlRpcRemoteLicenseRegistrationClient = true;
    }

    public function initFields_XmlRpcRemoteLicenseRegistrationClient() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->PAGE = 'licenseregistrationserverssl.php';
        return $this;
    }
    public function jinit_XmlRpcRemoteLicenseRegistrationClient_1($clientInfo) {
        $this->jinit_XmlRpcAbeClient_2($clientInfo, 'LicenseRegistrationServer.process');
        $this->initFields_XmlRpcRemoteLicenseRegistrationClient();
        $this->setServer_1(0);
        return $this;
    }
    public function get_2($anyType, $cryptInterface) {
        try {
            $server = $this->getClientInfo_0()->getLicenseServer_1($this->getServer_0());
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->TRYING);
            $stringBuffer->appendint_1($this->getServer_0());
            $stringBuffer->append_1($this->SEP);
            $stringBuffer->append_1($server);
            $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL) . \JR::s($stringBuffer->toString_0())), $this, $this->commonStrings->GET);
            $param = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $serverUrl = $this->getClientInfo_0()->getLicenseServer_1($this->getServer_0());
            $index = \JS::lastIndexOf_1($serverUrl, '/');
            $serverUrl = (\JR::s(\JS::substring_2($serverUrl, 0, \JR::i32($index + 1))) . \JR::s($this->PAGE));
            $xmlRpcClient = (new \org\apache\xmlrpc\XmlRpcClient())->jinit_XmlRpcClient_1($serverUrl);
            $this->setClient_1($xmlRpcClient);
            $xmlRpcClient->setBasicAuthentication_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $hashtable = $anyType;
            $this->logUtil->putF_3((\JR::str($this->CLIENT_INFO) . \JR::s($hashtable->toString_0())), $this, $this->commonStrings->GET);
            $param->add_1($hashtable);
            $result = $xmlRpcClient->executeWithCrypt_3($this->getRemoteMethod_0(), $param, $cryptInterface);
            $this->logUtil->putF_3((\JR::str($this->RESULT) . \JR::s(\JV::toString_0($result))), $this, $this->commonStrings->GET);
            \org\allbinary\logic\communication\xmlrpc\XmlRpcAbeClient::$isOnline = true;
            return $result;
        } catch (\Throwable $jxN70578) {
            $jcN70578 = \JR::caught($jxN70578);
            if (($jcN70578 instanceof \java\io\IOException)) {
                $e = $jcN70578;
            $this->logUtil->putF_3((\JR::str($this->TRYING_OTHER_SERVERS) . \JR::s(\org\allbinary\logic\java\exception\ExceptionUtil::getInstance_0()->getStackTrace_1($e))), $this, $this->commonStrings->GET);
            if ((!\JS::startsWith_1($e->getMessage_0(), $this->HOST_NOT_RESOLVED))) {
                return $this->tryAnother_1($anyType);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->HOST_NOT_RESOLVED_MSG));
            }
            } else if (($jcN70578 instanceof \org\apache\xmlrpc\XmlRpcException)) {
                $e = $jcN70578;
            $this->logUtil->put_4($this->SERVER_REPORTED_ERROR, $this, $this->commonStrings->GET, $e);
            return $this->tryAnother_1($anyType);
            } else if (($jcN70578 instanceof \java\lang\Exception)) {
                $e = $jcN70578;
            $this->logUtil->put_4($this->UNKNOWN_ERROR, $this, $this->commonStrings->GET, $e);
            return $this->tryAnother_1($anyType);
            } else {
                throw $jxN70578;
            }
        }
    }
}

\org\allbinary\logic\system\security\licensing\registration\XmlRpcRemoteLicenseRegistrationClient::jclinit();

