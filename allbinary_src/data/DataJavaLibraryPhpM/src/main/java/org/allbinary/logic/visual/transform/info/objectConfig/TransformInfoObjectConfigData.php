<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\objectConfig;

class TransformInfoObjectConfigData extends \java\lang\Object_ {
    public $NAME = null;
    public $VARKEY = null;
    public $UNCRYPTED_EXTENSION = null;
    public $ENCRYPTED_EXTENSION = null;
    public static $jci_TransformInfoObjectConfigData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoObjectConfigData) {
            return;
        }
        self::$jci_TransformInfoObjectConfigData = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData())->jinit_TransformInfoObjectConfigData_0();
    }

    public function initFields_TransformInfoObjectConfigData() {
        $this->NAME = 'OBJECTCONFIG_NAME';
        $this->VARKEY = '$';
        $this->UNCRYPTED_EXTENSION = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0()->UNCRYPTED_EXTENSION;
        $this->ENCRYPTED_EXTENSION = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0()->ENCRYPTED_EXTENSION;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoObjectConfigData_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoObjectConfigData();
        return $this;
    }
}

\org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigData::jclinit();

