<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\viewObject;

class TransformInfoObjectData extends \java\lang\Object_ {
    public $UNCRYPTED_EXTENSION = null;
    public $ENCRYPTED_EXTENSION = null;
    public static $jci_TransformInfoObjectData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoObjectData) {
            return;
        }
        self::$jci_TransformInfoObjectData = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\viewObject\TransformInfoObjectData())->jinit_TransformInfoObjectData_0();
    }

    public function initFields_TransformInfoObjectData() {
        $this->UNCRYPTED_EXTENSION = 'class';
        $this->ENCRYPTED_EXTENSION = 'abw';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoObjectData_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoObjectData();
        return $this;
    }
}

\org\allbinary\logic\visual\transform\info\viewObject\TransformInfoObjectData::jclinit();

