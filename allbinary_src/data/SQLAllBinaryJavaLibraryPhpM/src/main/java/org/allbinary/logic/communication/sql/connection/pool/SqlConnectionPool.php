<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql\connection\pool;

class SqlConnectionPool extends \java\lang\Object_ {
    public $logUtil = null;
    public $stdUtil = null;
    public $connectionHashMap = null;
    public $FIRST_NEW_CONNECTION_CREATED = null;
    public $FIRST = null;
    public $NEW_CONNECTION_FOR = null;
    public $CREATED = null;
    public $NUMBER_OF_SQL_CONNECTIONS_FOR = null;
    public $NUMBER_OF_SQL_CONNECTION_VECTORS = null;
    public $IS = null;
    public $CONNECTION_ALLREADY_CLOSED = null;
    public $METHOD_GET = null;
    public $METHOD_ADD = null;
    public static $jci_SqlConnectionPool = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SqlConnectionPool) {
            return;
        }
        self::$jci_SqlConnectionPool = true;
        self::$instance = (new \org\allbinary\logic\communication\sql\connection\pool\SqlConnectionPool())->jinit_SqlConnectionPool_0();
    }

    public function initFields_SqlConnectionPool() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->stdUtil = \org\allbinary\logic\StdUtil::getInstance_0();
        $this->connectionHashMap = null;
        $this->FIRST_NEW_CONNECTION_CREATED = 'First New Connection Created: ';
        $this->FIRST = 'First ';
        $this->NEW_CONNECTION_FOR = 'New Connection For ';
        $this->CREATED = ' Created';
        $this->NUMBER_OF_SQL_CONNECTIONS_FOR = 'Number Of Sql Connections for: ';
        $this->NUMBER_OF_SQL_CONNECTION_VECTORS = 'Number Of Sql Connection Vectors: ';
        $this->IS = ' is ';
        $this->CONNECTION_ALLREADY_CLOSED = 'Connection AllReady Closed';
        $this->METHOD_GET = 'get()';
        $this->METHOD_ADD = 'add()';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_SqlConnectionPool_0() {
        $this->jinit_Object_0();
        $this->initFields_SqlConnectionPool();
        return $this;
    }
    public function get_1($url) {
        if (($this->connectionHashMap === null)) {
            $this->connectionHashMap = $this->stdUtil->createHashMap_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGPOOL)) {
                $this->logUtil->putF_3((\JR::s($this->FIRST_NEW_CONNECTION_CREATED) . \JR::s($url)), $this, $this->METHOD_GET);
            }
            return \java\sql\DriverManager::getConnection_1($url);
        } else {
            $connectionVector = $this->connectionHashMap->get_1($url);
            if (($connectionVector === null)) {
                $connectionVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGPOOL)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1($this->FIRST);
                    $stringBuffer->append_1($this->NEW_CONNECTION_FOR);
                    $stringBuffer->append_1($url);
                    $stringBuffer->append_1($this->CREATED);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_GET);
                }
                return \java\sql\DriverManager::getConnection_1($url);
            } else if (($connectionVector->size_0() == 0)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGPOOL)) {
                    $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->NEW_CONNECTION_FOR)->append_1($url)->append_1($this->CREATED)->toString_0(), $this, $this->METHOD_GET);
                }
                return \java\sql\DriverManager::getConnection_1($url);
            } else {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $size = $connectionVector->size_0();
                $i = 0;
                for (; ($i < $size); $i = \JR::i32($i + 1)) {
                    $sqlConnection = $connectionVector->get_1($i);
                    if ((!$sqlConnection->isClosed_0())) {
                        $connectionVector->remove_1($sqlConnection);
                        $this->connectionHashMap->put_2($url, $connectionVector);
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGPOOL)) {
                            $stringBuffer->delete_2(0, $stringBuffer->length_0());
                            $stringBuffer->append_1($this->NUMBER_OF_SQL_CONNECTIONS_FOR);
                            $stringBuffer->append_1($url);
                            $stringBuffer->append_1($this->IS);
                            $stringBuffer->appendint_1($connectionVector->size_0());
                            $this->logUtil->putF_3((\JR::s($this->NUMBER_OF_SQL_CONNECTION_VECTORS) . ($this->connectionHashMap->size_0())), $this, $this->METHOD_GET);
                            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_GET);
                        }
                        return $sqlConnection;
                    }
                }
            }
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGPOOL)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->NEW_CONNECTION_FOR);
            $stringBuffer->append_1($url);
            $stringBuffer->append_1($this->CREATED);
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_GET);
        }
        return \java\sql\DriverManager::getConnection_1($url);
    }
    public function add_2($url, $sqlConnection) {
        if ((!$sqlConnection->isClosed_0())) {
            $connectionVector = null;
            if (($this->connectionHashMap === null)) {
                $this->connectionHashMap = $this->stdUtil->createHashMap_0();
                $connectionVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
                $connectionVector->add_1($sqlConnection);
            } else {
                $connectionVector = $this->connectionHashMap->get_1($url);
                if (($connectionVector === null)) {
                    $connectionVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
                }
                $connectionVector->add_1($sqlConnection);
                $this->connectionHashMap->put_2($url, $connectionVector);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGPOOL)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1($this->NUMBER_OF_SQL_CONNECTIONS_FOR);
                $stringBuffer->append_1($url);
                $stringBuffer->append_1($this->IS);
                $stringBuffer->appendint_1($connectionVector->size_0());
                $this->logUtil->putF_3((\JR::s($this->NUMBER_OF_SQL_CONNECTION_VECTORS) . ($this->connectionHashMap->size_0())), $this, $this->METHOD_ADD);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_ADD);
            }
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGPOOL)) {
            $this->logUtil->putF_3($this->CONNECTION_ALLREADY_CLOSED, $this, $this->METHOD_ADD);
        }
    }
}

\org\allbinary\logic\communication\sql\connection\pool\SqlConnectionPool::jclinit();

