<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\configuration;

class ContextConfigurationData extends \java\lang\Object_ {
    public $NAME = null;
    public $UNCRYPTED_EXTENSION = null;
    public $ENCRYPTED_EXTENSION = null;
    public static $jci_ContextConfigurationData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ContextConfigurationData) {
            return;
        }
        self::$jci_ContextConfigurationData = true;
        self::$instance = (new \org\allbinary\business\context\configuration\ContextConfigurationData())->jinit_ContextConfigurationData_0();
    }

    public function initFields_ContextConfigurationData() {
        $this->NAME = 'CONTEXT_CONFIGURATION_NAME';
        $this->UNCRYPTED_EXTENSION = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0()->UNCRYPTED_EXTENSION;
        $this->ENCRYPTED_EXTENSION = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0()->ENCRYPTED_EXTENSION;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ContextConfigurationData_0() {
        $this->jinit_Object_0();
        $this->initFields_ContextConfigurationData();
        return $this;
    }
}

\org\allbinary\business\context\configuration\ContextConfigurationData::jclinit();

