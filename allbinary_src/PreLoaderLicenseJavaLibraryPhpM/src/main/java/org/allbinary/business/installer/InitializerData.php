<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\installer;

class InitializerData extends \java\lang\Object_ {
    public $DBUSER = null;
    public $DBPASSWORD = null;
    public $ADMINJDBCDRIVER = null;
    public $ADMINSCHEMA = null;
    public $ADMINSERVER = null;
    public $ADMINPORT = null;
    public $CUSTOMERJDBCDRIVER = null;
    public $CUSTOMERNAME = null;
    public $CUSTOMERUSERNAME = null;
    public $CUSTOMERPASSWORD = null;
    public $CUSTOMERSCHEMA = null;
    public $CUSTOMERSERVER = null;
    public $CUSTOMERPORT = null;
    public $HISTORYJDBCDRIVER = null;
    public $HISTORYNAME = null;
    public $HISTORYUSERNAME = null;
    public $HISTORYPASSWORD = null;
    public $HISTORYSCHEMA = null;
    public $HISTORYSERVER = null;
    public $HISTORYPORT = null;
    public $LOGJDBCDRIVER = null;
    public $LOGNAME = null;
    public $LOGUSERNAME = null;
    public $LOGPASSWORD = null;
    public $LOGSCHEMA = null;
    public $LOGSERVER = null;
    public $LOGPORT = null;
    public $INVENTORYJDBCDRIVER = null;
    public $INVENTORYNAME = null;
    public $INVENTORYUSERNAME = null;
    public $INVENTORYPASSWORD = null;
    public $INVENTORYSCHEMA = null;
    public $INVENTORYSERVER = null;
    public $INVENTORYPORT = null;
    public $STATICPAGESJDBCDRIVER = null;
    public $STATICPAGESNAME = null;
    public $STATICPAGESUSERNAME = null;
    public $STATICPAGESPASSWORD = null;
    public $STATICPAGESSCHEMA = null;
    public $STATICPAGESSERVER = null;
    public $STATICPAGESPORT = null;
    public static $jci_InitializerData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InitializerData) {
            return;
        }
        self::$jci_InitializerData = true;
        self::$instance = (new \org\allbinary\business\installer\InitializerData())->jinit_InitializerData_0();
    }

    public function initFields_InitializerData() {
        $this->DBUSER = 'DBUSER';
        $this->DBPASSWORD = 'DBPASSWORD';
        $this->ADMINJDBCDRIVER = 'ADMIN_JDBCDRIVER';
        $this->ADMINSCHEMA = 'ADMINSCHEMA';
        $this->ADMINSERVER = 'ADMINSERVER';
        $this->ADMINPORT = 'ADMINPORT';
        $this->CUSTOMERJDBCDRIVER = 'CUSTOMER_JDBCDRIVER';
        $this->CUSTOMERNAME = 'CUSTOMERNAME';
        $this->CUSTOMERUSERNAME = 'CUSTOMERUSERNAME';
        $this->CUSTOMERPASSWORD = 'CUSTOMERPASSWORD';
        $this->CUSTOMERSCHEMA = 'CUSTOMERSCHEMA';
        $this->CUSTOMERSERVER = 'CUSTOMERSERVER';
        $this->CUSTOMERPORT = 'CUSTOMERPORT';
        $this->HISTORYJDBCDRIVER = 'HISTORY_JDBCDRIVER';
        $this->HISTORYNAME = 'HISTORYNAME';
        $this->HISTORYUSERNAME = 'HISTORYUSERNAME';
        $this->HISTORYPASSWORD = 'HISTORYPASSWORD';
        $this->HISTORYSCHEMA = 'HISTORYSCHEMA';
        $this->HISTORYSERVER = 'HISTORYSERVER';
        $this->HISTORYPORT = 'HISTORYPORT';
        $this->LOGJDBCDRIVER = 'LOG_JDBCDRIVER';
        $this->LOGNAME = 'LOGNAME';
        $this->LOGUSERNAME = 'LOGUSERNAME';
        $this->LOGPASSWORD = 'LOGPASSWORD';
        $this->LOGSCHEMA = 'LOGSCHEMA';
        $this->LOGSERVER = 'LOGSERVER';
        $this->LOGPORT = 'LOGPORT';
        $this->INVENTORYJDBCDRIVER = 'INVENTORY_JDBCDRIVER';
        $this->INVENTORYNAME = 'INVENTORYNAME';
        $this->INVENTORYUSERNAME = 'INVENTORYUSERNAME';
        $this->INVENTORYPASSWORD = 'INVENTORYPASSWORD';
        $this->INVENTORYSCHEMA = 'INVENTORYSCHEMA';
        $this->INVENTORYSERVER = 'INVENTORYSERVER';
        $this->INVENTORYPORT = 'INVENTORYPORT';
        $this->STATICPAGESJDBCDRIVER = 'STATICPAGES_JDBCDRIVER';
        $this->STATICPAGESNAME = 'STATICPAGESNAME';
        $this->STATICPAGESUSERNAME = 'STATICPAGESUSERNAME';
        $this->STATICPAGESPASSWORD = 'STATICPAGESPASSWORD';
        $this->STATICPAGESSCHEMA = 'STATICPAGESSCHEMA';
        $this->STATICPAGESSERVER = 'STATICPAGESSERVER';
        $this->STATICPAGESPORT = 'STATICPAGESPORT';
        return $this;
    }

    public function jinit_InitializerData_0() {
        $this->jinit_Object_0();
        $this->initFields_InitializerData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getJdbcDriverSolutionInfo_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('The following describes the possible problems and solutions regarding the Jdbc Driver error(s):<p/>');
        $stringBuffer->append_1('1. A JDBC driver you specified is not in your classpath.<br/>');
        $stringBuffer->append_1('Solution 1: Move the JDBC driver into any directory specified in the existing classpath. <br/>');
        $stringBuffer->append_1('Solution 2: Add the directory that contains the JDBC driver to the classpath.<br/>');
        $stringBuffer->append_1('Solution 3: Add the JDBC driver to the WEB-INF/lib directory where you installed this webapp.<br/>');
        $stringBuffer->append_1('2. The JDBC driver you specified does not exit.<br/>');
        $stringBuffer->append_1('Solution: Get a JDBC driver. <br/>');
        $stringBuffer->append_1('3. The JDBC driver you specified is not valid.<br/>');
        $stringBuffer->append_1('Solution: Use a valid JDBC driver.<p/>');
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\business\installer\InitializerData::jclinit();

