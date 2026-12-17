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
        } catch (\Throwable $jxN67889) {
            $jcN67889 = \JR::caught($jxN67889);
            if (($jcN67889 instanceof \java\lang\Exception)) {
                $e = $jcN67889;
            return null;
            } else {
                throw $jxN67889;
            }
        }
    }
    public function addUsers_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_ADD_USERS, null);
            $result = $method->invoke_2($this->anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN68159) {
            $jcN68159 = \JR::caught($jxN68159);
            if (($jcN68159 instanceof \java\lang\Exception)) {
                $e = $jcN68159;
            return false;
            } else {
                throw $jxN68159;
            }
        }
    }
    public function addDatabases_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_ADD_DATABASES, null);
            $result = $method->invoke_2($this->anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN68434) {
            $jcN68434 = \JR::caught($jxN68434);
            if (($jcN68434 instanceof \java\lang\Exception)) {
                $e = $jcN68434;
            return false;
            } else {
                throw $jxN68434;
            }
        }
    }
    public function addTables_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_ADD_TABLES, null);
            $result = $method->invoke_2($this->anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN68709) {
            $jcN68709 = \JR::caught($jxN68709);
            if (($jcN68709 instanceof \java\lang\Exception)) {
                $e = $jcN68709;
            return false;
            } else {
                throw $jxN68709;
            }
        }
    }
    public function useTemporaryMainPath_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_TEMP_MAIN_PATH, null);
            $result = $method->invoke_2($this->anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN68984) {
            $jcN68984 = \JR::caught($jxN68984);
            if (($jcN68984 instanceof \java\lang\Exception)) {
                $e = $jcN68984;
            return false;
            } else {
                throw $jxN68984;
            }
        }
    }
    public function useNormalMainPath_0() {
        try {
            $dynamicClass = \JR::getClass($this->anyType);
            $method = $dynamicClass->getMethod_2($this->METHOD_CALL_MAIN_PATH, null);
            $result = $method->invoke_2($this->anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN69259) {
            $jcN69259 = \JR::caught($jxN69259);
            if (($jcN69259 instanceof \java\lang\Exception)) {
                $e = $jcN69259;
            return false;
            } else {
                throw $jxN69259;
            }
        }
    }
}

\org\allbinary\business\installer\InitDb::jclinit();

