<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class FREEBLISKET_PATH_GLOBALS extends \java\lang\Object_ {
    public $INSTALLPATH = null;
    public $XSLPATH = null;
    public $TEMPLATEPATH = null;
    public $STYLEPATH = null;
    public $THEMEPATH = null;
    public $DBINITPATH = null;
    public $LINEDATAPATH = null;
    public $CONFIGURATIONPATH = null;
    public $USERCONFIGURATIONPATH = null;
    public $CONTEXTCONFIGURATIONPATH = null;
    public $LICENSEERRORPAGE = null;
    public $ERRORPAGE = null;
    public static $jci_FREEBLISKET_PATH_GLOBALS = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FREEBLISKET_PATH_GLOBALS) {
            return;
        }
        self::$jci_FREEBLISKET_PATH_GLOBALS = true;
        self::$instance = (new \org\allbinary\globals\FREEBLISKET_PATH_GLOBALS())->jinit_FREEBLISKET_PATH_GLOBALS_0();
    }

    public function initFields_FREEBLISKET_PATH_GLOBALS() {
        $this->TEMPLATEPATH = ('template' . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR));
        $this->STYLEPATH = ((\JR::s($this->TEMPLATEPATH) . 'style') . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR));
        $this->THEMEPATH = ((\JR::s($this->STYLEPATH) . 'theme') . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR));
        $this->DBINITPATH = ((\JR::s(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->INIT_PATH) . 'db') . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR));
        $this->LINEDATAPATH = ((\JR::s(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->INIT_PATH) . 'lineData') . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR));
        $this->LICENSEERRORPAGE = 'LicensingError.jsp';
        $this->ERRORPAGE = 'Error.jsp';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_FREEBLISKET_PATH_GLOBALS_0() {
        $this->jinit_Object_0();
        $this->initFields_FREEBLISKET_PATH_GLOBALS();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('install');
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $this->INSTALLPATH = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->INIT_PATH);
        $stringBuffer->append_1('views');
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $this->XSLPATH = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($this->XSLPATH);
        $stringBuffer->append_1('configuration');
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $this->CONFIGURATIONPATH = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($this->CONFIGURATIONPATH);
        $stringBuffer->append_1('user');
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $this->USERCONFIGURATIONPATH = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($this->CONFIGURATIONPATH);
        $stringBuffer->append_1('context');
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $this->CONTEXTCONFIGURATIONPATH = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        return $this;
    }
}

\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::jclinit();

