<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info\template;

class TransformInfoTemplateData extends \java\lang\Object_ {
    public $UNCRYPTED_EXTENSION = null;
    public $ENCRYPTED_EXTENSION = null;
    public static $jci_TransformInfoTemplateData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoTemplateData) {
            return;
        }
        self::$jci_TransformInfoTemplateData = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData())->jinit_TransformInfoTemplateData_0();
    }

    public function initFields_TransformInfoTemplateData() {
        $this->UNCRYPTED_EXTENSION = 'xsl';
        $this->ENCRYPTED_EXTENSION = 'abv';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoTemplateData_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoTemplateData();
        return $this;
    }
}

\org\allbinary\logic\visual\transform\info\template\TransformInfoTemplateData::jclinit();

