<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\xmlrpc;

class XmlRpcAbeClient extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $remoteMethod = null;
    public $clientInfo = null;
    public $client = null;
    public $server = 0;
    public $start = 0;
    public $maxServers = 0;
    public $isDone = false;
    public $START_SERVER = null;
    public $TRYING = null;
    public $SEP = null;
    public $CLIENT_INFO = null;
    public $RESULT = null;
    public $INVALID = null;
    public $EXCEPTION_IN_CLIENT = null;
    public $SERVER_REPORTED_ERROR = null;
    public $UNKNOWN_ERROR = null;
    public $TRYING_OTHER_SERVERS = null;
    public $HOST_NOT_RESOLVED_MSG = null;
    public $HOST_NOT_RESOLVED = null;
    public $myRandomFactory = null;
    public static $jci_XmlRpcAbeClient = false;
    public static $isOnline = true;

    public static function jclinit() {
        if (self::$jci_XmlRpcAbeClient) {
            return;
        }
        self::$jci_XmlRpcAbeClient = true;
    }

    public function initFields_XmlRpcAbeClient() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->client = \org\apache\xmlrpc\NullXmlRpcHandler::$NULL_XML_RPC_HANDLER;
        $this->START_SERVER = 'Start With Server #';
        $this->TRYING = 'Trying Server #';
        $this->SEP = \org\allbinary\string\CommonLabels::getInstance_0()->COLON_SEP;
        $this->CLIENT_INFO = "Client Info: \n";
        $this->RESULT = (\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->RESULT_) . \JR::s(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE));
        $this->INVALID = 'License data is Invalid Trying Other Servers';
        $this->EXCEPTION_IN_CLIENT = 'Exception in client';
        $this->SERVER_REPORTED_ERROR = 'Server reported error';
        $this->UNKNOWN_ERROR = 'Unknown License Retrieval Failure';
        $this->TRYING_OTHER_SERVERS = 'IOException Trying Other Servers';
        $this->HOST_NOT_RESOLVED_MSG = 'Not Trying Again Since Host Unresolved';
        $this->HOST_NOT_RESOLVED = 'Host is unresolved';
        $this->myRandomFactory = \org\allbinary\game\rand\MyRandomFactory::getInstance_0();
        return $this;
    }
    public function jinit_XmlRpcAbeClient_2($clientInfo, $remoteMethod) {
        $this->jinit_Object_0();
        $this->initFields_XmlRpcAbeClient();
        $this->remoteMethod = $remoteMethod;
        $this->clientInfo = $clientInfo;
        if (($clientInfo->getNumberOfLicenseServers_0() > 1)) {
            $this->maxServers = \JR::i32($clientInfo->getNumberOfLicenseServers_0() - 2);
            $this->start = \JR::i32($this->myRandomFactory->getAbsoluteNextInt_1($this->maxServers) + 1);
        } else if (($clientInfo->getNumberOfLicenseServers_0() == 1)) {
            $this->maxServers = 0;
            $this->start = 0;
        }
        $this->isDone = false;
        $this->server = $this->start;
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->START_SERVER);
        $stringBuffer->appendint_1($this->getServer_0());
        $stringBuffer->append_1($this->SEP);
        $stringBuffer->append_1($clientInfo->getLicenseServer_1($this->getServer_0()));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function get_1($anyType) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($this->commonStrings->NOT_IMPLEMENTED, $this);
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }
    public function tryAnother_1($anyType) {
        if (($this->getServer_0() < $this->getMaxServers_0())) {
            $this->setServer_1(\JR::i32($this->getServer_0() + 1));
        } else {
            $this->setServer_1(0);
        }
        if ((($this->getServer_0() != $this->getStart_0()) && (!$this->isIsDone_0()))) {
            return $this->get_1($anyType);
        } else {
            $this->setIsDone_1(true);
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Tried All Servers But Still Failed'));
    }
    public function getClientInfo_0() {
        return $this->clientInfo;
    }
    public function getClient_0() {
        return $this->client;
    }
    public function setClient_1($client) {
        $this->client = $client;
    }
    public function getServer_0() {
        return $this->server;
    }
    public function setServer_1($server) {
        $this->server = $server;
    }
    public function getStart_0() {
        return $this->start;
    }
    public function setStart_1($start) {
        $this->start = $start;
    }
    public function getMaxServers_0() {
        return $this->maxServers;
    }
    public function setMaxServers_1($maxServers) {
        $this->maxServers = $maxServers;
    }
    public function isIsDone_0() {
        return $this->isDone;
    }
    public function setIsDone_1($isDone) {
        $this->isDone = $isDone;
    }
    public function getRemoteMethod_0() {
        return $this->remoteMethod;
    }
}

\org\allbinary\logic\communication\xmlrpc\XmlRpcAbeClient::jclinit();

