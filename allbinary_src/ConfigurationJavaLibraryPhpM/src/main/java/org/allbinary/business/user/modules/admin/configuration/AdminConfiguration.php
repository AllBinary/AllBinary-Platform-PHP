<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules\admin\configuration;

class AdminConfiguration extends \java\lang\Object_ implements \org\allbinary\business\user\modules\admin\configuration\AdminConfigurationInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $contextConfigurationInterface = null;
    public static $jci_AdminConfiguration = false;

    public static function jclinit() {
        if (self::$jci_AdminConfiguration) {
            return;
        }
        self::$jci_AdminConfiguration = true;
    }

    public function initFields_AdminConfiguration() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_AdminConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_AdminConfiguration();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->contextConfigurationInterface = \org\allbinary\business\context\configuration\ContextConfigurationInterfaceFactory::getInstance_0()->getInstance_1(\org\allbinary\business\user\modules\admin\configuration\AdminConfigurationData::$CONTEXTNAME);
        return $this;
    }
    public function jinit_AdminConfiguration_1_HttpServletRequest($request) {
        $this->jinit_Object_0();
        $this->initFields_AdminConfiguration();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->getFormData_1((new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($request)->toHashMap_0());
        return $this;
    }
    public function jinit_AdminConfiguration_1_HashMap($storeHashMap) {
        $this->jinit_Object_0();
        $this->initFields_AdminConfiguration();
        $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        $this->getFormData_1($storeHashMap);
        return $this;
    }
    public function getFormData_1($storeHashMap) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'getFormData');
        $this->setContextConfigurationInterface_1((new \org\allbinary\business\context\configuration\ContextConfiguration())->jinit_ContextConfiguration_1($storeHashMap));
    }
    public function write_0() {
        $contextConfigurationDomDocumentMapping = (new \org\allbinary\business\context\configuration\ContextConfigurationDomDocumentMapping())->jinit_ContextConfigurationDomDocumentMapping_1($this->getContextConfigurationInterface_0());
        $cryptFileWriter = (new \org\allbinary\logic\control\crypt\file\CryptFileWriter())->jinit_CryptFileWriter_2(\org\allbinary\business\context\configuration\ContextConfigurationData::getInstance_0()->UNCRYPTED_EXTENSION, \org\allbinary\business\context\configuration\ContextConfigurationData::getInstance_0()->ENCRYPTED_EXTENSION);
        $cryptFileWriter->write_2(\org\allbinary\business\context\configuration\ContextConfigurationPathUtil::getAbPath_1(\org\allbinary\business\user\modules\admin\configuration\AdminConfigurationData::$CONTEXTNAME), $contextConfigurationDomDocumentMapping->toXmlDoc_0());
    }
    public function getContextConfigurationInterface_0() {
        return $this->contextConfigurationInterface;
    }
    public function setContextConfigurationInterface_1($contextConfigurationInterface) {
        $this->contextConfigurationInterface = $contextConfigurationInterface;
    }
    public function jinit_AdminConfiguration_1($a1) {
        if (\JR::isA($a1, 'HttpServletRequest')) {
            return $this->jinit_AdminConfiguration_1_HttpServletRequest($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_AdminConfiguration_1_HashMap($a1);
        }
        return $this->jinit_AdminConfiguration_1_HttpServletRequest($a1);
    }
}

\org\allbinary\business\user\modules\admin\configuration\AdminConfiguration::jclinit();

