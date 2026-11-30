<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\installer;

class InitDb extends \java\lang\Object_ {
    public $anyType = null;
    public $METHOD_CALL_GET_HOST_NAME = null;
    public $METHOD_CALL_ADD_USERS = null;
    public $METHOD_CALL_ADD_DATABASES = null;
    public $METHOD_CALL_ADD_TABLES = null;
    public $METHOD_CALL_TEMP_MAIN_PATH = null;
    public $METHOD_CALL_MAIN_PATH = null;
    public static $jci_InitDb = false;

    public static function jclinit() {
        if (self::$jci_InitDb) {
            return;
        }
        self::$jci_InitDb = true;
    }

    public function initFields_InitDb() {
        $this->METHOD_CALL_GET_HOST_NAME = 'getHostName';
        $this->METHOD_CALL_ADD_USERS = 'addUsers';
        $this->METHOD_CALL_ADD_DATABASES = 'addDatabases';
        $this->METHOD_CALL_ADD_TABLES = 'addTables';
        $this->METHOD_CALL_TEMP_MAIN_PATH = 'useTemporaryMainPath';
        $this->METHOD_CALL_MAIN_PATH = 'useNormalMainPath';
        return $this;
    }
    public function jinit_InitDb_0() {
        $this->jinit_Object_0();
        $this->initFields_InitDb();
        return $this;
    }
    public function jinit_InitDb_1($dbConnectionInfo) {
        $this->jinit_Object_0();
        $this->initFields_InitDb();
        return $this;
    }
    public function setHelper_1($anyType) {
        $this->anyType = $anyType;
    }
    public function getHelper_0() {
        return $this->anyType;
    }
    public function getHostName_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_GET_HOST_NAME, null);
            $result = $method->invoke_2($this->anyType, null);
            return $result;
        } catch (\Throwable $jxN67855) {
            $jcN67855 = \JR::caught($jxN67855);
            if (($jcN67855 instanceof \java\lang\Exception)) {
                $e = $jcN67855;
            return null;
            } else {
                throw $jxN67855;
            }
        }
    }
    public function addUsers_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_ADD_USERS, null);
            $result = $method->invoke_2($this->anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN68125) {
            $jcN68125 = \JR::caught($jxN68125);
            if (($jcN68125 instanceof \java\lang\Exception)) {
                $e = $jcN68125;
            return false;
            } else {
                throw $jxN68125;
            }
        }
    }
    public function addDatabases_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_ADD_DATABASES, null);
            $result = $method->invoke_2($this->anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN68400) {
            $jcN68400 = \JR::caught($jxN68400);
            if (($jcN68400 instanceof \java\lang\Exception)) {
                $e = $jcN68400;
            return false;
            } else {
                throw $jxN68400;
            }
        }
    }
    public function addTables_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_ADD_TABLES, null);
            $result = $method->invoke_2($this->anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN68675) {
            $jcN68675 = \JR::caught($jxN68675);
            if (($jcN68675 instanceof \java\lang\Exception)) {
                $e = $jcN68675;
            return false;
            } else {
                throw $jxN68675;
            }
        }
    }
    public function useTemporaryMainPath_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_TEMP_MAIN_PATH, null);
            $result = $method->invoke_2($this->anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN68950) {
            $jcN68950 = \JR::caught($jxN68950);
            if (($jcN68950 instanceof \java\lang\Exception)) {
                $e = $jcN68950;
            return false;
            } else {
                throw $jxN68950;
            }
        }
    }
    public function useNormalMainPath_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_MAIN_PATH, null);
            $result = $method->invoke_2($this->anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN69225) {
            $jcN69225 = \JR::caught($jxN69225);
            if (($jcN69225 instanceof \java\lang\Exception)) {
                $e = $jcN69225;
            return false;
            } else {
                throw $jxN69225;
            }
        }
    }
}

\org\allbinary\business\installer\InitDb::jclinit();

