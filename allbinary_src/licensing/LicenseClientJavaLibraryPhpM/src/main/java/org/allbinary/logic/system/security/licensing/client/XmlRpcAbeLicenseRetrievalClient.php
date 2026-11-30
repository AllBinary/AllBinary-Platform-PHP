<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing\client;

class XmlRpcAbeLicenseRetrievalClient extends \org\allbinary\logic\communication\xmlrpc\XmlRpcAbeClient {
    public $logUtil = null;
    public static $jci_XmlRpcAbeLicenseRetrievalClient = false;

    public static function jclinit() {
        if (self::$jci_XmlRpcAbeLicenseRetrievalClient) {
            return;
        }
        self::$jci_XmlRpcAbeLicenseRetrievalClient = true;
    }

    public function initFields_XmlRpcAbeLicenseRetrievalClient() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_XmlRpcAbeLicenseRetrievalClient_1($clientInfo) {
        $this->jinit_XmlRpcAbeClient_2($clientInfo, 'LicServ.getLicense');
        $this->initFields_XmlRpcAbeLicenseRetrievalClient();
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
            $xmlRpcClient = (new \org\apache\xmlrpc\XmlRpcClient())->jinit_XmlRpcClient_1($server);
            $this->setClient_1($xmlRpcClient);
            $xmlRpcClient->setBasicAuthentication_2(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $hashtable = $this->getClientInfo_0()->toHashtable_0();
            $this->logUtil->putF_3((\JR::str($this->CLIENT_INFO) . \JR::s($hashtable->toString_0())), $this, $this->commonStrings->GET);
            $param->add_1($hashtable);
            $result = $xmlRpcClient->executeWithCrypt_3($this->getRemoteMethod_0(), $param, $cryptInterface);
            $this->logUtil->putF_3((\JR::str($this->RESULT) . \JR::s(\JV::toString_0($result))), $this, $this->commonStrings->GET);
            $resultHashtable = $result;
            if ((!\org\allbinary\logic\system\security\licensing\AbeClientLicense::hasRequiredKeys_1($resultHashtable))) {
                $this->logUtil->putF_3($this->INVALID, $this, $this->commonStrings->GET);
                return $this->tryAnother_1($anyType);
            }
            $abeLicenseInterface = (new \org\allbinary\logic\system\security\licensing\AbeClientLicense())->jinit_AbeClientLicense_1($resultHashtable);
            $this->logUtil->putF_3((\JR::s($this->commonStrings->END) . \JR::s($stringBuffer->toString_0())), $this, $this->commonStrings->GET);
            \org\allbinary\logic\communication\xmlrpc\XmlRpcAbeClient::$isOnline = true;
            return $abeLicenseInterface;
        } catch (\Throwable $jxN70769) {
            $jcN70769 = \JR::caught($jxN70769);
            if (($jcN70769 instanceof \java\io\IOException)) {
                $e = $jcN70769;
            $this->logUtil->put_4($this->EXCEPTION_IN_CLIENT, $this, $this->commonStrings->GET, $e);
            $this->logUtil->putF_3((\JR::str($this->TRYING_OTHER_SERVERS) . \JR::s(\org\allbinary\logic\java\exception\ExceptionUtil::getInstance_0()->getStackTrace_1($e))), $this, $this->commonStrings->GET);
            if ((!\JS::startsWith_1($e->getMessage_0(), $this->HOST_NOT_RESOLVED))) {
                return $this->tryAnother_1($anyType);
            } else {
                \org\allbinary\logic\communication\xmlrpc\XmlRpcAbeClient::$isOnline = false;
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->HOST_NOT_RESOLVED_MSG));
            }
            } else if (($jcN70769 instanceof \org\apache\xmlrpc\XmlRpcException)) {
                $e = $jcN70769;
            $this->logUtil->put_4($this->SERVER_REPORTED_ERROR, $this, $this->commonStrings->GET, $e);
            return $this->tryAnother_1($anyType);
            } else if (($jcN70769 instanceof \java\lang\Exception)) {
                $e = $jcN70769;
            $this->logUtil->put_4($this->UNKNOWN_ERROR, $this, $this->commonStrings->GET, $e);
            return $this->tryAnother_1($anyType);
            } else {
                throw $jxN70769;
            }
        }
    }
}

\org\allbinary\logic\system\security\licensing\client\XmlRpcAbeLicenseRetrievalClient::jclinit();

