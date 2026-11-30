<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context;

class AbContext extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $propertiesHashMap = null;
    public $pageContext = null;
    public static $jci_AbContext = false;

    public static function jclinit() {
        if (self::$jci_AbContext) {
            return;
        }
        self::$jci_AbContext = true;
    }

    public function initFields_AbContext() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_AbContext_2($propertiesHashMap, $pageContext) {
        $this->jinit_Object_0();
        $this->initFields_AbContext();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Properties HashMap: ' . \JR::s($propertiesHashMap->toString_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        $this->propertiesHashMap = $propertiesHashMap;
        $this->pageContext = $pageContext;
        return $this;
    }
    public function getWeblisketSession_0() {
        return (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($this->propertiesHashMap, $this->pageContext);
    }
    public function getPageContext_0() {
        return $this->pageContext;
    }
    public function getPropertiesHashMap_0() {
        return $this->propertiesHashMap;
    }
}

\org\allbinary\business\context\AbContext::jclinit();

