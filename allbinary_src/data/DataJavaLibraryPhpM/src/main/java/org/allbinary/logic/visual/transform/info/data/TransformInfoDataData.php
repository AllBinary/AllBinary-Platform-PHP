<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\data;

class TransformInfoDataData extends \java\lang\Object_ {
    public $UNCRYPTED_EXTENSION = null;
    public $ENCRYPTED_EXTENSION = null;
    public static $jci_TransformInfoDataData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoDataData) {
            return;
        }
        self::$jci_TransformInfoDataData = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\data\TransformInfoDataData())->jinit_TransformInfoDataData_0();
    }

    public function initFields_TransformInfoDataData() {
        $this->UNCRYPTED_EXTENSION = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0()->UNCRYPTED_EXTENSION;
        $this->ENCRYPTED_EXTENSION = \org\allbinary\logic\io\file\CommonDataFileStrings::getInstance_0()->ENCRYPTED_EXTENSION;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoDataData_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoDataData();
        return $this;
    }
}

\org\allbinary\logic\visual\transform\info\data\TransformInfoDataData::jclinit();

